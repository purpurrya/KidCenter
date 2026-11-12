<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum FaqSection: string implements HasLabel
{
    case Visit = 'visit';
    case Rooms = 'rooms';
    case Quests = 'quests';
    case Packages = 'packages';
    case Animators = 'animators';

    public function getLabel(): string
    {
        return match ($this) {
            self::Visit => 'Перед визитом (главная)',
            self::Rooms => 'Пати-комнаты',
            self::Quests => 'Квесты',
            self::Packages => 'Праздничные пакеты',
            self::Animators => 'Аниматоры',
        };
    }
}
