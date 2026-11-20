<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\ServiceType;
use App\Models\Attraction;
use App\Models\LegalDocument;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Ticket;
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
            ['/tickets-and-services', 'Tickets'],
            ['/space', 'Space'],
            ['/party-rooms', 'Rooms'],
            ['/quests', 'Quests'],
            ['/party-packages', 'Packages'],
            ['/animators', 'Animators'],
            ['/cafe', 'Cafe'],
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
    public function trailing_slash_from_markup_links_works(): void
    {
        $this->get('/party-rooms/')->assertOk();
    }

    #[Test]
    public function home_shows_published_tickets_and_visit_faq(): void
    {
        Ticket::query()->where('title', 'Вечерний билет')->update(['is_published' => false]);

        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->has('tickets', 2)
            ->where('tickets.0.title', 'Будний день')
            ->where('tickets.0.price', '900 ₽')
            ->where('tickets.1.variant', 'weekend')
            ->has('faq', 6)
        );
    }

    #[Test]
    public function service_page_shows_only_its_type_with_facts(): void
    {
        $this->get('/quests')->assertInertia(fn (Assert $page) => $page
            ->has('services', 3)
            ->where('services.0.title', 'Секрет мастерской')
            ->where('services.0.facts.0', ['icon' => 'cakeFill', 'text' => '6–9 лет'])
            ->where('services.0.priceUnit', 'за команду')
            ->has('faq', 3)
        );

        Service::query()->ofType(ServiceType::Room)->first()->update(['is_published' => false]);

        $this->get('/party-rooms')->assertInertia(fn (Assert $page) => $page->has('services', 1));
    }

    #[Test]
    public function packages_show_included_items(): void
    {
        $this->get('/party-packages')->assertInertia(fn (Assert $page) => $page
            ->where('services.0.tone', 'red')
            ->where('services.0.included.0', ['title' => 'Пати-комната', 'details' => '2 часа'])
        );
    }

    #[Test]
    public function space_shows_gallery_and_attractions_with_age_labels(): void
    {
        Attraction::query()->create(['title' => 'Новая горка', 'group' => 'older', 'age_from' => 4, 'sort' => 99]);

        $this->get('/space')->assertInertia(fn (Assert $page) => $page
            ->has('slides', 3)
            ->has('attractions', 20)
            ->where('attractions.19.age', 'От 4 лет')
            ->where('attractions.19.group', 'older')
        );
    }

    #[Test]
    public function layout_has_contacts_and_lime_links(): void
    {
        SiteSetting::current()->update(['lime_account_url' => 'https://lime.example/account']);

        $this->get('/')->assertInertia(fn (Assert $page) => $page
            ->where('layout.phones.0.href', 'tel:+74232000000')
            ->where('layout.messengers.0.href', 'https://t.me/balaganchik')
            ->where('layout.site.accountUrl', 'https://lime.example/account')
            ->where('layout.site.bookingUrl', null)
            ->where('layout.site.legalInfo', fn (string $info) => str_contains($info, 'ИНН'))
            ->where('layout.site.routeUrl', 'https://yandex.ru/maps/?rtext=~43.212514%2C131.951206&rtt=auto')
            ->where('layout.site.coordinates', [131.951206, 43.212514])
        );
    }

    #[Test]
    public function cafe_marks_items_from_stop_list(): void
    {
        MenuItem::query()->where('name', 'Пепперони')->update(['in_stop_list' => true]);

        $this->get('/cafe')->assertInertia(fn (Assert $page) => $page
            ->where('categories.0.title', 'Пицца')
            ->where('categories.0.products.0.available', true)
            ->where('categories.0.products.1.available', false)
        );
    }

    #[Test]
    public function contacts_page_has_travel_cards(): void
    {
        $this->get('/contacts')->assertInertia(fn (Assert $page) => $page
            ->has('travel', 3)
            ->where('travel.2.title', 'Вход и 4 этаж')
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
            ->assertSee(url('/party-rooms'))
            ->assertSee(url('/documents/offer'));

        $this->assertStringStartsWith('<?xml version="1.0" encoding="UTF-8"?>', $this->get('/sitemap.xml')->getContent());
    }

    #[Test]
    public function seo_keywords_come_from_page_or_site_defaults(): void
    {
        SiteSetting::current()->update(['seo_keywords' => 'детский центр, Владивосток']);
        Page::query()->where('slug', 'safety')->update(['seo_keywords' => 'безопасность, правила']);

        $this->get('/safety')->assertInertia(fn (Assert $page) => $page->where('seo.keywords', 'безопасность, правила'));
        $this->get('/cafe')->assertInertia(fn (Assert $page) => $page->where('seo.keywords', 'детский центр, Владивосток'));
    }

    #[Test]
    public function description_from_text_keeps_spaces_between_blocks(): void
    {
        Page::query()->where('slug', 'safety')->update(['lead' => null, 'body' => '<p>Первый абзац.</p><h2>Заголовок</h2><ul><li>Пункт</li></ul>']);

        $this->get('/safety')->assertInertia(fn (Assert $page) => $page->where('seo.description', 'Первый абзац. Заголовок Пункт'));
    }
}
