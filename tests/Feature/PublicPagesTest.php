<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\LegalDocument;
use App\Models\MenuCategory;
use App\Models\Page;
use App\Models\PartyOffer;
use App\Models\SiteSetting;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DemoSeeder::class);
    }

    public static function sections(): array
    {
        return [
            ['/', 'Home'],
            ['/zones', 'Zones'],
            ['/parties', 'Parties'],
            ['/cafe', 'Cafe'],
            ['/gallery', 'Gallery'],
            ['/faq', 'Faq'],
            ['/contacts', 'Contacts'],
            ['/documents', 'documents/Index'],
            ['/safety', 'Page'],
        ];
    }

    #[Test]
    #[DataProvider('sections')]
    public function section_opens(string $url, string $component): void
    {
        $this->get($url)
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component($component)
                ->has('seo.title')
                ->has('layout.site.name')
            );
    }

    #[Test]
    public function parties_page_shows_published_offers_in_order(): void
    {
        PartyOffer::query()->where('title', 'Пати-комната')->update(['is_published' => false]);

        $this->get('/parties')->assertInertia(fn (Assert $page) => $page
            ->has('offers', 2)
            ->where('offers.0.title', 'Входной билет')
            ->where('offers.1.bookingUrl', 'https://example.ru/lime-widget')
        );
    }

    #[Test]
    public function layout_has_phone_and_messenger_links(): void
    {
        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->where('layout.phones.0.href', 'tel:+74232000000')
            ->where('layout.messengers.0.href', 'https://t.me/kidscenter')
            ->where('layout.messengers.1.href', 'https://wa.me/79000000000')
        );
    }

    #[Test]
    public function account_button_leads_to_lime(): void
    {
        SiteSetting::current()->update(['lime_account_url' => 'https://lime.example/account']);

        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->where('layout.site.accountUrl', 'https://lime.example/account')
        );
    }

    #[Test]
    public function cafe_marks_items_from_stop_list(): void
    {
        MenuCategory::query()->first()->items()->where('name', 'Какао')->update(['in_stop_list' => true]);

        $this->get('/cafe')->assertInertia(fn (Assert $page) => $page
            ->where('categories.0.items.0.available', true)
            ->where('categories.0.items.1.available', false)
        );
    }

    #[Test]
    public function contacts_page_builds_route_links(): void
    {
        $this->get('/contacts')->assertInertia(fn (Assert $page) => $page
            ->where('location.routes.yandex', 'https://yandex.ru/maps/?rtext=~43.115536%2C131.885485&rtt=auto')
            ->where('location.routes.dgis', 'https://2gis.ru/routeSearch/rsType/car/to/131.885485%2C43.115536')
        );
    }

    #[Test]
    public function unpublished_and_unknown_pages_are_not_found(): void
    {
        Page::query()->where('slug', 'safety')->update(['is_published' => false]);

        $this->get('/safety')->assertNotFound();
        $this->get('/no-such-page')->assertNotFound();
        $this->get('/documents/no-such-document')->assertNotFound();
    }

    #[Test]
    public function document_page_shows_current_version(): void
    {
        LegalDocument::query()->where('slug', 'offer')->first()->update(['body' => '<p>Новая редакция</p>']);

        $this->get('/documents/offer')->assertInertia(fn (Assert $page) => $page
            ->component('documents/Show')
            ->where('document.version', 2)
        );
    }

    #[Test]
    public function sitemap_lists_pages_and_documents(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee(url('/zones'))
            ->assertSee(url('/documents/offer'));
    }
}
