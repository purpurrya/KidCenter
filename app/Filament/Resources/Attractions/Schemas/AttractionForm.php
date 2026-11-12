<?php

declare(strict_types=1);

namespace App\Filament\Resources\Attractions\Schemas;

use App\Enums\AttractionGroup;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AttractionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columnSpan(2)
                    ->schema([
                        TextInput::make('title')->label('Название')->required()->maxLength(255),
                        Select::make('group')->label('Вкладка')->options(AttractionGroup::class)->default(AttractionGroup::Younger)->required(),
                        Grid::make(3)->schema([
                            TextInput::make('age_from')->label('Возраст от')->numeric()->minValue(0)->maxValue(18)->default(0)->required(),
                            TextInput::make('age_to')->label('до')->numeric()->minValue(0)->maxValue(18)->gte('age_from')->placeholder('без ограничения'),
                            TextInput::make('age_label')->label('Подпись')->placeholder('Посчитается сама'),
                        ]),
                    ]),
                Section::make()
                    ->columnSpan(1)
                    ->schema([
                        Toggle::make('is_published')->label('Опубликован')->default(true),
                        FileUpload::make('image')->label('Иллюстрация')->image()->disk('public')->directory('attractions'),
                    ]),
            ])
            ->columns(3);
    }
}
