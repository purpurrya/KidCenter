<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Zone;
use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Zone */
class ZoneResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->name,
            'age' => $this->ageLabel(),
            'ageFrom' => $this->age_from,
            'ageTo' => $this->age_to,
            'summary' => $this->summary,
            'description' => $this->description,
            'image' => Media::url($this->image),
        ];
    }
}
