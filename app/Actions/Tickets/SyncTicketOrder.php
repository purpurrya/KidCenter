<?php

declare(strict_types=1);

namespace App\Actions\Tickets;

use App\Enums\TicketOrderStatus;
use App\Integrations\Lime\LimeException;
use App\Integrations\Lime\LimeShopClient;
use App\Models\TicketOrder;

class SyncTicketOrder
{
    public function __construct(private readonly LimeShopClient $shop) {}

    public function handle(TicketOrder $order): TicketOrder
    {
        if ($order->status !== TicketOrderStatus::Pending) {
            return $order;
        }

        try {
            $status = $this->shop->order($order->public_id)->status;
        } catch (LimeException $e) {
            report($e);

            return $order;
        }

        if ($status !== $order->status) {
            $order->update([
                'status' => $status,
                'paid_at' => $status === TicketOrderStatus::Paid ? now() : null,
            ]);
        }

        return $order;
    }
}
