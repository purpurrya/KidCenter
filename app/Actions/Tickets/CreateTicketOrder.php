<?php

declare(strict_types=1);

namespace App\Actions\Tickets;

use App\Enums\TicketOrderStatus;
use App\Integrations\Lime\LimeShopClient;
use App\Models\Customer;
use App\Models\Ticket;
use App\Models\TicketOrder;

class CreateTicketOrder
{
    public function __construct(private readonly LimeShopClient $shop) {}

    public function handle(Ticket $ticket, int $quantity, string $email, ?string $phone, ?Customer $customer): TicketOrder
    {
        $order = $this->shop->createOrder($email, null);

        for ($i = 0; $i < $quantity; $i++) {
            $this->shop->addGood($order->publicId, (int) $ticket->lime_good_type_id);
        }

        $processing = $this->shop->processing();
        $payment = $this->shop->confirm(
            $order->publicId,
            $email,
            null,
            $processing['id'],
            route('ticket-orders.show', $order->publicId),
        );

        return TicketOrder::query()->create([
            'ticket_id' => $ticket->id,
            'customer_id' => $customer?->id,
            'public_id' => $order->publicId,
            'lime_order_number' => $order->number ?: null,
            'title' => $ticket->title,
            'quantity' => $quantity,
            'amount' => (int) round($payment['amount'] ?: $ticket->price * $quantity),
            'email' => $email,
            'phone' => $phone,
            'status' => TicketOrderStatus::Pending,
            'payment_url' => $payment['payment_url'],
            'test_payment' => $processing['test'],
        ]);
    }
}
