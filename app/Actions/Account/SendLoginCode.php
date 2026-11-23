<?php

declare(strict_types=1);

namespace App\Actions\Account;

use App\Integrations\RedSms\RedSmsClient;
use App\Integrations\RedSms\RedSmsException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class SendLoginCode
{
    public const TTL_MINUTES = 5;

    public function __construct(private readonly RedSmsClient $sms) {}

    public function handle(string $phone): void
    {
        $testCode = (string) config('services.redsms.test_code');
        $code = $testCode !== '' ? $testCode : (string) random_int(1000, 9999);

        Cache::put(self::key($phone), ['hash' => Hash::make($code), 'attempts' => 0], now()->addMinutes(self::TTL_MINUTES));

        if ($testCode !== '') {
            return;
        }

        if (! $this->sms->isConfigured()) {
            if (app()->isLocal()) {
                Log::info("Код входа для {$phone}: {$code}");

                return;
            }

            throw ValidationException::withMessages(['phone' => 'Не получилось отправить SMS. Попробуйте позже.']);
        }

        try {
            $this->sms->send($phone, "Код для входа в Балаганчик: {$code}");
        } catch (RedSmsException $e) {
            report($e);
            Cache::forget(self::key($phone));

            throw ValidationException::withMessages(['phone' => 'Не получилось отправить SMS. Попробуйте позже.']);
        }
    }

    public static function key(string $phone): string
    {
        return 'login-code:'.$phone;
    }
}
