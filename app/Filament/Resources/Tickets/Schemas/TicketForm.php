<?php

declare(strict_types=1);

namespace App\Filament\Resources\Tickets\Schemas;

use App\Enums\TicketStyle;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TicketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')->label('Название')->required()->maxLength(255),
                        TextInput::make('days')->label('Дни')->placeholder('Пн–пт, кроме праздничных дней'),
                        TextInput::make('price')->label('Цена')->numeric()->minValue(0)->suffix('₽')->required(),
                        TextInput::make('unit')->label('За что')->default('за ребёнка')->required(),
                        TagsInput::make('features')->label('Условия')->placeholder('Добавить строку')->columnSpanFull(),
                        TextInput::make('booking_url')->label('Ссылка на покупку в Lime')->url()->columnSpanFull(),
                    ]),
                Section::make()
                    ->columnSpan(1)
                    ->schema([
                        Select::make('style')->label('Цвет')->options(TicketStyle::class)->default(TicketStyle::Weekday)->required(),
                        Toggle::make('is_published')->label('Опубликован')->default(true),
                    ]),
            ])
            ->columns(3);
    }
}
