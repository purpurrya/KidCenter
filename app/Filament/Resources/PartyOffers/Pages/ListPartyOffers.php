<?php

declare(strict_types=1);

namespace App\Filament\Resources\PartyOffers\Pages;

use App\Filament\Resources\PartyOffers\PartyOfferResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPartyOffers extends ListRecords
{
    protected static string $resource = PartyOfferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
