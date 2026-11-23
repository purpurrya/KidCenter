<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Requests\Concerns\NormalizesPhone;
use Illuminate\Foundation\Http\FormRequest;

class SignInRequest extends FormRequest
{
    use NormalizesPhone;

    public function rules(): array
    {
        return [
            'phone' => ['required', 'regex:/^\+7\d{10}$/'],
            'code' => ['required', 'digits:4'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Введите код из SMS.',
            'code.digits' => 'Код состоит из четырёх цифр.',
        ];
    }
}
