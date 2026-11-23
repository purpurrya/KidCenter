<?php

declare(strict_types=1);

namespace App\Http\Controllers\Account;

use App\Actions\Site\BuildSeo;
use App\Http\Controllers\Controller;
use App\Models\Child;
use App\Models\Customer;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AccountController extends Controller
{
    public function __construct(private readonly BuildSeo $seo) {}

    public function visits(Request $request): Response
    {
        return $this->render($request, 'visits', 'Посещения');
    }

    public function children(Request $request): Response
    {
        return $this->render($request, 'children', 'Дети');
    }

    private function render(Request $request, string $section, string $title): Response
    {
        /** @var Customer $customer */
        $customer = $request->user('customer');

        return Inertia::render('account/Index', [
            'section' => $section,
            'children' => $customer->children->map(fn (Child $child) => [
                'id' => $child->id,
                'name' => $child->name,
                'birthday' => $child->birthday->toDateString(),
            ]),
            'bookings' => [],
            'seo' => $this->seo->handle(title: "Личный кабинет — {$title}"),
        ]);
    }
}
