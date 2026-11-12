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
        private readonly BuildRouteLinks $routeLinks,
    ) {}

    public function handle(): array
    {
        $settings = SiteSetting::current();
        $routes = $this->routeLinks->handle($settings);

        return [
            'site' => [
                'name' => $settings->site_name,
                'email' => $settings->email,
                'address' => $settings->address,
                'venue' => $settings->venue_name,
                'floor' => $settings->floor,
                'workingDays' => $settings->working_days,
                'workingHours' => $settings->working_hours,
                'legalInfo' => $settings->legal_info,
                'accountUrl' => $settings->lime_account_url,
                'bookingUrl' => $settings->lime_booking_url,
                'privacyUrl' => $this->privacyUrl(),
                'routeUrl' => $routes['yandex'] ?? null,
                'coordinates' => $settings->hasCoordinates()
                    ? [(float) $settings->longitude, (float) $settings->latitude]
                    : null,
                'mapZoom' => $settings->map_zoom,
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
            'footer' => [
                'pages' => Page::query()->published()->ordered()
                    ->whereNull('key')
                    ->where('show_in_footer', true)
                    ->get()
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
