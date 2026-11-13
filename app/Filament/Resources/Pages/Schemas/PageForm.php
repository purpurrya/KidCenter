<?php

declare(strict_types=1);

namespace App\Filament\Resources\Pages\Schemas;

use App\Filament\Support\Fields;
use App\Models\Page;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        $custom = fn (?Page $record) => $record?->key === null;

        return $schema
            ->components([
                Section::make()
                    ->columnSpan(2)
                    ->schema([
                        Fields::titleWithSlug(
                            'title',
                            'Заголовок',
                            reserved: Page::RESERVED_SLUGS,
                            hidden: fn (?Page $record) => $record?->key !== null,
                        ),
                        Textarea::make('lead')->label('Подзаголовок')->rows(2),
                        RichEditor::make('body')->label('Текст')->visible($custom),
                    ]),
                Section::make()
                    ->columnSpan(1)
                    ->schema([
                        TextInput::make('key')
                            ->label('Раздел сайта')
                            ->formatStateUsing(fn (?Page $record) => $record?->key?->getLabel())
                            ->disabled()
                            ->dehydrated(false)
                            ->visible(fn (?Page $record) => $record?->key !== null),
                        Toggle::make('is_published')->label('Опубликована')->default(true)->visible($custom),
                        Toggle::make('show_in_footer')->label('В подвале')->live()->visible($custom),
                        TextInput::make('menu_title')
                            ->label('Название в подвале')
                            ->placeholder('как заголовок')
                            ->visible(fn (Get $get, ?Page $record) => $custom($record) && $get('show_in_footer')),
                        FileUpload::make('image')
                            ->label(fn (?Page $record) => $custom($record) ? 'Картинка' : 'Картинка для соцсетей')
                            ->image()
                            ->disk('public')
                            ->directory('pages'),
                    ]),
                Fields::seo()->columnSpan(2),
            ])
            ->columns(3);
    }
}
