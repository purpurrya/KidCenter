<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\News;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class NewsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DemoSeeder::class);
        $this->travelTo('2026-11-26 12:00:00');
    }

    #[Test]
    public function home_shows_three_latest_news(): void
    {
        $this->get('/')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->has('news', 3)
            ->where('news.0.slug', 'collage-exhibition')
            ->where('showNewsNavigation', true));
    }

    #[Test]
    public function news_list_is_paginated(): void
    {
        $this->get('/news')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('News')
            ->has('news', 6)
            ->where('pagination', ['currentPage' => 1, 'lastPage' => 2]));

        $this->get('/news?page=2')->assertInertia(fn (Assert $page) => $page->has('news', 2));
        $this->get('/news?page=3')->assertNotFound();
    }

    #[Test]
    public function article_shows_latest_without_itself(): void
    {
        $this->get('/news/reading-corner')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('news/Show')
            ->where('article.slug', 'reading-corner')
            ->has('latest', 3)
            ->where('latest.0.slug', 'collage-exhibition')
            ->where('latest.1.slug', 'puppet-workshop'));
    }

    #[Test]
    public function hidden_and_future_news_are_not_shown(): void
    {
        News::query()->where('slug', 'reading-corner')->update(['is_published' => false]);
        News::query()->where('slug', 'puppet-workshop')->update(['published_at' => now()->addDay()]);

        $this->get('/news/reading-corner')->assertNotFound();
        $this->get('/news/puppet-workshop')->assertNotFound();
        $this->get('/news/missing')->assertNotFound();
        $this->get('/news')->assertInertia(fn (Assert $page) => $page->where('pagination.lastPage', 1)->has('news', 6));
    }

    #[Test]
    public function navigation_hides_news_when_there_are_none(): void
    {
        News::query()->delete();

        $this->get('/')->assertInertia(fn (Assert $page) => $page->where('news', [])->where('showNewsNavigation', false));
        $this->get('/news')->assertOk()->assertInertia(fn (Assert $page) => $page->where('news', []));
    }

    #[Test]
    public function sitemap_lists_news(): void
    {
        $this->get('/sitemap.xml')->assertOk()->assertSee(url('/news/collage-exhibition'));
    }

    #[Test]
    public function admin_manages_news(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/admin/news')->assertOk()->assertSee('В холле открылась выставка детских коллажей');
        $this->get('/admin/news/create')->assertOk();
        $this->get('/admin/news/'.News::query()->value('id').'/edit')->assertOk();
    }
}
