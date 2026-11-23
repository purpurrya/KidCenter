<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Requests\Concerns\NormalizesPhone;
use Illuminate\Foundation\Http\FormRequest;

class LoginCodeRequest extends FormRequest
{
    use NormalizesPhone;

    public function rules(): array
    {
        return [
            'phone' => ['required', 'regex:/^\+7\d{10}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.required' => 'Введите номер телефона.',
            'phone.regex' => 'Нужны все 10 цифр номера после +7.',
        ];
    }
}
