<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Actions\Cafe\SyncCafeMenu;
use App\Integrations\Iiko\IikoClient;
use App\Integrations\Iiko\IikoException;
use App\Models\MenuCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SyncCafeMenuTest extends TestCase
{
    use RefreshDatabase;

    private const COCOA = '11111111-1111-1111-1111-111111111111';

    private const JUICE = '22222222-2222-2222-2222-222222222222';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.iiko.api_login' => 'test-login',
            'services.iiko.organization_id' => 'org-1',
        ]);
        $this->app->forgetInstance(IikoClient::class);
    }

    #[Test]
    public function it_updates_prices_and_stop_list(): void
    {
        $category = MenuCategory::query()->create(['name' => 'Напитки']);
        $cocoa = $category->items()->create(['name' => 'Какао', 'price' => 150, 'iiko_id' => self::COCOA]);
        $juice = $category->items()->create(['name' => 'Сок', 'price' => 120, 'iiko_id' => self::JUICE, 'in_stop_list' => true]);
        $manual = $category->items()->create(['name' => 'Пирожное', 'price' => 200]);

        Http::fake([
            '*/api/1/access_token' => Http::response(['token' => 'secret']),
            '*/api/1/nomenclature' => Http::response(['products' => [
                $this->product(self::COCOA, 180),
                $this->product(self::JUICE, 120),
            ]]),
            '*/api/1/stop_lists' => Http::response(['terminalGroupStopLists' => [[
                'items' => [['items' => [['productId' => self::COCOA, 'balance' => 0]]]],
            ]]]),
        ]);

        $stats = app(SyncCafeMenu::class)->handle();

        $this->assertSame(['prices' => 1, 'stopped' => 1, 'resumed' => 1], $stats);
        $this->assertSame('180.00', $cocoa->fresh()->price);
        $this->assertTrue($cocoa->fresh()->in_stop_list);
        $this->assertFalse($juice->fresh()->in_stop_list);
        $this->assertNull($manual->fresh()->synced_at);

        Http::assertSent(fn ($request) => $request->hasHeader('Authorization', 'Bearer secret')
            && str_ends_with($request->url(), '/api/1/nomenclature'));
    }

    #[Test]
    public function item_stays_available_if_one_terminal_group_has_it(): void
    {
        $item = MenuCategory::query()->create(['name' => 'Напитки'])
            ->items()->create(['name' => 'Какао', 'iiko_id' => self::COCOA]);

        Http::fake([
            '*/api/1/access_token' => Http::response(['token' => 'secret']),
            '*/api/1/nomenclature' => Http::response(['products' => []]),
            '*/api/1/stop_lists' => Http::response(['terminalGroupStopLists' => [[
                'items' => [
                    ['items' => [['productId' => self::COCOA, 'balance' => 0]]],
                    ['items' => [['productId' => self::COCOA, 'balance' => 3]]],
                ],
            ]]]),
        ]);

        app(SyncCafeMenu::class)->handle();

        $this->assertFalse($item->fresh()->in_stop_list);
    }

    #[Test]
    public function iiko_error_does_not_change_menu(): void
    {
        $item = MenuCategory::query()->create(['name' => 'Напитки'])
            ->items()->create(['name' => 'Какао', 'price' => 150, 'iiko_id' => self::COCOA]);

        Http::fake([
            '*/api/1/access_token' => Http::response(['token' => 'secret']),
            '*/api/1/nomenclature' => Http::response(['errorDescription' => 'Organization not found'], 400),
        ]);

        try {
            app(SyncCafeMenu::class)->handle();
            $this->fail('Ожидали IikoException');
        } catch (IikoException $e) {
            $this->assertStringContainsString('Organization not found', $e->getMessage());
        }

        $this->assertSame('150.00', $item->fresh()->price);
    }

    #[Test]
    public function command_warns_when_iiko_is_not_configured(): void
    {
        config(['services.iiko.api_login' => '']);
        $this->app->forgetInstance(IikoClient::class);

        $this->artisan('cafe:sync')->expectsOutputToContain('iiko не настроен')->assertFailed();
    }

    private function product(string $id, float $price): array
    {
        return [
            'id' => $id,
            'sizePrices' => [['sizeId' => null, 'price' => ['currentPrice' => $price, 'isIncludedInMenu' => true]]],
        ];
    }
}
