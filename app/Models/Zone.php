<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

#[Guarded(['id'])]
class Zone extends Model
{
    use Publishable;

    protected function casts(): array
    {
        return [
            'age_from' => 'integer',
            'age_to' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function ageLabel(): string
    {
        if ($this->age_from === 0) {
            return "до {$this->age_to} лет";
        }

        return "{$this->age_from}–{$this->age_to} лет";
    }
}
