<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $name
 * @property ?string $price decimal(10,2) строкой, например "150.00"
 * @property ?string $iiko_id
 * @property bool $in_stop_list
 * @property ?Carbon $synced_at
 */
#[Guarded(['id'])]
class MenuItem extends Model
{
    use Publishable;

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'in_stop_list' => 'boolean',
            'is_published' => 'boolean',
            'synced_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<MenuCategory, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(MenuCategory::class, 'menu_category_id');
    }
}
