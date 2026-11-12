<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\AttractionGroup;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $title
 * @property AttractionGroup $group
 * @property int $age_from
 * @property ?int $age_to
 * @property ?string $age_label
 * @property ?string $image
 */
#[Guarded(['id'])]
class Attraction extends Model
{
    use Publishable;

    protected function casts(): array
    {
        return [
            'group' => AttractionGroup::class,
            'age_from' => 'integer',
            'age_to' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function ageLabel(): string
    {
        if (filled($this->age_label)) {
            return $this->age_label;
        }

        return match (true) {
            $this->age_to === null => "От {$this->age_from} лет",
            $this->age_from === 0 => "До {$this->age_to} лет",
            default => "От {$this->age_from} до {$this->age_to} лет",
        };
    }
}
