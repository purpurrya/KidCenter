<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum TicketStyle: string implements HasLabel
{
    case Weekday = 'weekday';
    case Weekend = 'weekend';
    case Evening = 'evening';

    public function getLabel(): string
    {
        return match ($this) {
            self::Weekday => 'Красный',
            self::Weekend => 'Бирюзовый',
            self::Evening => 'Золотой',
        };
    }
}
