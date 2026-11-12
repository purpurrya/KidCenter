<?php

declare(strict_types=1);

namespace App\Filament\Resources\Zones\Tables;

use App\Models\Zone;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ZonesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                ImageColumn::make('image')->label('')->disk('public')->square(),
                TextColumn::make('name')->label('Название')->searchable(),
                TextColumn::make('age')->label('Возраст')->state(fn (Zone $record) => $record->ageLabel()),
                IconColumn::make('is_published')->label('Опубликована')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
