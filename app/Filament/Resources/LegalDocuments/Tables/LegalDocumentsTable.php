<?php

declare(strict_types=1);

namespace App\Filament\Resources\LegalDocuments\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LegalDocumentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort')
            ->defaultSort('sort')
            ->columns([
                TextColumn::make('title')->label('Название')->searchable()->description(fn ($record) => $record->kind->getLabel()),
                TextColumn::make('version')->label('Редакция'),
                IconColumn::make('is_published')->label('Опубликован')->boolean(),
                IconColumn::make('show_in_footer')->label('В подвале')->boolean(),
                TextColumn::make('updated_at')->label('Изменён')->dateTime('d.m.Y H:i'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
