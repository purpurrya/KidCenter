<?php

declare(strict_types=1);

namespace App\Filament\Resources\PartyOffers\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PartyOffersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                TextColumn::make('title')->label('Название'),
                TextColumn::make('price_from')->label('Цена от')->money('RUB', decimalPlaces: 0),
                IconColumn::make('booking_url')->label('Ссылка в Lime')->boolean()->state(fn ($record) => filled($record->booking_url)),
                IconColumn::make('is_published')->label('Опубликован')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
