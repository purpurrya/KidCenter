<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Actions\Site\GetLayoutData;
use App\Models\Child;
use App\Models\Customer;
use App\Models\News;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'layout' => fn () => app(GetLayoutData::class)->handle(),
            'showNewsNavigation' => fn () => News::query()->visible()->exists(),
            'customer' => fn () => $this->customer($request),
            'flash' => [
                'contactRequestSent' => (bool) $request->session()->get('contactRequestSent'),
                'loginCodeSent' => $request->session()->get('loginCodeSent'),
                'bookingRequestSent' => $request->session()->get('bookingRequestSent'),
            ],
        ];
    }

    /** @return ?array{phone: string, name: ?string, children: list<array{id: int, name: string}>} */
    private function customer(Request $request): ?array
    {
        $customer = $request->user('customer');

        if (! $customer instanceof Customer) {
            return null;
        }

        return [
            'phone' => $customer->phone,
            'name' => $customer->name,
            'email' => $customer->email,
            'children' => $customer->children->map(fn (Child $child) => ['id' => $child->id, 'name' => $child->name])->values()->all(),
        ];
    }
}
