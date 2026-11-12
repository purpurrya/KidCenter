<?php

declare(strict_types=1);

namespace App\Filament\Resources\MenuItems\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;

class MenuItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->defaultGroup(Group::make('category.name')->label('Категория'))
            ->columns([
                TextColumn::make('name')->label('Название')->searchable(),
                TextColumn::make('price')->label('Цена')->money('RUB'),
                IconColumn::make('in_stop_list')
                    ->label('Стоп-лист')
                    ->boolean()
                    ->trueIcon('heroicon-o-no-symbol')
                    ->trueColor('danger')
                    ->falseIcon('heroicon-o-check')
                    ->falseColor('success'),
                IconColumn::make('iiko_id')->label('iiko')->boolean()->state(fn ($record) => filled($record->iiko_id)),
                ToggleColumn::make('is_published')->label('На сайте'),
                TextColumn::make('synced_at')->label('Синхронизация')->since()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('menu_category_id')->label('Категория')->relationship('category', 'name'),
                TernaryFilter::make('in_stop_list')->label('Стоп-лист'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
