<?php

declare(strict_types=1);

namespace App\Actions\Site;

use App\Enums\LegalDocumentKind;
use App\Enums\Messenger;
use App\Models\LegalDocument;
use App\Models\Page;
use App\Models\SiteSetting;

class GetLayoutData
{
    public function __construct(
        private readonly FormatPhoneLink $phoneLink,
        private readonly FormatMessengerLink $messengerLink,
    ) {}

    public function handle(): array
    {
        $settings = SiteSetting::current();

        $pages = Page::query()->published()->ordered()
            ->where(fn ($query) => $query->where('show_in_menu', true)->orWhere('show_in_footer', true))
            ->get();

        return [
            'site' => [
                'name' => $settings->site_name,
                'tagline' => $settings->tagline,
                'email' => $settings->email,
                'address' => $settings->address,
                'workingHours' => $settings->working_hours,
                'legalInfo' => $settings->legal_info,
                'accountUrl' => $settings->lime_account_url,
                'privacyUrl' => $this->privacyUrl(),
            ],
            'phones' => collect($settings->phones)
                ->filter(fn (array $phone) => filled($phone['number']))
                ->map(fn (array $phone) => [
                    'number' => $phone['number'],
                    'label' => $phone['label'] ?? null,
                    'href' => $this->phoneLink->handle($phone['number']),
                ])
                ->values(),
            'messengers' => collect($settings->messengers)
                ->filter(fn (array $row) => Messenger::tryFrom($row['type']) && filled($row['value']))
                ->map(function (array $row) {
                    $messenger = Messenger::from($row['type']);

                    return [
                        'type' => $messenger->value,
                        'label' => $messenger->getLabel(),
                        'href' => $this->messengerLink->handle($messenger, $row['value']),
                    ];
                })
                ->values(),
            'menu' => $pages->where('show_in_menu', true)
                ->map(fn (Page $page) => ['title' => $page->navTitle(), 'href' => $page->url()])
                ->values(),
            'footer' => [
                'pages' => $pages->where('show_in_footer', true)
                    ->map(fn (Page $page) => ['title' => $page->navTitle(), 'href' => $page->url()])
                    ->values(),
                'documents' => LegalDocument::query()->published()->ordered()
                    ->where('show_in_footer', true)
                    ->get(['title', 'slug'])
                    ->map(fn (LegalDocument $document) => [
                        'title' => $document->title,
                        'href' => route('documents.show', $document->slug),
                    ]),
            ],
        ];
    }

    private function privacyUrl(): ?string
    {
        $slug = LegalDocument::query()->published()
            ->where('kind', LegalDocumentKind::Privacy)
            ->value('slug');

        return $slug ? route('documents.show', $slug) : null;
    }
}
