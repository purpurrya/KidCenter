<?php

declare(strict_types=1);

namespace App\Integrations\Max;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class MaxClient
{
    public function __construct(
        private readonly string $baseUrl,
        private readonly string $token,
        private readonly string $chatId,
    ) {}

    public function isConfigured(): bool
    {
        return $this->token !== '' && $this->chatId !== '';
    }

    /** @return array{user_id: int, name: string, username: string} */
    public function me(): array
    {
        return $this->call(fn (PendingRequest $request) => $request->get('/me'))->json();
    }

    /** @return array<int, string> chat_id => название */
    public function recentChats(): array
    {
        $updates = $this->call(fn (PendingRequest $request) => $request->get('/updates', [
            'limit' => 100,
            'timeout' => 0,
            'types' => 'bot_added,message_created',
        ]))->json('updates') ?? [];

        $chats = [];

        foreach ($updates as $update) {
            $chatId = $update['chat_id'] ?? $update['message']['recipient']['chat_id'] ?? null;

            if ($chatId !== null) {
                $chats[(int) $chatId] = $update['chat']['title'] ?? $update['message']['recipient']['chat_type'] ?? '';
            }
        }

        return $chats;
    }

    public function sendToChat(string $text): void
    {
        $this->call(fn (PendingRequest $request) => $request
            ->withQueryParameters(['chat_id' => $this->chatId])
            ->post('/messages', ['text' => $text]));
    }

    /** @param  callable(PendingRequest): Response  $send */
    private function call(callable $send): Response
    {
        $request = Http::baseUrl($this->baseUrl)
            ->acceptJson()
            ->timeout(15)
            ->withHeaders(['Authorization' => $this->token]);

        try {
            $response = $send($request);
        } catch (ConnectionException $e) {
            throw new MaxException('Max недоступен: '.$e->getMessage(), previous: $e);
        }

        if ($response->failed()) {
            throw new MaxException('Max: '.($response->json('message') ?? $response->status()));
        }

        return $response;
    }
}
