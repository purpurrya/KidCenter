<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Service;
use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Service */
class ServiceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => 'service-'.$this->id,
            'type' => $this->type->value,
            'title' => $this->title,
            'description' => $this->description,
            'price' => $this->price,
            'priceUnit' => $this->price_unit,
            'facts' => array_values(array_filter([
                $this->age ? ['icon' => 'cakeFill', 'text' => $this->age] : null,
                $this->duration ? ['icon' => 'timerFill', 'text' => $this->duration] : null,
                $this->participants ? ['icon' => 'usersFill', 'text' => $this->participants] : null,
            ])),
            'activities' => $this->activities,
            'included' => $this->included,
            'tone' => $this->tone?->value,
            'image' => Media::url($this->image),
            'imageAlt' => $this->image_alt ?? $this->title,
            'bookingUrl' => $this->booking_url,
        ];
    }
}
