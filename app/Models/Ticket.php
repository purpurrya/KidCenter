<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TicketStyle;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $title
 * @property ?string $days
 * @property int $price
 * @property string $unit
 * @property list<string> $features
 * @property TicketStyle $style
 * @property ?string $booking_url
 * @property ?int $lime_good_type_id
 */
#[Guarded(['id'])]
class Ticket extends Model
{
    use Publishable;

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'lime_good_type_id' => 'integer',
            'features' => 'array',
            'style' => TicketStyle::class,
            'is_published' => 'boolean',
        ];
    }
}
