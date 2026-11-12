<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Actions\Site\FormatMessengerLink;
use App\Actions\Site\FormatPhoneLink;
use App\Enums\Messenger;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class FormatLinksTest extends TestCase
{
    public static function phones(): array
    {
        return [
            ['+7 (423) 200-00-00', 'tel:+74232000000'],
            ['8 900 123-45-67', 'tel:+79001234567'],
            ['9001234567', 'tel:+79001234567'],
        ];
    }

    #[Test]
    #[DataProvider('phones')]
    public function phone_link(string $phone, string $expected): void
    {
        $this->assertSame($expected, (new FormatPhoneLink)->handle($phone));
    }

    public static function messengers(): array
    {
        return [
            [Messenger::Telegram, '@kidscenter', 'https://t.me/kidscenter'],
            [Messenger::WhatsApp, '8 (900) 123-45-67', 'https://wa.me/79001234567'],
            [Messenger::Vk, 'kidscenter', 'https://vk.com/kidscenter'],
            [Messenger::Max, 'https://max.ru/join/abc', 'https://max.ru/join/abc'],
            [Messenger::Telegram, 'https://t.me/+invite', 'https://t.me/+invite'],
        ];
    }

    #[Test]
    #[DataProvider('messengers')]
    public function messenger_link(Messenger $messenger, string $value, string $expected): void
    {
        $this->assertSame($expected, (new FormatMessengerLink(new FormatPhoneLink))->handle($messenger, $value));
    }
}
