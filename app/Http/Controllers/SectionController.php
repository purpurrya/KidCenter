<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Content\GetSection;
use App\Enums\PageKey;
use App\Enums\ServiceType;
use App\Http\Resources\MenuCategoryResource;
use App\Http\Resources\ServiceResource;
use App\Http\Resources\TicketResource;
use App\Models\Album;
use App\Models\Attraction;
use App\Models\Faq;
use App\Models\MenuCategory;
use App\Models\Photo;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Ticket;
use App\Support\Media;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Inertia\Inertia;
use Inertia\Response;

class SectionController extends Controller
{
    public function __construct(private readonly GetSection $section) {}

    public function tickets(): Response
    {
        return Inertia::render('Tickets', [
            ...$this->section->handle(PageKey::Tickets),
            'tickets' => $this->publishedTickets(),
        ]);
    }

    public function space(): Response
    {
        $photos = Album::query()->published()->ordered()->with('photos')->get()
            ->flatMap(fn (Album $album) => $album->photos->map(fn (Photo $photo) => [
                'image' => Media::url($photo->path),
                'alt' => $photo->caption ?? $album->title,
            ]));

        return Inertia::render('Space', [
            ...$this->section->handle(PageKey::Space),
            'slides' => $photos->values(),
            'attractions' => Attraction::query()->published()->ordered()->get()
                ->map(fn (Attraction $attraction) => [
                    'id' => (string) $attraction->id,
                    'group' => $attraction->group->value,
                    'title' => $attraction->title,
                    'age' => $attraction->ageLabel(),
                    'image' => Media::url($attraction->image),
                ]),
            'tickets' => $this->publishedTickets(),
        ]);
    }

    public function rooms(): Response
    {
        return $this->services(PageKey::Rooms, ServiceType::Room, 'Rooms');
    }

    public function quests(): Response
    {
        return $this->services(PageKey::Quests, ServiceType::Quest, 'Quests');
    }

    public function packages(): Response
    {
        return $this->services(PageKey::Packages, ServiceType::Package, 'Packages');
    }

    public function animators(): Response
    {
        return $this->services(PageKey::Animators, ServiceType::Animator, 'Animators');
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

    public function contacts(): Response
    {
        $settings = SiteSetting::current();

        return Inertia::render('Contacts', [
            ...$this->section->handle(PageKey::Contacts),
            'travel' => array_values(array_filter([
                ['icon' => 'car', 'title' => 'На автомобиле', 'text' => $settings->parking_info],
                ['icon' => 'map-pin', 'title' => "На общественном\nтранспорте", 'text' => $settings->transport_info],
                ['icon' => 'stairs', 'title' => $settings->floor ? "Вход и {$settings->floor}" : 'Вход', 'text' => $settings->entrance_info],
            ], fn (array $card) => filled($card['text']))),
        ]);
    }

    private function services(PageKey $page, ServiceType $type, string $component): Response
    {
        return Inertia::render($component, [
            ...$this->section->handle($page),
            'services' => ServiceResource::collection(Service::query()->published()->ordered()->ofType($type)->get()),
            'faq' => Faq::forSection($type->faqSection()),
        ]);
    }

    private function publishedTickets(): AnonymousResourceCollection
    {
        return TicketResource::collection(Ticket::query()->published()->ordered()->get());
    }
}
