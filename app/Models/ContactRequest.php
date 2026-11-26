<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ContactRequestStatus;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property ?int $customer_id
 * @property string $name
 * @property string $phone
 * @property ?string $comment
 * @property ?string $source
 * @property ?string $booking_title
 * @property ?list<array{title: string, details: ?string}> $booking_included
 * @property ?list<array{id: int, name: string}> $booking_children
 * @property ?string $offer_type
 * @property ?int $offer_id
 * @property ?Carbon $visit_date
 * @property ?string $visit_time
 * @property ?int $children_count
 * @property ?int $price
 * @property ContactRequestStatus $status
 * @property ?string $manager_note
 * @property ?int $privacy_version
 * @property ?string $ip
 * @property ?Carbon $processed_at
 * @property Carbon $created_at
 */
#[Guarded(['id'])]
class ContactRequest extends Model
{
    protected $attributes = [
        'status' => 'new',
    ];

    protected function casts(): array
    {
        return [
            'status' => ContactRequestStatus::class,
            'privacy_version' => 'integer',
            'processed_at' => 'datetime',
            'visit_date' => 'date',
            'booking_included' => 'array',
            'booking_children' => 'array',
            'offer_id' => 'integer',
            'children_count' => 'integer',
            'price' => 'integer',
        ];
    }
}
