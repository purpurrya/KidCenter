<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Http\Requests\Concerns\NormalizesPhone;
use Illuminate\Foundation\Http\FormRequest;

class StoreTicketOrderRequest extends FormRequest
{
    use NormalizesPhone;

    public function rules(): array
    {
        return [
            'ticket_id' => ['required', 'integer', 'min:1'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
            'email' => ['required', 'string', 'email:rfc', 'max:150'],
            'phone' => ['nullable', 'regex:/^\+7\d{10}$/'],
            'consent' => ['accepted'],
            'website' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'quantity.min' => 'Выберите хотя бы один билет.',
            'quantity.max' => 'Онлайн можно купить до 10 билетов за раз.',
            'email.required' => 'Укажите почту — на неё придут билеты.',
            'email.email' => 'Проверьте почту.',
            'phone.regex' => 'Проверьте номер',
            'consent.accepted' => 'Нужно согласие',
        ];
    }
}
