<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ContactRequestStatus: string implements HasColor, HasLabel
{
    case New = 'new';
    case Processed = 'processed';

    public function getLabel(): string
    {
        return match ($this) {
            self::New => 'Новая',
            self::Processed => 'Обработана',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::New => 'warning',
            self::Processed => 'success',
        };
    }
}
