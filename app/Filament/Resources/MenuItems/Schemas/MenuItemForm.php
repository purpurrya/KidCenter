<?php

declare(strict_types=1);

namespace App\Filament\Resources\MenuItems\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class MenuItemForm
{
    public static function configure(Schema $schema): Schema
    {
        $fromIiko = fn (Get $get) => filled($get('iiko_id'));

        return $schema
            ->components([
                Section::make()
                    ->columnSpan(2)
                    ->schema([
                        Select::make('menu_category_id')
                            ->label('Категория')
                            ->relationship('category', 'name')
                            ->createOptionForm([TextInput::make('name')->label('Название')->required()])
                            ->required(),
                        TextInput::make('name')->label('Название')->required()->maxLength(255),
                        Textarea::make('description')->label('Описание')->rows(3),
                        TextInput::make('weight')->label('Вес / объём')->placeholder('250 г'),
                        TextInput::make('price')
                            ->label('Цена')
                            ->numeric()
                            ->minValue(0)
                            ->suffix('₽')
                            ->helperText(fn (Get $get) => $fromIiko($get) ? 'Из iiko' : null),
                    ]),
                Section::make()
                    ->columnSpan(1)
                    ->schema([
                        TextInput::make('iiko_id')
                            ->label('ID в iiko')
                            ->uuid()
                            ->unique(ignoreRecord: true)
                            ->live(onBlur: true)
                            ->helperText('Цена и стоп-лист будут браться из iiko'),
                        Toggle::make('in_stop_list')
                            ->label('Нет в наличии')
                            ->disabled($fromIiko)
                            ->helperText(fn (Get $get) => $fromIiko($get) ? 'Из стоп-листа iiko' : null),
                        Toggle::make('is_published')->label('Показывать на сайте')->default(true),
                        FileUpload::make('image')->label('Фото')->image()->disk('public')->directory('menu'),
                    ]),
            ])
            ->columns(3);
    }
}
