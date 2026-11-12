<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Content\GetSection;
use App\Enums\PageKey;
use App\Http\Resources\PartyOfferResource;
use App\Http\Resources\ZoneResource;
use App\Models\PartyOffer;
use App\Models\Zone;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(GetSection $section): Response
    {
        return Inertia::render('Home', [
            ...$section->handle(PageKey::Home),
            'zones' => ZoneResource::collection(Zone::query()->published()->ordered()->limit(6)->get()),
            'offers' => PartyOfferResource::collection(PartyOffer::query()->published()->ordered()->get()),
        ]);
    }
}
