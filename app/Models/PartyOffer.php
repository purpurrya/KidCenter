<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

#[Guarded(['id'])]
class PartyOffer extends Model
{
    use Publishable;

    protected function casts(): array
    {
        return [
            'price_from' => 'integer',
            'is_published' => 'boolean',
        ];
    }
}
