<?php

declare(strict_types=1);

namespace App\Providers;

use App\Integrations\Iiko\IikoClient;
use App\Integrations\Lime\LimeClient;
use App\Integrations\Lime\LimeShopClient;
use App\Integrations\Max\MaxClient;
use App\Integrations\RedSms\RedSmsClient;
use App\Integrations\YooKassa\YooKassaClient;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(IikoClient::class, fn () => new IikoClient(
            baseUrl: config('services.iiko.url'),
            apiLogin: (string) config('services.iiko.api_login'),
            organizationId: (string) config('services.iiko.organization_id'),
        ));

        $this->app->singleton(RedSmsClient::class, fn () => new RedSmsClient(
            baseUrl: config('services.redsms.url'),
            login: (string) config('services.redsms.login'),
            apiKey: (string) config('services.redsms.api_key'),
            sender: (string) config('services.redsms.sender'),
            route: (string) config('services.redsms.route'),
        ));

        $this->app->singleton(LimeClient::class, fn () => new LimeClient(
            baseUrl: config('services.lime.url'),
            token: (string) config('services.lime.token'),
            installationId: (int) config('services.lime.installation_id'),
        ));

        $this->app->singleton(LimeShopClient::class, fn () => new LimeShopClient(
            baseUrl: (string) config('services.lime.shop_url'),
            integrationId: (int) config('services.lime.integration_id'),
        ));

        $this->app->singleton(MaxClient::class, fn () => new MaxClient(
            baseUrl: config('services.max.url'),
            token: (string) config('services.max.token'),
            chatId: (string) config('services.max.chat_id'),
        ));

        $this->app->singleton(YooKassaClient::class, fn () => new YooKassaClient(
            baseUrl: config('services.yookassa.url'),
            shopId: (string) config('services.yookassa.shop_id'),
            secretKey: (string) config('services.yookassa.secret_key'),
        ));
    }

    public function boot(): void
    {
        if (parse_url((string) config('app.url'), PHP_URL_SCHEME) === 'https') {
            URL::forceHttps();
        }
        Model::shouldBeStrict(! $this->app->isProduction());

        JsonResource::withoutWrapping();

        RateLimiter::for('contact-requests', fn (Request $request) => Limit::perMinutes(10, 5)
            ->by($request->ip())
            ->response(fn () => back()->withErrors([
                'phone' => 'Слишком много заявок с этого устройства. Попробуйте позже или позвоните нам.',
            ])));

        RateLimiter::for('login-codes', fn (Request $request) => Limit::perMinutes(10, 10)
            ->by($request->ip())
            ->response(fn () => back()->withErrors([
                'phone' => 'Слишком много попыток. Попробуйте через несколько минут.',
            ])));
    }
}
