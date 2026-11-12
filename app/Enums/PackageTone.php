<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PackageTone: string implements HasLabel
{
    case Red = 'red';
    case Gold = 'gold';
    case Teal = 'teal';

    public function getLabel(): string
    {
        return match ($this) {
            self::Red => 'Красный',
            self::Gold => 'Золотой',
            self::Teal => 'Бирюзовый',
        };
    }
}
