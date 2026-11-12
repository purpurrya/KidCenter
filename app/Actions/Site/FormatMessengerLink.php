<?php

declare(strict_types=1);

namespace App\Actions\Site;

use App\Enums\Messenger;

class FormatMessengerLink
{
    public function __construct(private readonly FormatPhoneLink $phoneLink) {}

    public function handle(Messenger $messenger, string $value): string
    {
        $value = trim($value);

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }

        return match ($messenger) {
            Messenger::Telegram => 'https://t.me/'.ltrim($value, '@'),
            Messenger::WhatsApp => 'https://wa.me/'.substr($this->phoneLink->handle($value), strlen('tel:+')),
            Messenger::Vk => 'https://vk.com/'.ltrim($value, '@'),
            Messenger::Max => $value,
        };
    }
}
