<?php

declare(strict_types=1);

namespace App\Filament\Resources\PartyOffers;

use App\Filament\Resources\PartyOffers\Pages\CreatePartyOffer;
use App\Filament\Resources\PartyOffers\Pages\EditPartyOffer;
use App\Filament\Resources\PartyOffers\Pages\ListPartyOffers;
use App\Filament\Resources\PartyOffers\Schemas\PartyOfferForm;
use App\Filament\Resources\PartyOffers\Tables\PartyOffersTable;
use App\Models\PartyOffer;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PartyOfferResource extends Resource
{
    protected static ?string $model = PartyOffer::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTicket;

    protected static string|UnitEnum|null $navigationGroup = 'Контент';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'билетик';

    protected static ?string $pluralModelLabel = 'Праздники (билетики)';

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return PartyOfferForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PartyOffersTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPartyOffers::route('/'),
            'create' => CreatePartyOffer::route('/create'),
            'edit' => EditPartyOffer::route('/{record}/edit'),
        ];
    }
}
