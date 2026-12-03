<?php

declare(strict_types=1);

namespace App\Integrations\Lime;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class LimeShopClient
{
    private const int MODE_CREATE = 1;

    public function __construct(
        private readonly string $baseUrl,
        private readonly int $integrationId,
    ) {}

    public function isConfigured(): bool
    {
        return $this->baseUrl !== '' && $this->integrationId > 0;
    }

    /** @return list<array{id: int, name: string, price: float}> */
    public function goods(): array
    {
        $goods = [];

        foreach ((array) $this->call(fn (PendingRequest $request) => $request->get("GoodTypes/{$this->integrationId}"))->json() as $item) {
            $type = (array) ($item['goodType'] ?? []);

            if (($type['hidden'] ?? false) || ! isset($type['id'])) {
                continue;
            }

            $goods[] = [
                'id' => (int) $type['id'],
                'name' => (string) ($type['name'] ?? ''),
                'price' => (float) ($item['price']['amount'] ?? $type['basePrice'] ?? 0),
            ];
        }

        return $goods;
    }

    /** @return array{id: int, test: bool} */
    public function processing(): array
    {
        $processing = $this->call(fn (PendingRequest $request) => $request->get("Processings/{$this->integrationId}"))->json('processings.0');

        if (! is_array($processing) || ! isset($processing['id'])) {
            throw new LimeException('Лайм: в интеграции нет способа оплаты');
        }

        return [
            'id' => (int) $processing['id'],
            'test' => ($processing['acquirerCode'] ?? null) === 'Virtual',
        ];
    }

    /** Проводит оплату заказа через тестовый (виртуальный) процессинг Лайма. */
    public function payTest(string $paymentUrl): void
    {
        if (parse_url($paymentUrl, PHP_URL_HOST) !== parse_url($this->baseUrl, PHP_URL_HOST)) {
            throw new LimeException('Лайм: неожиданный адрес оплаты');
        }

        try {
            $response = Http::timeout(15)->get($paymentUrl);
        } catch (ConnectionException $e) {
            throw new LimeException('Лайм недоступен: '.$e->getMessage(), previous: $e);
        }

        if ($response->failed()) {
            throw new LimeException('Лайм: оплата не прошла, '.$response->status());
        }
    }

    public function createOrder(string $email, ?string $phone): LimeShopOrder
    {
        return LimeShopOrder::fromResponse($this->post("Order/{$this->integrationId}", [
            'mode' => self::MODE_CREATE,
            'email' => $email,
            'phoneNumber' => $phone,
        ]));
    }

    public function addGood(string $publicOrderId, int $goodTypeId): void
    {
        $this->post("AddToOrder/{$this->integrationId}", [
            'publicOrderId' => $publicOrderId,
            'rightTypeId' => $goodTypeId,
        ]);
    }

    /** @return array{payment_url: string, amount: float} */
    public function confirm(string $publicOrderId, string $email, ?string $phone, int $processingId, string $returnUrl): array
    {
        $data = $this->post("ConfirmOrder/{$this->integrationId}", [
            'publicOrderId' => $publicOrderId,
            'email' => $email,
            'phoneNumber' => $phone,
            'processingId' => $processingId,
            'paymentMethod' => 1,
            'inplacePayment' => false,
            'acceptRules' => true,
            'returnUrl' => $returnUrl,
        ]);

        $paymentUrl = (string) ($data['paymentUrl'] ?? $data['order']['paymentUrl'] ?? '');

        if ($paymentUrl === '') {
            throw new LimeException('Лайм не вернул ссылку на оплату');
        }

        return [
            'payment_url' => $paymentUrl,
            'amount' => (float) ($data['processingOrder']['amount'] ?? 0),
        ];
    }

    public function order(string $publicOrderId): LimeShopOrder
    {
        return LimeShopOrder::fromResponse((array) $this->call(fn (PendingRequest $request) => $request
            ->get("Order/{$this->integrationId}", ['publicOrderId' => $publicOrderId]))->json());
    }

    public function ticketUrl(string $publicOrderId): string
    {
        return rtrim($this->baseUrl, '/')."/api/Shop/Ticket/{$publicOrderId}";
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    private function post(string $path, array $payload): array
    {
        return (array) $this->call(fn (PendingRequest $request) => $request->post($path, $payload))->json();
    }

    /** @param  callable(PendingRequest): Response  $send */
    private function call(callable $send): Response
    {
        $request = Http::baseUrl(rtrim($this->baseUrl, '/').'/api/Shop')
            ->acceptJson()
            ->asJson()
            ->timeout(15);

        try {
            $response = $send($request);
        } catch (ConnectionException $e) {
            throw new LimeException('Лайм недоступен: '.$e->getMessage(), previous: $e);
        }

        if ($response->failed()) {
            throw new LimeException('Лайм: '.$response->status().' '.mb_substr($response->body(), 0, 200));
        }

        return $response;
    }
}
