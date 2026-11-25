<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Actions\Site\GetLayoutData;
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
            'showNewsNavigation' => app()->environment('local') || config('app.news_preview'),
            'customer' => fn () => $request->user('customer')?->only('phone', 'name'),
            'flash' => [
                'contactRequestSent' => (bool) $request->session()->get('contactRequestSent'),
                'loginCodeSent' => $request->session()->get('loginCodeSent'),
                'bookingRequestSent' => $request->session()->get('bookingRequestSent'),
            ],
        ];
    }
}
