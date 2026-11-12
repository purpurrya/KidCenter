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
            'flash' => [
                'contactRequestSent' => (bool) $request->session()->get('contactRequestSent'),
            ],
        ];
    }
}
