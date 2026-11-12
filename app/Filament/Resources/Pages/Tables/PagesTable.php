<?php

declare(strict_types=1);

namespace App\Filament\Resources\Pages\Tables;

use App\Models\Page;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                TextColumn::make('title')
                    ->label('Заголовок')
                    ->searchable()
                    ->description(fn (Page $record) => $record->key?->getLabel() ?? '/'.$record->slug),
                IconColumn::make('is_published')->label('Опубликована')->boolean(),
                IconColumn::make('show_in_menu')->label('В меню')->boolean(),
                IconColumn::make('show_in_footer')->label('В подвале')->boolean(),
                TextColumn::make('updated_at')->label('Изменена')->dateTime('d.m.Y H:i')->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->hidden(fn (Page $record) => $record->key !== null),
            ]);
    }
}
