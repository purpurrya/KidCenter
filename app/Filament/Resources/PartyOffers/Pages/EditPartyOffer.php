<?php

declare(strict_types=1);

namespace App\Filament\Resources\PartyOffers\Pages;

use App\Filament\Resources\PartyOffers\PartyOfferResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPartyOffer extends EditRecord
{
    protected static string $resource = PartyOfferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
