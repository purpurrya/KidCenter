<?php

declare(strict_types=1);

namespace App\Actions\Content;

use App\Actions\Site\BuildSeo;
use App\Enums\PageKey;
use App\Models\Page;
use App\Support\Media;

class GetSection
{
    public function __construct(private readonly BuildSeo $seo) {}

    /** @return array{page: array{title: string, lead: ?string, body: ?string, image: ?string}, seo: array} */
    public function handle(PageKey $key): array
    {
        $page = Page::forKey($key);

        return [
            'page' => [
                'title' => $page->title ?? $key->getLabel(),
                'lead' => $page?->lead,
                'body' => $page?->body,
                'image' => Media::url($page?->image),
            ],
            'seo' => $this->seo->handle(
                title: $key === PageKey::Home ? null : ($page?->seo_title ?: $page?->title ?: $key->getLabel()),
                description: $page?->seo_description ?: $page?->lead,
                image: $page?->image,
                keywords: $page?->seo_keywords,
            ),
        ];
    }
}
