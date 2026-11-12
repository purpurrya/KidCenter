<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum LegalDocumentKind: string implements HasLabel
{
    case Offer = 'offer';
    case Privacy = 'privacy';
    case PersonalDataConsent = 'pd_consent';
    case Rules = 'rules';
    case Safety = 'safety';
    case Other = 'other';

    public function getLabel(): string
    {
        return match ($this) {
            self::Offer => 'Публичный договор (оферта)',
            self::Privacy => 'Политика обработки персональных данных',
            self::PersonalDataConsent => 'Согласие на обработку персональных данных',
            self::Rules => 'Правила посещения',
            self::Safety => 'Безопасность',
            self::Other => 'Другое',
        };
    }
}
