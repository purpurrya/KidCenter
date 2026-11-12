<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Actions\Notifications\NotifyStaff;
use App\Integrations\Max\MaxClient;
use App\Integrations\RedSms\RedSmsClient;
use App\Integrations\RedSms\RedSmsException;
use App\Integrations\YooKassa\YooKassaClient;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class NotificationsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.redsms.login' => 'kids',
            'services.redsms.api_key' => 'secret-key',
            'services.redsms.sender' => 'KIDS',
            'services.max.token' => 'bot-token',
            'services.max.chat_id' => '-100500',
            'services.yookassa.shop_id' => 'shop',
            'services.yookassa.secret_key' => 'secret',
        ]);
        $this->app->forgetInstance(RedSmsClient::class);
        $this->app->forgetInstance(MaxClient::class);
        $this->app->forgetInstance(YooKassaClient::class);
    }

    #[Test]
    public function sms_request_is_signed(): void
    {
        Http::fake(['cp.redsms.ru/*' => Http::response(['success' => true, 'items' => [['uuid' => 'abc']]])]);

        $this->assertSame('abc', app(RedSmsClient::class)->send('+79001234567', 'Ждём вас!'));

        Http::assertSent(fn (Request $request) => $request->url() === 'https://cp.redsms.ru/api/message'
            && $request['to'] === '79001234567'
            && $request['from'] === 'KIDS'
            && $request->header('login')[0] === 'kids'
            && $request->header('secret')[0] === md5($request->header('ts')[0].'secret-key'));
    }

    #[Test]
    public function sms_error_is_thrown_with_provider_message(): void
    {
        Http::fake(['cp.redsms.ru/*' => Http::response(['success' => false, 'error_message' => 'Недостаточно средств'], 400)]);

        $this->expectException(RedSmsException::class);
        $this->expectExceptionMessage('Недостаточно средств');

        app(RedSmsClient::class)->send('+79001234567', 'Текст');
    }

    #[Test]
    public function staff_message_goes_to_max_chat(): void
    {
        Http::fake(['platform-api.max.ru/*' => Http::response(['message' => []])]);

        $this->assertTrue(app(NotifyStaff::class)->handle('Новая заявка'));

        Http::assertSent(fn (Request $request) => str_starts_with($request->url(), 'https://platform-api.max.ru/messages?chat_id=-100500')
            && $request->header('Authorization')[0] === 'bot-token'
            && $request['text'] === 'Новая заявка');
    }

    #[Test]
    public function max_error_is_logged_not_thrown(): void
    {
        Http::fake(['platform-api.max.ru/*' => Http::response(['code' => 'chat.not.found', 'message' => 'Chat not found'], 404)]);

        $this->assertFalse(app(NotifyStaff::class)->handle('Новая заявка'));
    }

    #[Test]
    public function check_command_reports_balance_and_bot(): void
    {
        Http::fake([
            'cp.redsms.ru/*' => Http::response(['success' => true, 'info' => ['balance' => 1425]]),
            'platform-api.max.ru/*' => Http::response(['user_id' => 1, 'name' => 'Детский центр', 'username' => 'kids_bot']),
            'api.yookassa.ru/*' => Http::response(['account_id' => '100500', 'test' => true, 'status' => 'enabled', 'fiscalization_enabled' => false]),
        ]);

        $this->artisan('integrations:check')
            ->expectsOutputToContain('баланс 1425')
            ->expectsOutputToContain('@kids_bot')
            ->expectsOutputToContain('магазин 100500, тестовый')
            ->assertSuccessful();

        Http::assertSent(fn (Request $request) => str_starts_with($request->url(), 'https://api.yookassa.ru/v3/me')
            && $request->header('Authorization')[0] === 'Basic '.base64_encode('shop:secret'));
    }
}
