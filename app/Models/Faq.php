<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

#[Guarded(['id'])]
class Faq extends Model
{
    use Publishable;

    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }
}
