<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Site\BuildSeo;
use App\Models\Page;
use App\Support\Media;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function __invoke(string $slug, BuildSeo $seo): Response
    {
        $page = Page::query()->published()->whereNull('key')->where('slug', $slug)->firstOrFail();

        return Inertia::render('Page', [
            'page' => [
                'title' => $page->title,
                'lead' => $page->lead,
                'body' => $page->body,
                'image' => Media::url($page->image),
            ],
            'seo' => $seo->handle(
                title: $page->seo_title ?: $page->title,
                description: $page->seo_description ?: $page->lead ?: $page->body,
                image: $page->image,
                keywords: $page->seo_keywords,
            ),
        ]);
    }
}
