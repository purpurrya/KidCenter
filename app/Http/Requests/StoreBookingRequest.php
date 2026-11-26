<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Requests\Concerns\NormalizesPhone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
{
    use NormalizesPhone;

    public function rules(): array
    {
        $guest = $this->user('customer') === null;

        return [
            'offer_type' => ['required', Rule::in(['service', 'ticket'])],
            'offer_id' => ['required', 'integer', 'min:1'],
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today', 'before_or_equal:'.now()->addYear()->toDateString()],
            'time' => ['required_if:offer_type,service', 'nullable', 'regex:/^(1\d|2[01]):00$/'],
            'children' => ['required', 'integer', 'min:1', 'max:50'],
            'child_ids' => ['nullable', 'array', 'max:50'],
            'child_ids.*' => ['integer'],
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'regex:/^\+7\d{10}$/'],
            'comment' => ['nullable', 'string', 'max:1000'],
            'consent' => $guest ? ['accepted'] : ['nullable'],
            'website' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'date.required' => 'Выберите дату.',
            'date.date_format' => 'Выберите дату.',
            'date.after_or_equal' => 'Выберите дату не раньше сегодняшней.',
            'date.before_or_equal' => 'Бронь открыта на год вперёд.',
            'time.required_if' => 'Выберите время начала.',
            'time.regex' => 'Выберите время начала.',
            'children.min' => 'Укажите, сколько детей придёт.',
            'children.max' => 'Для такой большой группы позвоните нам.',
            'name.required' => 'Как к вам обращаться?',
            'phone.required' => 'Укажите телефон',
            'phone.regex' => 'Проверьте номер',
            'consent.accepted' => 'Нужно согласие',
        ];
    }
}
