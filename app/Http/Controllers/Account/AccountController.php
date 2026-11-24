<?php

declare(strict_types=1);

namespace App\Http\Controllers\Account;

use App\Actions\Account\GetBookingHistory;
use App\Actions\Account\GetBookingRequests;
use App\Actions\Site\BuildSeo;
use App\Http\Controllers\Controller;
use App\Models\Child;
use App\Models\Customer;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AccountController extends Controller
{
    public function __construct(
        private readonly BuildSeo $seo,
        private readonly GetBookingHistory $bookings,
        private readonly GetBookingRequests $requests,
    ) {}

    public function visits(Request $request): Response
    {
        /** @var Customer $customer */
        $customer = $request->user('customer');
        $bookings = $this->bookings->handle($customer);

        return $this->render($request, 'visits', 'Посещения', [
            'bookings' => collect($this->requests->handle($customer))
                ->concat($bookings ?? [])
                ->sortByDesc('from')
                ->values(),
            'bookingsFailed' => $bookings === null,
        ]);
    }

    public function children(Request $request): Response
    {
        return $this->render($request, 'children', 'Дети');
    }

    public function profile(Request $request): Response
    {
        return $this->render($request, 'profile', 'Профиль');
    }

    /** @param  array<string, mixed>  $extra */
    private function render(Request $request, string $section, string $title, array $extra = []): Response
    {
        /** @var Customer $customer */
        $customer = $request->user('customer');

        return Inertia::render('account/Index', [
            'section' => $section,
            'profile' => $customer->only('name', 'phone', 'email'),
            'children' => $customer->children->map(fn (Child $child) => [
                'id' => $child->id,
                'name' => $child->name,
                'birthday' => $child->birthday->toDateString(),
            ]),
            'bookings' => [],
            'bookingsFailed' => false,
            'seo' => $this->seo->handle(title: "Личный кабинет — {$title}"),
            ...$extra,
        ]);
    }
}
