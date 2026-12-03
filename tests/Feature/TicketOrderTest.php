<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\TicketOrderStatus;
use App\Models\Customer;
use App\Models\Ticket;
use App\Models\TicketOrder;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class TicketOrderTest extends TestCase
{
    use RefreshDatabase;

    private const string ORDER_ID = '181891df-e5f1-41c2-8cdb-c9684d0bb687';

    private Ticket $ticket;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.lime.shop_url' => 'https://lime.test',
            'services.lime.integration_id' => 4415,
        ]);

        $this->seed(DemoSeeder::class);
        $this->ticket = Ticket::query()->orderBy('id')->firstOrFail();
        $this->ticket->update(['lime_good_type_id' => 699829, 'booking_url' => null]);
    }

    private function fakeShop(int $status = 3, string $acquirer = 'YooKassa'): void
    {
        $order = ['order' => ['id' => 14333, 'publicId' => self::ORDER_ID, 'status' => $status]];

        Http::fake([
            'lime.test/api/Shop/Order/4415?*' => Http::response($order),
            'lime.test/api/Shop/Order/4415' => Http::response(['order' => ['id' => 14333, 'publicId' => self::ORDER_ID, 'status' => 0]]),
            'lime.test/api/Shop/AddToOrder/4415' => Http::response($order),
            'lime.test/api/Shop/Processings/4415' => Http::response(['processings' => [['id' => 180409, 'acquirerCode' => $acquirer]]]),
            'lime.test/VirtualProcessing*' => Http::response('<h1>Your payment succeeded</h1>'),
            'lime.test/api/Shop/ConfirmOrder/4415' => Http::response([
                'paymentUrl' => $acquirer === 'Virtual' ? 'https://lime.test/VirtualProcessing?returnUrl=x' : 'https://pay.test/'.self::ORDER_ID,
                'processingOrder' => ['amount' => 1800],
                'order' => ['publicId' => self::ORDER_ID, 'status' => 1],
            ]),
            'lime.test/api/Shop/GoodTypes/4415' => Http::response([
                ['goodType' => ['id' => 699829, 'name' => 'Будний день', 'basePrice' => 900, 'hidden' => false], 'price' => ['amount' => 900]],
                ['goodType' => ['id' => 699413, 'name' => 'QR код', 'hidden' => true], 'price' => ['amount' => 0]],
            ]),
        ]);
    }

    #[Test]
    public function ticket_with_lime_good_is_sold_on_site(): void
    {
        $this->get('/tickets-and-services')->assertInertia(fn (Assert $page) => $page
            ->where('tickets.0.id', $this->ticket->id)
            ->where('tickets.0.onlinePurchase', true)
            ->where('tickets.0.amount', $this->ticket->price));
    }

    #[Test]
    public function ticket_without_lime_setup_is_not_sold_on_site(): void
    {
        config(['services.lime.integration_id' => 0]);

        $this->get('/tickets-and-services')->assertInertia(fn (Assert $page) => $page
            ->where('tickets.0.onlinePurchase', false));
    }

    #[Test]
    public function guest_buys_tickets_and_goes_to_payment(): void
    {
        $this->fakeShop();

        $this->post('/ticket-orders', [
            'ticket_id' => $this->ticket->id,
            'quantity' => 2,
            'email' => ' anna@example.ru ',
            'phone' => '8 900 123-45-67',
            'consent' => true,
        ], ['X-Inertia' => 'true'])
            ->assertStatus(409)
            ->assertHeader('X-Inertia-Location', 'https://pay.test/'.self::ORDER_ID);

        $order = TicketOrder::query()->sole();
        $this->assertSame(self::ORDER_ID, $order->public_id);
        $this->assertSame(14333, $order->lime_order_number);
        $this->assertSame(2, $order->quantity);
        $this->assertSame(1800, $order->amount);
        $this->assertSame('anna@example.ru', $order->email);
        $this->assertSame('+79001234567', $order->phone);
        $this->assertSame(TicketOrderStatus::Pending, $order->status);
        $this->assertNull($order->customer_id);
        $this->assertFalse($order->test_payment);

        $this->assertCount(5, Http::recorded(fn (Request $request) => str_contains($request->url(), 'lime.test')));
        Http::assertSent(fn (Request $request) => str_ends_with($request->url(), '/AddToOrder/4415')
            && $request['rightTypeId'] === 699829
            && $request['publicOrderId'] === self::ORDER_ID);
        Http::assertSent(fn (Request $request) => str_ends_with($request->url(), '/ConfirmOrder/4415')
            && $request['processingId'] === 180409
            && $request['returnUrl'] === route('ticket-orders.show', self::ORDER_ID));
    }

    #[Test]
    public function logged_in_customer_order_is_linked(): void
    {
        $this->fakeShop();
        $customer = Customer::query()->create(['phone' => '+79001112233']);

        $this->actingAs($customer, 'customer')->post('/ticket-orders', [
            'ticket_id' => $this->ticket->id,
            'quantity' => 1,
            'email' => 'anna@example.ru',
            'consent' => true,
        ])->assertRedirect('https://pay.test/'.self::ORDER_ID);

        $this->assertSame($customer->id, TicketOrder::query()->sole()->customer_id);
    }

    #[Test]
    public function order_is_validated(): void
    {
        $this->fakeShop();

        $this->post('/ticket-orders', ['ticket_id' => $this->ticket->id, 'quantity' => 11, 'email' => 'nope'])
            ->assertSessionHasErrors(['quantity', 'email', 'consent']);

        $this->assertDatabaseCount('ticket_orders', 0);
        Http::assertNotSent(fn (Request $request) => str_contains($request->url(), 'lime.test'));
    }

    #[Test]
    public function ticket_without_lime_good_cannot_be_bought(): void
    {
        $this->fakeShop();
        $this->ticket->update(['lime_good_type_id' => null]);

        $this->post('/ticket-orders', [
            'ticket_id' => $this->ticket->id,
            'quantity' => 1,
            'email' => 'anna@example.ru',
            'consent' => true,
        ])->assertSessionHasErrors('ticket_id');

        Http::assertNotSent(fn (Request $request) => str_contains($request->url(), 'lime.test'));
    }

    #[Test]
    public function lime_failure_shows_a_form_error(): void
    {
        Http::fake(['lime.test/*' => Http::response('boom', 500)]);

        $this->post('/ticket-orders', [
            'ticket_id' => $this->ticket->id,
            'quantity' => 1,
            'email' => 'anna@example.ru',
            'consent' => true,
        ])->assertSessionHasErrors(['ticket_id' => 'Не получилось оформить заказ. Попробуйте ещё раз через пару минут.']);

        $this->assertDatabaseCount('ticket_orders', 0);
    }

    #[Test]
    public function return_page_shows_paid_order_with_ticket_link(): void
    {
        $this->fakeShop(status: 3);
        $order = $this->makeOrder();

        $this->get('/ticket-orders/'.self::ORDER_ID)->assertOk()->assertInertia(fn (Assert $page) => $page
            ->component('TicketOrder')
            ->where('order.number', 14333)
            ->where('order.status', 'paid')
            ->where('order.ticketUrl', 'https://lime.test/api/Shop/Ticket/'.self::ORDER_ID));

        $order->refresh();
        $this->assertSame(TicketOrderStatus::Paid, $order->status);
        $this->assertNotNull($order->paid_at);
    }

    #[Test]
    public function return_page_keeps_waiting_while_payment_is_processed(): void
    {
        $this->fakeShop(status: 1);
        $this->makeOrder();

        $this->get('/ticket-orders/'.self::ORDER_ID)->assertInertia(fn (Assert $page) => $page
            ->where('order.status', 'pending')
            ->where('order.ticketUrl', null));
    }

    #[Test]
    public function return_page_survives_lime_outage(): void
    {
        Http::fake(['lime.test/*' => Http::response('boom', 502)]);
        $this->makeOrder();

        $this->get('/ticket-orders/'.self::ORDER_ID)->assertOk()->assertInertia(fn (Assert $page) => $page
            ->where('order.status', 'pending'));
    }

    #[Test]
    public function paid_order_is_not_requested_again(): void
    {
        Http::fake();
        $this->makeOrder(TicketOrderStatus::Paid);

        $this->get('/ticket-orders/'.self::ORDER_ID)->assertInertia(fn (Assert $page) => $page->where('order.status', 'paid'));

        Http::assertNotSent(fn (Request $request) => str_contains($request->url(), 'lime.test'));
    }

    #[Test]
    public function unknown_order_is_404(): void
    {
        $this->get('/ticket-orders/00000000-0000-0000-0000-000000000000')->assertNotFound();
    }

    private function makeOrder(TicketOrderStatus $status = TicketOrderStatus::Pending): TicketOrder
    {
        return TicketOrder::query()->create([
            'ticket_id' => $this->ticket->id,
            'public_id' => self::ORDER_ID,
            'lime_order_number' => 14333,
            'title' => $this->ticket->title,
            'quantity' => 2,
            'amount' => 1800,
            'email' => 'anna@example.ru',
            'status' => $status,
        ]);
    }

    #[Test]
    public function test_processing_pays_on_site_without_lime_page(): void
    {
        $this->fakeShop(status: 0, acquirer: 'Virtual');

        $this->post('/ticket-orders', [
            'ticket_id' => $this->ticket->id,
            'quantity' => 1,
            'email' => 'anna@example.ru',
            'consent' => true,
        ], ['X-Inertia' => 'true'])->assertRedirect(route('ticket-orders.show', self::ORDER_ID));

        $order = TicketOrder::query()->sole();
        $this->assertTrue($order->test_payment);

        $this->get('/ticket-orders/'.self::ORDER_ID)->assertInertia(fn (Assert $page) => $page
            ->where('order.status', 'pending')
            ->where('order.canPay', true));

        Http::assertNotSent(fn (Request $request) => str_contains($request->url(), 'VirtualProcessing'));
    }

    #[Test]
    public function test_payment_marks_order_paid(): void
    {
        $this->fakeShop(status: 3, acquirer: 'Virtual');
        $order = $this->makeOrder();
        $order->update(['test_payment' => true, 'payment_url' => 'https://lime.test/VirtualProcessing?returnUrl=x']);

        $this->post('/ticket-orders/'.self::ORDER_ID.'/pay')->assertRedirect(route('ticket-orders.show', self::ORDER_ID));

        Http::assertSent(fn (Request $request) => $request->url() === 'https://lime.test/VirtualProcessing?returnUrl=x');
        $this->assertSame(TicketOrderStatus::Paid, $order->refresh()->status);

        $this->get('/ticket-orders/'.self::ORDER_ID)->assertInertia(fn (Assert $page) => $page
            ->where('order.status', 'paid')
            ->where('order.canPay', false));
    }

    #[Test]
    public function real_payment_cannot_be_paid_from_site(): void
    {
        $this->fakeShop(status: 1);
        $order = $this->makeOrder();
        $order->update(['payment_url' => 'https://lime.test/VirtualProcessing?returnUrl=x']);

        $this->post('/ticket-orders/'.self::ORDER_ID.'/pay')->assertRedirect();

        Http::assertNotSent(fn (Request $request) => str_contains($request->url(), 'VirtualProcessing'));
        $this->assertSame(TicketOrderStatus::Pending, $order->refresh()->status);
    }

    #[Test]
    public function foreign_payment_host_is_refused(): void
    {
        $this->fakeShop(status: 0, acquirer: 'Virtual');
        $order = $this->makeOrder();
        $order->update(['test_payment' => true, 'payment_url' => 'https://evil.test/pay']);

        $this->from('/ticket-orders/'.self::ORDER_ID)
            ->post('/ticket-orders/'.self::ORDER_ID.'/pay')
            ->assertSessionHasErrors('payment');

        Http::assertNotSent(fn (Request $request) => str_contains($request->url(), 'evil.test'));
    }
}
