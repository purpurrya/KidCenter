<?php

declare(strict_types=1);

namespace App\Integrations\Iiko;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class IikoClient
{
    private const TOKEN_CACHE_KEY = 'iiko:access-token';

    public function __construct(
        private readonly string $baseUrl,
        private readonly string $apiLogin,
        private readonly string $organizationId,
    ) {}

    public function isConfigured(): bool
    {
        return $this->apiLogin !== '' && $this->organizationId !== '';
    }

    /** @return array<string, string> */
    public function prices(): array
    {
        $products = $this->post('/api/1/nomenclature', [
            'organizationId' => $this->organizationId,
        ])['products'] ?? [];

        $prices = [];

        foreach ($products as $product) {
            $sizes = $product['sizePrices'] ?? [];
            $size = array_find($sizes, fn (array $size) => ($size['sizeId'] ?? null) === null) ?? ($sizes[0] ?? null);
            $price = $size['price'] ?? [];

            if (($price['isIncludedInMenu'] ?? false) && isset($price['currentPrice'])) {
                $prices[$product['id']] = number_format((float) $price['currentPrice'], 2, '.', '');
            }
        }

        return $prices;
    }

    /** @return list<string> */
    public function stopList(): array
    {
        $organizations = $this->post('/api/1/stop_lists', [
            'organizationIds' => [$this->organizationId],
        ])['terminalGroupStopLists'] ?? [];

        $balances = [];

        foreach ($organizations as $organization) {
            foreach ($organization['items'] ?? [] as $group) {
                foreach ($group['items'] ?? [] as $item) {
                    $id = $item['productId'];
                    $balances[$id] = max($balances[$id] ?? PHP_INT_MIN, (float) ($item['balance'] ?? 0));
                }
            }
        }

        return array_keys(array_filter($balances, fn (float $balance) => $balance <= 0));
    }

    private function post(string $path, array $body): array
    {
        try {
            $response = $this->request()->withToken($this->token())->post($path, $body);

            if ($response->status() === 401) {
                Cache::forget(self::TOKEN_CACHE_KEY);
                $response = $this->request()->withToken($this->token())->post($path, $body);
            }
        } catch (ConnectionException $e) {
            throw new IikoException('iiko недоступен: '.$e->getMessage(), previous: $e);
        }

        if ($response->failed()) {
            throw new IikoException('iiko: '.($response->json('errorDescription') ?? $response->status()));
        }

        return $response->json() ?? [];
    }

    private function token(): string
    {
        return Cache::remember(self::TOKEN_CACHE_KEY, now()->addMinutes(50), function () {
            $token = $this->request()
                ->post('/api/1/access_token', ['apiLogin' => $this->apiLogin])
                ->json('token');

            if (! $token) {
                throw new IikoException('iiko не выдал токен доступа');
            }

            return $token;
        });
    }

    private function request(): PendingRequest
    {
        return Http::baseUrl($this->baseUrl)
            ->acceptJson()
            ->timeout(30)
            ->retry(2, 500, fn ($exception) => $exception instanceof ConnectionException, throw: false);
    }
}
