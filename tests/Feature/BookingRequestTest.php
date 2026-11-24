<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\ServiceType;
use App\Models\ContactRequest;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class BookingRequestTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DemoSeeder::class);
        $this->travelTo('2026-11-24 12:00:00');
    }

    #[Test]
    public function guest_books_a_room(): void
    {
        $room = Service::query()->ofType(ServiceType::Room)->firstOrFail();

        $this->post('/booking-requests', [
            'offer_type' => 'service',
            'offer_id' => $room->id,
            'date' => '2026-11-28',
            'time' => '15:00',
            'children' => 8,
            'name' => 'Ольга',
            'phone' => '8 900 123-45-67',
            'comment' => 'День рождения Анны',
            'consent' => true,
        ])->assertSessionHasNoErrors()->assertSessionHas('bookingRequestSent', true);

        $request = ContactRequest::query()->sole();
        $this->assertNull($request->customer_id);
        $this->assertSame("Комната «{$room->title}»", $request->booking_title);
        $this->assertSame('2026-11-28', $request->visit_date?->toDateString());
        $this->assertSame('15:00', $request->visit_time);
        $this->assertSame(8, $request->children_count);
        $this->assertSame($room->price, $request->price);
        $this->assertSame('+79001234567', $request->phone);
    }

    #[Test]
    public function booking_is_validated(): void
    {
        $room = Service::query()->ofType(ServiceType::Room)->firstOrFail();

        $this->post('/booking-requests', [
            'offer_type' => 'service',
            'offer_id' => $room->id,
            'date' => '2026-11-20',
            'children' => 0,
            'name' => '',
            'phone' => '123',
        ])->assertSessionHasErrors([
            'date' => 'Выберите дату не раньше сегодняшней.',
            'time' => 'Выберите время начала.',
            'children' => 'Укажите, сколько детей придёт.',
            'name', 'phone', 'consent',
        ]);

        $this->assertSame(0, ContactRequest::query()->count());
    }

    #[Test]
    public function signed_in_parent_sees_request_in_account(): void
    {
        $customer = Customer::query()->create(['phone' => '+79001234567'])->refresh();
        $ticket = Ticket::query()->firstOrFail();
        $this->actingAs($customer, 'customer');

        $this->post('/booking-requests', [
            'offer_type' => 'ticket',
            'offer_id' => $ticket->id,
            'date' => '2026-11-30',
            'time' => '12:00',
            'children' => 2,
            'name' => 'Ольга',
            'phone' => '+79001234567',
        ])->assertSessionHasNoErrors();

        $request = ContactRequest::query()->sole();
        $this->assertSame($customer->id, $request->customer_id);
        $this->assertNull($request->visit_time);

        $this->get('/account')->assertInertia(fn (Assert $page) => $page
            ->has('bookings', 1)
            ->where('bookings.0.id', 'З-'.$request->id)
            ->where('bookings.0.title', $ticket->title)
            ->where('bookings.0.from', '2026-11-30')
            ->where('bookings.0.seats', 2)
            ->where('bookings.0.status', 'requested'));
    }

    #[Test]
    public function unpublished_offer_cannot_be_booked(): void
    {
        $room = Service::query()->ofType(ServiceType::Room)->firstOrFail();
        $room->update(['is_published' => false]);

        $this->post('/booking-requests', [
            'offer_type' => 'service',
            'offer_id' => $room->id,
            'date' => '2026-11-28',
            'time' => '15:00',
            'children' => 3,
            'name' => 'Ольга',
            'phone' => '+79001234567',
            'consent' => true,
        ])->assertNotFound();
    }

    #[Test]
    public function admin_sees_booking_details(): void
    {
        ContactRequest::query()->create([
            'name' => 'Ольга',
            'phone' => '+79001234567',
            'booking_title' => 'Комната «Шатёр»',
            'visit_date' => '2026-11-28',
            'visit_time' => '15:00',
            'children_count' => 8,
        ]);

        $this->actingAs(User::factory()->create())
            ->get('/admin/contact-requests')
            ->assertOk()
            ->assertSee('Комната «Шатёр»')
            ->assertSee('28.11.2026 15:00');
    }
}
