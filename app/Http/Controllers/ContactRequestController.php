<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\ContactRequests\SubmitContactRequest;
use App\Http\Requests\StoreContactRequest;
use Illuminate\Http\RedirectResponse;

class ContactRequestController extends Controller
{
    public function __invoke(StoreContactRequest $request, SubmitContactRequest $submit): RedirectResponse
    {
        $submit->handle($request->safe()->only(['name', 'phone', 'comment', 'source']), $request->ip());

        return back()->with('contactRequestSent', true);
    }
}
