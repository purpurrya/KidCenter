<?php

declare(strict_types=1);

namespace App\Filament\Resources\Tickets\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TicketsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                TextColumn::make('title')->label('Название')->description(fn ($record) => $record->days),
                TextColumn::make('price')->label('Цена')->money('RUB', decimalPlaces: 0),
                IconColumn::make('booking_url')->label('Lime')->boolean()->state(fn ($record) => filled($record->booking_url) || $record->lime_good_type_id !== null),
                IconColumn::make('is_published')->label('Опубликован')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
