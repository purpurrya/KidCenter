<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TicketOrderStatus;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property ?int $ticket_id
 * @property ?int $customer_id
 * @property string $public_id
 * @property ?int $lime_order_number
 * @property string $title
 * @property int $quantity
 * @property int $amount
 * @property string $email
 * @property ?string $phone
 * @property TicketOrderStatus $status
 * @property ?Carbon $paid_at
 * @property ?string $payment_url
 * @property bool $test_payment
 * @property Carbon $created_at
 */
#[Guarded(['id'])]
class TicketOrder extends Model
{
    /** @return BelongsTo<Ticket, $this> */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    /** @return BelongsTo<Customer, $this> */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    protected function casts(): array
    {
        return [
            'status' => TicketOrderStatus::class,
            'quantity' => 'integer',
            'amount' => 'integer',
            'lime_order_number' => 'integer',
            'paid_at' => 'datetime',
            'test_payment' => 'boolean',
        ];
    }
}
