<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum AttractionGroup: string implements HasLabel
{
    case Younger = 'younger';
    case Older = 'older';

    public function getLabel(): string
    {
        return match ($this) {
            self::Younger => 'Помладше (0–7)',
            self::Older => 'Постарше (5–14)',
        };
    }
}
