<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Content\GetSection;
use App\Actions\Site\BuildRouteLinks;
use App\Enums\PageKey;
use App\Http\Resources\MenuCategoryResource;
use App\Http\Resources\PartyOfferResource;
use App\Http\Resources\ZoneResource;
use App\Models\Album;
use App\Models\Faq;
use App\Models\MenuCategory;
use App\Models\PartyOffer;
use App\Models\Photo;
use App\Models\SiteSetting;
use App\Models\Zone;
use App\Support\Media;
use Inertia\Inertia;
use Inertia\Response;

class SectionController extends Controller
{
    public function __construct(private readonly GetSection $section) {}

    public function zones(): Response
    {
        return Inertia::render('Zones', [
            ...$this->section->handle(PageKey::Zones),
            'zones' => ZoneResource::collection(Zone::query()->published()->ordered()->get()),
        ]);
    }

    public function parties(): Response
    {
        return Inertia::render('Parties', [
            ...$this->section->handle(PageKey::Parties),
            'offers' => PartyOfferResource::collection(PartyOffer::query()->published()->ordered()->get()),
        ]);
    }

    public function cafe(): Response
    {
        $categories = MenuCategory::query()->published()->ordered()
            ->with(['items' => fn ($query) => $query->published()->ordered()])
            ->get()
            ->filter(fn (MenuCategory $category) => $category->items->isNotEmpty());

        return Inertia::render('Cafe', [
            ...$this->section->handle(PageKey::Cafe),
            'categories' => MenuCategoryResource::collection($categories->values()),
        ]);
    }

    public function gallery(): Response
    {
        $albums = Album::query()->published()->ordered()->with('photos')->get()
            ->filter(fn (Album $album) => $album->photos->isNotEmpty())
            ->map(fn (Album $album) => [
                'id' => $album->id,
                'title' => $album->title,
                'photos' => $album->photos->map(fn (Photo $photo) => [
                    'id' => $photo->id,
                    'src' => Media::url($photo->path),
                    'caption' => $photo->caption,
                ]),
            ]);

        return Inertia::render('Gallery', [
            ...$this->section->handle(PageKey::Gallery),
            'albums' => $albums->values(),
        ]);
    }

    public function faq(): Response
    {
        return Inertia::render('Faq', [
            ...$this->section->handle(PageKey::Faq),
            'items' => Faq::query()->published()->ordered()->get(['id', 'question', 'answer']),
        ]);
    }

    public function contacts(BuildRouteLinks $routeLinks): Response
    {
        $settings = SiteSetting::current();

        return Inertia::render('Contacts', [
            ...$this->section->handle(PageKey::Contacts),
            'location' => [
                'address' => $settings->address,
                'parking' => $settings->parking_info,
                'transport' => $settings->transport_info,
                'routes' => $routeLinks->handle($settings),
            ],
        ]);
    }
}
