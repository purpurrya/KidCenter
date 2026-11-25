<?php

declare(strict_types=1);

namespace App\Actions\Account;

use App\Enums\ContactRequestStatus;
use App\Enums\ServiceType;
use App\Models\ContactRequest;
use App\Models\Customer;
use App\Models\Service;

class GetBookingRequests
{
    /** @return list<array{id: string, title: string, place: ?string, from: ?string, to: ?string, seats: int, total: float, status: string, children: list<string>, included: list<array{title: string, details?: ?string}>}> */
    public function handle(Customer $customer): array
    {
        $requests = ContactRequest::query()
            ->where('customer_id', $customer->id)
            ->whereNotNull('booking_title')
            ->latest()
            ->limit(50)
            ->get();

        // Old requests only stored a title. Match the current package only if the title is unambiguous.
        $legacyPackages = $requests->contains(fn (ContactRequest $request) => $request->booking_included === null
            && str_starts_with((string) $request->booking_title, 'Пакет «'))
            ? Service::query()->ofType(ServiceType::Package)->get(['title', 'included'])
                ->groupBy(fn (Service $service) => "Пакет «{$service->title}»")
                ->filter(fn ($matches) => $matches->count() === 1)
                ->map(fn ($matches) => $matches->first()->included)
            : collect();

        return $requests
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
                'included' => $request->booking_included ?? $legacyPackages->get($request->booking_title) ?? [],
            ])
            ->values()
            ->all();
    }
}
