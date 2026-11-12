<?php

declare(strict_types=1);

namespace App\Actions\Site;

class FormatPhoneLink
{
    public function handle(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone);

        if (strlen($digits) === 11 && str_starts_with($digits, '8')) {
            $digits = '7'.substr($digits, 1);
        }

        if (strlen($digits) === 10) {
            $digits = '7'.$digits;
        }

        return 'tel:+'.$digits;
    }
}
