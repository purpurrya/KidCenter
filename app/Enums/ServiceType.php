<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum ServiceType: string implements HasLabel
{
    case Room = 'room';
    case Quest = 'quest';
    case Package = 'package';
    case Animator = 'animator';

    public function getLabel(): string
    {
        return match ($this) {
            self::Room => 'Пати-комната',
            self::Quest => 'Квест',
            self::Package => 'Праздничный пакет',
            self::Animator => 'Аниматор',
        };
    }

    public function faqSection(): FaqSection
    {
        return match ($this) {
            self::Room => FaqSection::Rooms,
            self::Quest => FaqSection::Quests,
            self::Package => FaqSection::Packages,
            self::Animator => FaqSection::Animators,
        };
    }
}
