<?php

declare(strict_types=1);

namespace App\Actions\Account;

use App\Enums\ContactRequestStatus;
use App\Models\ContactRequest;
use App\Models\Customer;

class GetBookingRequests
{
    /** @return list<array{id: string, title: string, place: ?string, from: ?string, to: ?string, seats: int, total: float, status: string, children: list<string>}> */
    public function handle(Customer $customer): array
    {
        return ContactRequest::query()
            ->where('customer_id', $customer->id)
            ->whereNotNull('booking_title')
            ->latest()
            ->limit(50)
            ->get()
            ->map(fn (ContactRequest $request) => [
                'id' => 'З-'.$request->id,
                'title' => (string) $request->booking_title,
                'place' => null,
                'from' => $request->visit_time
                    ? $request->visit_date?->setTimeFromTimeString($request->visit_time)->toIso8601String()
                    : $request->visit_date?->toDateString(),
                'to' => null,
                'seats' => (int) $request->children_count,
                'total' => (float) $request->price,
                'status' => $request->status === ContactRequestStatus::New ? 'requested' : 'processed',
                'children' => [],
            ])
            ->values()
            ->all();
    }
}
