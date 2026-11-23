<?php

declare(strict_types=1);

namespace App\Http\Requests\Concerns;

trait NormalizesPhone
{
    protected function prepareForValidation(): void
    {
        $digits = preg_replace('/\D+/', '', (string) $this->input('phone'));

        if (strlen($digits) === 11 && str_starts_with($digits, '8')) {
            $digits = '7'.substr($digits, 1);
        }

        if (strlen($digits) === 10) {
            $digits = '7'.$digits;
        }

        $this->merge(['phone' => $digits === '' ? null : '+'.$digits]);
    }
}
