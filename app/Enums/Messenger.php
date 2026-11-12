<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum Messenger: string implements HasLabel
{
    case Max = 'max';
    case Telegram = 'telegram';
    case WhatsApp = 'whatsapp';
    case Vk = 'vk';

    public function getLabel(): string
    {
        return match ($this) {
            self::Max => 'Max',
            self::Telegram => 'Telegram',
            self::WhatsApp => 'WhatsApp',
            self::Vk => 'ВКонтакте',
        };
    }
}
