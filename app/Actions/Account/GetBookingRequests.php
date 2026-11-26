<?php

declare(strict_types=1);

namespace App\Actions\Account;

use App\Enums\ContactRequestStatus;
use App\Enums\ServiceType;
use App\Http\Resources\ServiceResource;
use App\Http\Resources\TicketResource;
use App\Models\ContactRequest;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Ticket;
use Illuminate\Database\Eloquent\Collection;

class GetBookingRequests
{
    /** @return list<array{id: string, title: string, place: ?string, from: ?string, to: ?string, seats: int, total: float, status: string, children: list<string>, included: list<array{title: string, details?: ?string}>, repeat: ?array{kind: string, item: array<string, mixed>, childIds: list<int>}}> */
    public function handle(Customer $customer): array
    {
        $requests = ContactRequest::query()
            ->where('customer_id', $customer->id)
            ->whereNotNull('booking_title')
            ->latest()
            ->limit(50)
            ->get();

        $legacyPackages = $requests->contains(fn (ContactRequest $request) => $request->booking_included === null
            && str_starts_with((string) $request->booking_title, 'Пакет «'))
            ? Service::query()->ofType(ServiceType::Package)->get(['title', 'included'])
                ->groupBy(fn (Service $service) => "Пакет «{$service->title}»")
                ->filter(fn ($matches) => $matches->count() === 1)
                ->map(fn ($matches) => $matches->first()->included)
            : collect();

        $services = Service::query()->published()
            ->whereKey($requests->where('offer_type', 'service')->pluck('offer_id')->filter())
            ->get()->keyBy('id');
        $tickets = Ticket::query()->published()
            ->whereKey($requests->where('offer_type', 'ticket')->pluck('offer_id')->filter())
            ->get()->keyBy('id');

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
                'children' => collect($request->booking_children ?? [])->pluck('name')->values()->all(),
                'included' => $request->booking_included ?? $legacyPackages->get($request->booking_title) ?? [],
                'repeat' => $this->repeat($request, $services, $tickets),
            ])
            ->values()
            ->all();
    }

    /**
     * @param  Collection<int, Service>  $services
     * @param  Collection<int, Ticket>  $tickets
     * @return ?array{kind: string, item: array<string, mixed>, childIds: list<int>}
     */
    private function repeat(ContactRequest $request, Collection $services, Collection $tickets): ?array
    {
        $item = match ($request->offer_type) {
            'service' => ($service = $services->get((int) $request->offer_id)) ? ServiceResource::make($service)->resolve() : null,
            'ticket' => ($ticket = $tickets->get((int) $request->offer_id)) ? TicketResource::make($ticket)->resolve() : null,
            default => null,
        };

        if ($item === null) {
            return null;
        }

        return [
            'kind' => (string) $request->offer_type,
            'item' => $item,
            'childIds' => collect($request->booking_children ?? [])->pluck('id')->map(fn ($id) => (int) $id)->values()->all(),
        ];
    }
}
