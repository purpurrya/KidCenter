<?php

declare(strict_types=1);

namespace App\Filament\Resources\Albums\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AlbumForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')->label('Название')->required()->maxLength(255),
                        Toggle::make('is_published')->label('Опубликован')->default(true),
                    ]),
                Repeater::make('photos')
                    ->label('Фото')
                    ->relationship()
                    ->orderColumn('sort')
                    ->grid(3)
                    ->addActionLabel('Добавить фото')
                    ->schema([
                        FileUpload::make('path')->hiddenLabel()->image()->disk('public')->directory('gallery')->required(),
                        TextInput::make('caption')->label('Подпись'),
                    ]),
            ])
            ->columns(1);
    }
}
