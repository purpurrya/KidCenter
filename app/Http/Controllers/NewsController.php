<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Site\BuildSeo;
use App\Models\News;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class NewsController extends Controller
{
    private const int PER_PAGE = 6;

    public function __construct(private readonly BuildSeo $seo) {}

    public function index(Request $request): Response
    {
        $page = News::query()->visible()->paginate(self::PER_PAGE);

        abort_if($page->currentPage() > max(1, $page->lastPage()), 404);

        return Inertia::render('News', [
            'news' => collect($page->items())->map(fn (News $news) => $news->card())->values(),
            'pagination' => ['currentPage' => $page->currentPage(), 'lastPage' => max(1, $page->lastPage())],
            'seo' => $this->seo->handle(
                title: $page->currentPage() > 1 ? "Новости — страница {$page->currentPage()}" : 'Новости',
                description: 'Новости детского центра «Балаганчик»: выставки, мастер-классы, расписание и изменения в работе центра.',
            ),
        ]);
    }

    public function show(string $slug): Response
    {
        $news = News::query()->visible()->where('slug', $slug)->firstOrFail();

        return Inertia::render('news/Show', [
            'article' => [...$news->card(), 'body' => (string) $news->body],
            'latest' => News::query()->visible()->whereKeyNot($news->id)->limit(3)->get()
                ->map(fn (News $item) => $item->card())->values(),
            'seo' => $this->seo->handle(
                title: $news->seo_title ?: $news->title,
                description: $news->seo_description ?: $news->body,
                image: $news->image,
                keywords: $news->seo_keywords,
            ),
        ]);
    }
}
