<?php

declare(strict_types=1);

namespace App\Filament\Resources\PartyOffers\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PartyOfferForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columnSpan(2)
                    ->schema([
                        TextInput::make('title')->label('Название')->required()->maxLength(255),
                        Textarea::make('description')->label('Описание')->rows(4),
                        TextInput::make('price_from')->label('Цена от')->numeric()->minValue(0)->suffix('₽'),
                        TextInput::make('button_label')->label('Текст кнопки')->default('Забронировать')->required(),
                        TextInput::make('booking_url')
                            ->label('Ссылка на бронирование в Lime')
                            ->url()
                            ->helperText('Без ссылки кнопки не будет'),
                    ]),
                Section::make()
                    ->columnSpan(1)
                    ->schema([
                        Toggle::make('is_published')->label('Опубликован')->default(true),
                        FileUpload::make('image')->label('Картинка')->image()->disk('public')->directory('offers'),
                    ]),
            ])
            ->columns(3);
    }
}
