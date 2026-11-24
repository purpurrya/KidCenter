<?php

declare(strict_types=1);

namespace App\Actions\Account;

use App\Integrations\Lime\LimeClient;
use App\Integrations\Lime\LimeException;
use App\Models\Customer;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class GetBookingHistory
{
    private const int KIND_PENDING = 0;

    public function __construct(private readonly LimeClient $lime) {}

    /**
     * @return ?list<array{id: string, title: string, place: ?string, from: ?string, to: ?string, seats: int, total: float, status: string, children: list<string>}>
     */
    public function handle(Customer $customer): ?array
    {
        if (! $this->lime->isConfigured()) {
            return [];
        }

        try {
            return Cache::remember('lime-bookings:'.$customer->id, now()->addMinutes(2), fn () => $this->load($customer->phone));
        } catch (LimeException $e) {
            report($e);

            return null;
        }
    }

    /** @return list<array{id: string, title: string, place: ?string, from: ?string, to: ?string, seats: int, total: float, status: string, children: list<string>}> */
    private function load(string $phone): array
    {
        $parentId = $this->lime->findCustomerIdByPhone($phone);

        if ($parentId === null) {
            return [];
        }

        $children = collect($this->lime->children($parentId))->pluck('name', 'id');

        $bookings = collect([$parentId, ...$children->keys()])
            ->flatMap(fn (int $id) => $this->lime->serviceBookings($id))
            ->filter(fn (array $booking) => isset($booking['id']))
            ->keyBy('id');

        return $bookings
            ->groupBy(fn (array $booking): string => (string) ($booking['serviceScheduleId'] ?? 'b'.$booking['id']))
            ->map(fn (Collection $group) => $this->visit($group->values()->all(), $children))
            ->sortByDesc('from')
            ->values()
            ->all();
    }

    /**
     * @param  list<array<string, mixed>>  $bookings
     * @param  Collection<int, string>  $children
     * @return array{id: string, title: string, place: ?string, from: ?string, to: ?string, seats: int, total: float, status: string, children: list<string>}
     */
    private function visit(array $bookings, Collection $children): array
    {
        $group = collect($bookings);
        $first = $group->first();
        $active = $group->reject(fn (array $booking) => (bool) ($booking['returned'] ?? false));
        $from = self::date($first['from'] ?? null);
        $counted = $active->isEmpty() ? $group : $active;

        return [
            'id' => (string) $group->min('id'),
            'title' => (string) ($first['serviceName'] ?? 'Посещение'),
            'place' => $first['venueName'] ?? $first['rootVenueName'] ?? null,
            'from' => $from?->toIso8601String(),
            'to' => self::date($first['to'] ?? null)?->toIso8601String(),
            'seats' => (int) $counted->sum(fn (array $booking) => (int) ($booking['amount'] ?? 1)),
            'total' => round((float) $counted->sum(fn (array $booking) => (float) ($booking['price'] ?? 0)), 2),
            'status' => match (true) {
                $active->isEmpty() => 'cancelled',
                $active->contains(fn (array $booking) => ($booking['kind'] ?? null) === self::KIND_PENDING) => 'pending',
                $from !== null && $from->isPast() => 'completed',
                default => 'confirmed',
            },
            'children' => $counted
                ->map(fn (array $booking) => $children->get((int) ($booking['customerId'] ?? 0)))
                ->filter()
                ->unique()
                ->values()
                ->all(),
        ];
    }

    private static function date(mixed $value): ?Carbon
    {
        return is_string($value) && $value !== '' ? Carbon::parse($value, config('app.timezone')) : null;
    }
}
