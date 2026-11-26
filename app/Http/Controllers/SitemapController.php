<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\LegalDocument;
use App\Models\News;
use App\Models\Page;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = Page::query()->published()->ordered()->get()
            ->map(fn (Page $page) => ['loc' => $page->url(), 'lastmod' => $page->updated_at])
            ->concat(LegalDocument::query()->published()->get()->map(fn (LegalDocument $document) => [
                'loc' => route('documents.show', $document->slug),
                'lastmod' => $document->updated_at,
            ]))
            ->concat(News::query()->visible()->get()->map(fn (News $news) => [
                'loc' => route('news.show', $news->slug),
                'lastmod' => $news->updated_at,
            ]));

        return response('<?xml version="1.0" encoding="UTF-8"?>'."\n".view('sitemap', ['urls' => $urls])->render())
            ->header('Content-Type', 'application/xml');
    }
}
