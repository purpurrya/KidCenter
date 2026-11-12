<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin MenuCategory */
class MenuCategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'items' => $this->items->map(fn (MenuItem $item) => [
                'id' => $item->id,
                'name' => $item->name,
                'description' => $item->description,
                'weight' => $item->weight,
                'price' => $item->price !== null ? (float) $item->price : null,
                'image' => Media::url($item->image),
                'available' => ! $item->in_stop_list,
            ]),
        ];
    }
}
