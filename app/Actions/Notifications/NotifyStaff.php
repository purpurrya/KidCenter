<?php

declare(strict_types=1);

namespace App\Actions\Notifications;

use App\Integrations\Max\MaxClient;
use App\Integrations\Max\MaxException;
use Illuminate\Support\Facades\Log;

class NotifyStaff
{
    public function __construct(private readonly MaxClient $max) {}

    public function handle(string $text): bool
    {
        if (! $this->max->isConfigured()) {
            Log::info('Max не настроен', ['text' => $text]);

            return false;
        }

        try {
            $this->max->sendToChat($text);
        } catch (MaxException $e) {
            Log::warning($e->getMessage(), ['text' => $text]);

            return false;
        }

        return true;
    }
}
