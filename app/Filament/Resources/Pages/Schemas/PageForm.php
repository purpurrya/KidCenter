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
use Filament\Schemas\Schema;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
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
                        RichEditor::make('body')->label('Текст'),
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
                        TextInput::make('menu_title')->label('Название в меню')->placeholder('как заголовок'),
                        Toggle::make('is_published')->label('Опубликована')->default(true),
                        Toggle::make('show_in_menu')->label('В меню'),
                        Toggle::make('show_in_footer')->label('В подвале'),
                        FileUpload::make('image')->label('Картинка')->image()->disk('public')->directory('pages'),
                    ]),
                Fields::seo()->columnSpan(2),
            ])
            ->columns(3);
    }
}
