<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Content\GetSection;
use App\Enums\FaqSection;
use App\Enums\PageKey;
use App\Http\Resources\TicketResource;
use App\Models\Faq;
use App\Models\News;
use App\Models\Ticket;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(GetSection $section): Response
    {
        return Inertia::render('Home', [
            ...$section->handle(PageKey::Home),
            'tickets' => TicketResource::collection(Ticket::query()->published()->ordered()->get()),
            'faq' => Faq::forSection(FaqSection::Visit),
            'news' => News::query()->visible()->limit(3)->get()->map(fn (News $news) => $news->card())->values(),
        ]);
    }
}
