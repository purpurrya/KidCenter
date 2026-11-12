<?php

declare(strict_types=1);

namespace App\Integrations\YooKassa;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class YooKassaClient
{
    public function __construct(
        private readonly string $baseUrl,
        private readonly string $shopId,
        private readonly string $secretKey,
    ) {}

    public function isConfigured(): bool
    {
        return $this->shopId !== '' && $this->secretKey !== '';
    }

    /**
     * @return array{account_id: string, test: bool, status: string, fiscalization_enabled: bool}
     */
    public function me(): array
    {
        try {
            $response = Http::baseUrl($this->baseUrl)
                ->withBasicAuth($this->shopId, $this->secretKey)
                ->acceptJson()
                ->timeout(15)
                ->get('/me');
        } catch (ConnectionException $e) {
            throw new YooKassaException('ЮKassa недоступна: '.$e->getMessage(), previous: $e);
        }

        if ($response->failed()) {
            throw new YooKassaException('ЮKassa: '.($response->json('description') ?? $response->status()));
        }

        return $response->json();
    }
}
