<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PageKey: string implements HasLabel
{
    case Home = 'home';
    case Zones = 'zones';
    case Parties = 'parties';
    case Cafe = 'cafe';
    case Gallery = 'gallery';
    case Faq = 'faq';
    case Contacts = 'contacts';
    case Documents = 'documents';

    public function getLabel(): string
    {
        return match ($this) {
            self::Home => 'Главная',
            self::Zones => 'Зоны и активности',
            self::Parties => 'Дни рождения и праздники',
            self::Cafe => 'Кафе и меню',
            self::Gallery => 'Фотогалерея',
            self::Faq => 'Вопросы и ответы',
            self::Contacts => 'Контакты',
            self::Documents => 'Документы',
        };
    }

    public function routeName(): string
    {
        return $this === self::Home ? 'home' : $this->value;
    }
}
