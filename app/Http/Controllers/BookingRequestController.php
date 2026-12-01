<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\ContactRequests\SubmitBookingRequest;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;

class BookingRequestController extends Controller
{
    public function __invoke(StoreBookingRequest $request, SubmitBookingRequest $submit): RedirectResponse
    {
        /** @var ?Customer $customer */
        $customer = $request->user('customer');

        $bookingRequest = $submit->handle(
            $request->safe()->only(['offer_type', 'offer_id', 'date', 'time', 'children', 'child_ids', 'name', 'phone', 'comment']),
            $customer,
            $request->ip(),
        );

        return back()->with('bookingRequestSent', $bookingRequest->id);
    }
}
