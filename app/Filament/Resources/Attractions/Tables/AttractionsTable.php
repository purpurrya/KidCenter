<?php

declare(strict_types=1);

namespace App\Filament\Resources\Attractions\Tables;

use App\Enums\AttractionGroup;
use App\Models\Attraction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class AttractionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                ImageColumn::make('image')->label('')->disk('public')->square(),
                TextColumn::make('title')->label('Название')->searchable(),
                TextColumn::make('group')->label('Вкладка')->badge(),
                TextColumn::make('age')->label('Возраст')->state(fn (Attraction $record) => $record->ageLabel()),
                IconColumn::make('is_published')->label('Опубликован')->boolean(),
            ])
            ->filters([
                SelectFilter::make('group')->label('Вкладка')->options(AttractionGroup::class),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
