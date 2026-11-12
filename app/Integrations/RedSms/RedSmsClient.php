<?php

declare(strict_types=1);

namespace App\Integrations\RedSms;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class RedSmsClient
{
    public function __construct(
        private readonly string $baseUrl,
        private readonly string $login,
        private readonly string $apiKey,
        private readonly string $sender,
        private readonly string $route,
    ) {}

    public function isConfigured(): bool
    {
        return $this->login !== '' && $this->apiKey !== '';
    }

    /** @return string uuid сообщения в Red SMS */
    public function send(string $phone, string $text): string
    {
        $payload = array_filter([
            'route' => $this->route,
            'to' => ltrim($phone, '+'),
            'text' => $text,
            'from' => $this->sender,
        ]);

        $response = $this->call(fn (PendingRequest $request) => $request->asForm()->post('/message', $payload));

        $uuid = $response->json('items.0.uuid');

        if (! $uuid) {
            throw new RedSmsException('Red SMS не принял сообщение: '.($response->json('error_message') ?? $response->body()));
        }

        return $uuid;
    }

    public function balance(): float
    {
        return (float) $this->call(fn (PendingRequest $request) => $request->get('/client/info'))->json('info.balance');
    }

    /** @param  callable(PendingRequest): Response  $send */
    private function call(callable $send): Response
    {
        $ts = (string) microtime(true);

        $request = Http::baseUrl($this->baseUrl)
            ->acceptJson()
            ->timeout(15)
            ->withHeaders([
                'login' => $this->login,
                'ts' => $ts,
                'secret' => md5($ts.$this->apiKey),
            ]);

        try {
            $response = $send($request);
        } catch (ConnectionException $e) {
            throw new RedSmsException('Red SMS недоступен: '.$e->getMessage(), previous: $e);
        }

        if ($response->failed() || $response->json('success') === false) {
            throw new RedSmsException('Red SMS: '.($response->json('error_message') ?? $response->status()));
        }

        return $response;
    }
}
