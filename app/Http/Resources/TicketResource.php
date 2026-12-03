<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Integrations\Lime\LimeShopClient;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Ticket */
class TicketResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'variant' => $this->style->value,
            'title' => $this->title,
            'days' => $this->days,
            'price' => number_format($this->price, 0, ',', "\u{00A0}").' ₽',
            'unit' => $this->unit,
            'features' => $this->features,
            'bookingUrl' => $this->booking_url,
            'amount' => $this->price,
            'onlinePurchase' => $this->lime_good_type_id !== null && app(LimeShopClient::class)->isConfigured(),
        ];
    }
}
