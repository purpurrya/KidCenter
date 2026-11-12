<?php

declare(strict_types=1);

namespace App\Filament\Resources\Services\Tables;

use App\Enums\ServiceType;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

class ServicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->defaultGroup(Group::make('type')->label('Раздел'))
            ->columns([
                TextColumn::make('title')->label('Название')->searchable(),
                TextColumn::make('price')->label('Цена')->money('RUB', decimalPlaces: 0)->description(fn ($record) => $record->price_unit),
                IconColumn::make('booking_url')->label('Lime')->boolean()->state(fn ($record) => filled($record->booking_url)),
                IconColumn::make('is_published')->label('Опубликована')->boolean(),
            ])
            ->filters([
                SelectFilter::make('type')->label('Раздел')->options(ServiceType::class),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
