<?php

declare(strict_types=1);

namespace App\Integrations\Lime;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class LimeClient
{
    public function __construct(
        private readonly string $baseUrl,
        private readonly string $token,
        private readonly int $installationId,
    ) {}

    public function isConfigured(): bool
    {
        return $this->token !== '' && $this->installationId > 0;
    }

    public function findCustomerIdByPhone(string $phone): ?int
    {
        $digits = preg_replace('/\D/', '', $phone) ?? '';

        foreach (array_unique([$digits, '+'.$digits]) as $candidate) {
            $found = $this->post('Customers/SelectByPhone', ['phone' => $candidate])->json('0.customer.customerId');

            if ($found) {
                return (int) $found;
            }
        }

        return null;
    }

    /** @return list<array{id: int, name: string}> */
    public function children(int $customerId): array
    {
        $children = [];

        foreach ((array) $this->post('Customers/SelectChilds', ['customerId' => $customerId])->json() as $relation) {
            foreach ((array) ($relation['customers'] ?? []) as $entry) {
                $data = (array) ($entry['customer'] ?? []);
                $id = (int) ($data['customerId'] ?? 0);

                if ($id > 0) {
                    $children[$id] = ['id' => $id, 'name' => self::displayName($data)];
                }
            }
        }

        return array_values($children);
    }

    /** @return list<array<string, mixed>> */
    public function serviceBookings(int $customerId): array
    {
        return array_values((array) $this->post('Customers/GetServiceBookings', ['customerId' => $customerId])->json());
    }

    /** @param  array<string, mixed>  $data */
    private static function displayName(array $data): string
    {
        $name = trim((string) ($data['name'] ?? ''));

        if ($name === '') {
            $name = trim((string) ($data['displayName'] ?? ''));
        }

        return $name === '' ? 'Ребёнок' : $name;
    }

    /** @param  array<string, mixed>  $payload */
    private function post(string $path, array $payload): Response
    {
        try {
            $response = Http::baseUrl(rtrim($this->baseUrl, '/').'/api')
                ->acceptJson()
                ->timeout(15)
                ->withHeaders(['Authorization' => 'LimeToken '.$this->token])
                ->post($path, ['installationId' => $this->installationId, ...$payload]);
        } catch (ConnectionException $e) {
            throw new LimeException('Лайм недоступен: '.$e->getMessage(), previous: $e);
        }

        if ($response->failed()) {
            throw new LimeException("Лайм {$path}: ".$response->status().' '.mb_substr($response->body(), 0, 200));
        }

        return $response;
    }
}
