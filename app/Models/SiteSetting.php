<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $site_name
 * @property list<array{number: string, label: ?string}> $phones
 * @property list<array{type: string, value: string}> $messengers
 * @property ?string $latitude
 * @property ?string $longitude
 * @property int $map_zoom
 */
#[Guarded(['id'])]
class SiteSetting extends Model
{
    protected function casts(): array
    {
        return [
            'phones' => 'array',
            'messengers' => 'array',
            'latitude' => 'decimal:6',
            'longitude' => 'decimal:6',
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate(['id' => 1]);
    }

    public function hasCoordinates(): bool
    {
        return $this->latitude !== null && $this->longitude !== null;
    }
}
