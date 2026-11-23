<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveChildRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'birthday' => ['required', 'date_format:Y-m-d', 'after_or_equal:1900-01-01', 'before_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Введите имя ребёнка.',
            'name.max' => 'Имя — до 80 символов.',
            'birthday.required' => 'Укажите дату рождения.',
            'birthday.date_format' => 'Укажите корректную дату рождения.',
            'birthday.after_or_equal' => 'Укажите корректную дату рождения.',
            'birthday.before_or_equal' => 'Дата рождения не может быть позже сегодняшней.',
        ];
    }
}
