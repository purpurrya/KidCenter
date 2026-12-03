<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum TicketOrderStatus: string implements HasColor, HasLabel
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Cancelled = 'cancelled';
    case Refunded = 'refunded';

    public static function fromLime(int $status): self
    {
        return match (true) {
            in_array($status, [3, 4, 100, 150], true) => self::Paid,
            $status === 200 => self::Cancelled,
            in_array($status, [402, 410], true) => self::Refunded,
            default => self::Pending,
        };
    }

    public function getLabel(): string
    {
        return match ($this) {
            self::Pending => 'Ожидает оплаты',
            self::Paid => 'Оплачен',
            self::Cancelled => 'Отменён',
            self::Refunded => 'Возврат',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Paid => 'success',
            self::Cancelled, self::Refunded => 'gray',
        };
    }
}
