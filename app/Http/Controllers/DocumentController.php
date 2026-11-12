<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Content\GetSection;
use App\Actions\Site\BuildSeo;
use App\Enums\PageKey;
use App\Models\LegalDocument;
use App\Support\Media;
use Inertia\Inertia;
use Inertia\Response;

class DocumentController extends Controller
{
    public function index(GetSection $section): Response
    {
        return Inertia::render('documents/Index', [
            ...$section->handle(PageKey::Documents),
            'documents' => LegalDocument::query()->published()->ordered()->get()
                ->map(fn (LegalDocument $document) => [
                    'title' => $document->title,
                    'kind' => $document->kind->getLabel(),
                    'href' => route('documents.show', $document->slug),
                ]),
        ]);
    }

    public function show(string $slug, BuildSeo $seo): Response
    {
        $document = LegalDocument::query()->published()->where('slug', $slug)->firstOrFail();

        return Inertia::render('documents/Show', [
            'document' => [
                'title' => $document->title,
                'body' => $document->body,
                'file' => Media::url($document->file),
                'version' => $document->version,
                'updatedAt' => $document->updated_at->format('d.m.Y'),
            ],
            'seo' => $seo->handle(title: $document->title, description: $document->body),
        ]);
    }
}
