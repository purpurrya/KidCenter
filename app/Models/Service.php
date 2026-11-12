<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PackageTone;
use App\Enums\ServiceType;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @property ServiceType $type
 * @property string $title
 * @property ?string $description
 * @property int $price
 * @property ?string $price_unit
 * @property ?string $age
 * @property ?string $duration
 * @property ?string $participants
 * @property list<string> $activities
 * @property list<array{title: string, details: string}> $included
 * @property ?PackageTone $tone
 * @property ?string $image
 * @property ?string $image_alt
 * @property ?string $booking_url
 */
#[Guarded(['id'])]
class Service extends Model
{
    use Publishable;

    protected function casts(): array
    {
        return [
            'type' => ServiceType::class,
            'tone' => PackageTone::class,
            'price' => 'integer',
            'activities' => 'array',
            'included' => 'array',
            'is_published' => 'boolean',
        ];
    }

    /** @param Builder<self> $query */
    #[Scope]
    protected function ofType(Builder $query, ServiceType $type): void
    {
        $query->where('type', $type);
    }
}
