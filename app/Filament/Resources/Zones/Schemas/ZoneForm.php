<?php

declare(strict_types=1);

namespace App\Filament\Resources\Zones\Schemas;

use App\Filament\Support\Fields;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ZoneForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columnSpan(2)
                    ->schema([
                        Fields::titleWithSlug('name', 'Название'),
                        TextInput::make('summary')->label('Коротко')->helperText('Для карточки в списке')->maxLength(300),
                        RichEditor::make('description')->label('Описание'),
                    ]),
                Section::make()
                    ->columnSpan(1)
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('age_from')->label('Возраст от')->numeric()->minValue(0)->maxValue(14)->default(0)->required(),
                            TextInput::make('age_to')->label('до')->numeric()->minValue(0)->maxValue(14)->default(14)->required()->gte('age_from'),
                        ]),
                        Toggle::make('is_published')->label('Опубликована')->default(true),
                        FileUpload::make('image')->label('Фото')->image()->disk('public')->directory('zones'),
                    ]),
                Fields::seo()->columnSpan(2),
            ])
            ->columns(3);
    }
}
