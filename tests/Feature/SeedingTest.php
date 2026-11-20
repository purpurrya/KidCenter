<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\LegalDocument;
use App\Models\Page;
use App\Models\SiteSetting;
use App\Models\Ticket;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class SeedingTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function demo_content_is_off_by_default(): void
    {
        config(['app.demo_content' => false]);

        $this->seed(DatabaseSeeder::class);

        $this->assertSame(0, Ticket::query()->count());
        $this->assertNotNull(Page::query()->where('key', 'cafe')->first());
    }

    #[Test]
    public function demo_content_fills_empty_database(): void
    {
        config(['app.demo_content' => true]);

        $this->seed(DatabaseSeeder::class);

        $this->assertGreaterThan(0, Ticket::query()->count());
        $this->assertStringContainsString('<h2>', (string) Page::query()->where('slug', 'safety')->value('body'));
        $this->assertStringContainsString('152-ФЗ', (string) LegalDocument::query()->where('slug', 'privacy-policy')->value('body'));
    }

    #[Test]
    public function redeploy_keeps_settings_changed_in_admin(): void
    {
        config(['app.demo_content' => true]);
        $this->seed(DatabaseSeeder::class);

        SiteSetting::current()->update(['working_hours' => '09:00–21:00', 'email' => 'info@balaganchik.ru']);
        $tickets = Ticket::query()->count();

        $this->seed(DatabaseSeeder::class);

        $settings = SiteSetting::current();
        $this->assertSame('09:00–21:00', $settings->working_hours);
        $this->assertSame('info@balaganchik.ru', $settings->email);
        $this->assertSame($tickets, Ticket::query()->count());
    }
}
