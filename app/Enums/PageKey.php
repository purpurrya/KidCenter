<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PageKey: string implements HasLabel
{
    case Home = 'home';
    case Tickets = 'tickets';
    case Space = 'space';
    case Rooms = 'rooms';
    case Quests = 'quests';
    case Packages = 'packages';
    case Animators = 'animators';
    case Cafe = 'cafe';
    case Contacts = 'contacts';
    case Documents = 'documents';

    public function getLabel(): string
    {
        return match ($this) {
            self::Home => 'Главная',
            self::Tickets => 'Билеты и услуги',
            self::Space => 'Пространство',
            self::Rooms => 'Пати-комнаты',
            self::Quests => 'Квесты',
            self::Packages => 'Праздничные пакеты',
            self::Animators => 'Аниматоры',
            self::Cafe => 'Кафе',
            self::Contacts => 'Контакты',
            self::Documents => 'Документы',
        };
    }

    public function routeName(): string
    {
        return $this->value;
    }
}
