<?php

declare(strict_types=1);

namespace App\Filament\Resources\PartyOffers\Pages;

use App\Filament\Resources\PartyOffers\PartyOfferResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePartyOffer extends CreateRecord
{
    protected static string $resource = PartyOfferResource::class;
}
