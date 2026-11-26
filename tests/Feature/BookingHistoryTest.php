<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\ContactRequest;
use App\Models\Customer;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class BookingHistoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DemoSeeder::class);
        config([
            'services.lime.url' => 'https://lime.test',
            'services.lime.token' => 'token',
            'services.lime.installation_id' => 42,
        ]);
        $this->travelTo('2026-11-24 12:00:00');
        $this->actingAs(Customer::query()->create(['phone' => '+79001234567'])->refresh(), 'customer');
    }

    #[Test]
    public function visits_show_bookings_with_children(): void
    {
        Http::fake([
            'lime.test/api/Customers/SelectByPhone' => Http::response([['customer' => ['customerId' => 10]]]),
            'lime.test/api/Customers/SelectChilds' => Http::response([[
                'relationtypeId' => 1,
                'customers' => [
                    ['customer' => ['customerId' => 11, 'name' => 'Анна']],
                    ['customer' => ['customerId' => 12, 'name' => '', 'displayName' => 'Михаил']],
                ],
            ]]),
            'lime.test/api/Customers/GetServiceBookings' => function (Request $request) {
                return Http::response(match ($request['customerId']) {
                    10 => [$this->booking(1, 500, 10, 'Комната «Шатёр»', '2026-11-28T15:00:00', price: 8000, kind: 0)],
                    11 => [
                        $this->booking(2, 500, 11, 'Комната «Шатёр»', '2026-11-28T15:00:00', price: 0, kind: 0),
                        $this->booking(3, 400, 11, 'Посещение центра', '2026-10-24T10:00:00', price: 700),
                    ],
                    12 => [
                        $this->booking(4, 400, 12, 'Посещение центра', '2026-10-24T10:00:00', price: 700),
                        $this->booking(5, 300, 12, 'Квест', '2026-12-05T17:00:00', price: 1500, returned: true),
                        $this->booking(6, 600, 12, 'Квест', '2026-12-10T17:00:00', price: 1500),
                    ],
                    default => [],
                });
            },
        ]);

        $this->get('/account')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->where('bookingsFailed', false)
                ->has('bookings', 4)
                ->where('bookings.0.title', 'Квест')
                ->where('bookings.0.status', 'confirmed')
                ->where('bookings.0.children', ['Михаил'])
                ->where('bookings.1.status', 'cancelled')
                ->where('bookings.1.total', 1500)
                ->where('bookings.1.children', ['Михаил'])
                ->where('bookings.2.id', '1')
                ->where('bookings.2.status', 'pending')
                ->where('bookings.2.seats', 2)
                ->where('bookings.2.total', 8000)
                ->where('bookings.2.children', ['Анна'])
                ->where('bookings.3.status', 'completed')
                ->where('bookings.3.total', 1400)
                ->where('bookings.3.children', ['Анна', 'Михаил']));

        Http::assertSent(fn (Request $request) => $request->hasHeader('Authorization', 'LimeToken token')
            && $request['installationId'] === 42);
    }

    #[Test]
    public function unknown_phone_has_no_bookings(): void
    {
        Http::fake(['lime.test/api/Customers/SelectByPhone' => Http::response([])]);

        $this->get('/account')->assertInertia(fn (Assert $page) => $page->where('bookings', [])->where('bookingsFailed', false));

        Http::assertSent(fn (Request $request) => ($request->data()['phone'] ?? null) === '+79001234567');
        Http::assertNotSent(fn (Request $request) => str_contains($request->url(), 'GetServiceBookings'));
    }

    #[Test]
    public function lime_failure_is_shown_as_error(): void
    {
        Http::fake(['lime.test/*' => Http::response('Unauthorized', 401)]);

        ContactRequest::query()->create([
            'customer_id' => Customer::query()->value('id'),
            'name' => 'Ольга',
            'phone' => '+79001234567',
            'booking_title' => 'Квест «Тест»',
            'visit_date' => '2026-11-30',
            'children_count' => 2,
        ]);

        $this->get('/account')->assertOk()->assertInertia(fn (Assert $page) => $page
            ->has('bookings', 1)
            ->where('bookings.0.title', 'Квест «Тест»')
            ->where('bookingsFailed', true));
    }

    #[Test]
    public function without_lime_settings_nothing_is_requested(): void
    {
        config(['services.lime.token' => '']);
        Http::fake();

        $this->get('/account')->assertInertia(fn (Assert $page) => $page->where('bookings', [])->where('bookingsFailed', false));

        Http::assertNotSent(fn (Request $request) => str_contains($request->url(), 'lime'));
    }

    /** @return array<string, mixed> */
    private function booking(int $id, int $schedule, int $customer, string $title, string $from, float $price, int $kind = 1, bool $returned = false): array
    {
        return [
            'id' => $id,
            'kind' => $kind,
            'serviceScheduleId' => $schedule,
            'customerId' => $customer,
            'serviceName' => $title,
            'venueName' => 'Зал',
            'from' => $from,
            'to' => $from,
            'price' => $price,
            'amount' => 1,
            'returned' => $returned,
        ];
    }
}
