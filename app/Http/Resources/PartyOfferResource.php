<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\PartyOffer;
use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin PartyOffer */
class PartyOfferResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'priceFrom' => $this->price_from,
            'image' => Media::url($this->image),
            'buttonLabel' => $this->button_label,
            'bookingUrl' => $this->booking_url,
        ];
    }
}
