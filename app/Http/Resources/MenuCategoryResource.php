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
            'id' => (string) $this->id,
            'title' => $this->name,
            'products' => $this->items->map(fn (MenuItem $item) => [
                'id' => (string) $item->id,
                'title' => $item->name,
                'description' => $item->description,
                'size' => $item->weight,
                'unitPrice' => $item->price !== null ? (float) $item->price : null,
                'image' => Media::url($item->image),
                'available' => ! $item->in_stop_list,
            ]),
        ];
    }
}
