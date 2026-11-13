<?php

declare(strict_types=1);

namespace App\Filament\Resources\Services\Schemas;

use App\Enums\PackageTone;
use App\Enums\ServiceType;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        $is = fn (ServiceType ...$types) => fn (Get $get) => in_array(
            $get('type') instanceof ServiceType ? $get('type') : ServiceType::tryFrom((string) $get('type')),
            $types,
            true,
        );

        return $schema
            ->components([
                Section::make()
                    ->columnSpan(2)
                    ->schema([
                        Select::make('type')->label('Раздел')->options(ServiceType::class)->required()->live(),
                        TextInput::make('title')->label('Название')->required()->maxLength(255),
                        Textarea::make('description')->label('Описание')->rows(3)->hidden($is(ServiceType::Room)),
                        Grid::make(2)->schema([
                            TextInput::make('price')->label('Цена')->numeric()->minValue(0)->suffix('₽')->required(),
                            TextInput::make('price_unit')->label('За что')->placeholder('за команду')->hidden($is(ServiceType::Room, ServiceType::Animator)),
                        ]),
                        Grid::make(3)->hidden($is(ServiceType::Package))->schema([
                            TextInput::make('age')->label('Возраст')->placeholder('6–9 лет'),
                            TextInput::make('duration')->label('Длительность')->placeholder('45 минут'),
                            TextInput::make('participants')->label('Участники')->placeholder('2–8 детей'),
                        ]),
                        TagsInput::make('activities')
                            ->label(fn (Get $get) => $is(ServiceType::Room)($get) ? 'Комната и дополнения' : 'Что будем делать')
                            ->placeholder('Добавить строку')
                            ->hidden($is(ServiceType::Package)),
                        Repeater::make('included')
                            ->label('Что входит')
                            ->schema([
                                TextInput::make('title')->label('Что')->required(),
                                Textarea::make('details')->label('Подробности')->rows(2)->required(),
                            ])
                            ->columns(2)
                            ->defaultItems(0)
                            ->addActionLabel('Добавить')
                            ->visible($is(ServiceType::Package)),
                        TextInput::make('booking_url')->label('Ссылка на бронирование в Lime')->url(),
                    ]),
                Section::make()
                    ->columnSpan(1)
                    ->schema([
                        Toggle::make('is_published')->label('Опубликована')->default(true),
                        Select::make('tone')->label('Цвет билета')->options(PackageTone::class)->visible($is(ServiceType::Package)),
                        FileUpload::make('image')->label('Картинка')->image()->disk('public')->directory('services')->hidden($is(ServiceType::Package)),
                        TextInput::make('image_alt')->label('Описание картинки')->hidden($is(ServiceType::Package)),
                    ]),
            ])
            ->columns(3);
    }
}
