<?php

declare(strict_types=1);

namespace App\Filament\Resources\LegalDocuments\Schemas;

use App\Enums\LegalDocumentKind;
use App\Filament\Support\Fields;
use App\Models\LegalDocument;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class LegalDocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columnSpan(2)
                    ->schema([
                        Fields::titleWithSlug('title', 'Название'),
                        RichEditor::make('body')->label('Текст'),
                    ]),
                Section::make()
                    ->columnSpan(1)
                    ->schema([
                        Select::make('kind')->label('Тип')->options(LegalDocumentKind::class)->default(LegalDocumentKind::Other)->required(),
                        TextEntry::make('version')
                            ->label('Редакция')
                            ->state(fn (?LegalDocument $record) => $record ? "{$record->version} от {$record->updated_at->format('d.m.Y')}" : null)
                            ->helperText('Меняется при правке текста или файла')
                            ->visibleOn('edit'),
                        Toggle::make('is_published')->label('Опубликован')->default(true),
                        Toggle::make('show_in_footer')->label('В подвале')->default(true),
                        FileUpload::make('file')
                            ->label('PDF')
                            ->disk('public')
                            ->directory('documents')
                            ->acceptedFileTypes(['application/pdf']),
                    ]),
            ])
            ->columns(3);
    }
}
