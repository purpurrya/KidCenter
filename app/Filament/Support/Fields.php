<?php

declare(strict_types=1);

namespace App\Filament\Support;

use Closure;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class Fields
{
    /** @param  list<string>  $reserved */
    public static function titleWithSlug(
        string $name,
        string $label,
        array $reserved = [],
        bool|Closure $hidden = false,
        string $prefix = '',
    ): Group {
        return Group::make([
            TextInput::make($name)
                ->label($label)
                ->required()
                ->maxLength(255)
                ->live(onBlur: true)
                ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state): void {
                    if (blank($get('slug')) || $get('slug') === Str::slug((string) $old)) {
                        $set('slug', Str::slug((string) $state));
                    }
                }),
            TextInput::make('slug')
                ->label('Адрес')
                ->prefix(url('/').'/'.$prefix)
                ->required()
                ->maxLength(255)
                ->alphaDash()
                ->unique(ignoreRecord: true)
                ->rule(Rule::notIn($reserved), $reserved !== [])
                ->validationMessages(['not_in' => 'Этот адрес занят разделом сайта.'])
                ->hidden($hidden),
        ]);
    }

    public static function seo(): Section
    {
        return Section::make('SEO')
            ->description('По умолчанию заголовок и начало текста')
            ->collapsed()
            ->schema([
                TextInput::make('seo_title')->label('Заголовок страницы (title)')->maxLength(255),
                TextInput::make('seo_description')->label('Описание (description)')->maxLength(300),
                TextInput::make('seo_keywords')->label('Ключевые слова (keywords)')->placeholder('через запятую')->maxLength(300),
            ]);
    }
}
