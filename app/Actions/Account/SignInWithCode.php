<?php

declare(strict_types=1);

namespace App\Actions\Account;

use App\Enums\LegalDocumentKind;
use App\Models\ContactRequest;
use App\Models\Customer;
use App\Models\LegalDocument;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class SignInWithCode
{
    public const MAX_ATTEMPTS = 5;

    public function handle(string $phone, string $code): Customer
    {
        $key = SendLoginCode::key($phone);
        $entry = Cache::get($key);

        if (! is_array($entry)) {
            throw ValidationException::withMessages(['code' => 'Код устарел. Запросите новый.']);
        }

        if (! Hash::check($code, $entry['hash'])) {
            $attempts = $entry['attempts'] + 1;

            if ($attempts >= self::MAX_ATTEMPTS) {
                Cache::forget($key);

                throw ValidationException::withMessages(['code' => 'Слишком много попыток. Запросите новый код.']);
            }

            Cache::put($key, [...$entry, 'attempts' => $attempts], now()->addMinutes(SendLoginCode::TTL_MINUTES));

            throw ValidationException::withMessages(['code' => 'Неверный код.']);
        }

        Cache::forget($key);

        $customer = Customer::query()->firstOrCreate(['phone' => $phone]);
        ContactRequest::query()
            ->whereNull('customer_id')
            ->where('phone', $phone)
            ->whereNotNull('booking_title')
            ->update(['customer_id' => $customer->id]);

        $customer->update([
            'privacy_version' => LegalDocument::query()->published()
                ->where('kind', LegalDocumentKind::Privacy)
                ->value('version'),
            'privacy_accepted_at' => now(),
            'last_login_at' => now(),
        ]);

        return $customer;
    }
}
