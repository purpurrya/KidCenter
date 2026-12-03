<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Site\BuildSeo;
use App\Actions\Tickets\CreateTicketOrder;
use App\Actions\Tickets\SyncTicketOrder;
use App\Enums\TicketOrderStatus;
use App\Http\Requests\StoreTicketOrderRequest;
use App\Integrations\Lime\LimeException;
use App\Integrations\Lime\LimeShopClient;
use App\Models\Customer;
use App\Models\Ticket;
use App\Models\TicketOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class TicketOrderController extends Controller
{
    public function store(StoreTicketOrderRequest $request, CreateTicketOrder $create, LimeShopClient $shop): HttpResponse|RedirectResponse
    {
        $ticket = Ticket::query()->published()->whereNotNull('lime_good_type_id')->find($request->integer('ticket_id'));

        if ($ticket === null || ! $shop->isConfigured()) {
            throw ValidationException::withMessages(['ticket_id' => 'Этот билет сейчас нельзя купить онлайн. Позвоните нам, пожалуйста.']);
        }

        /** @var ?Customer $customer */
        $customer = $request->user('customer');

        try {
            $order = $create->handle(
                $ticket,
                $request->integer('quantity'),
                (string) $request->string('email')->trim(),
                $request->input('phone'),
                $customer,
            );
        } catch (LimeException $e) {
            report($e);

            throw ValidationException::withMessages(['ticket_id' => 'Не получилось оформить заказ. Попробуйте ещё раз через пару минут.']);
        }

        if ($order->test_payment) {
            return redirect()->route('ticket-orders.show', $order->public_id);
        }

        return Inertia::location((string) $order->payment_url);
    }

    public function pay(string $publicId, LimeShopClient $shop, SyncTicketOrder $sync): RedirectResponse
    {
        $order = TicketOrder::query()->where('public_id', $publicId)->firstOrFail();

        if ($order->status === TicketOrderStatus::Pending && $order->test_payment && $order->payment_url !== null) {
            try {
                $shop->payTest($order->payment_url);
            } catch (LimeException $e) {
                report($e);

                return back()->withErrors(['payment' => 'Оплата не прошла. Попробуйте ещё раз через пару минут.']);
            }

            $sync->handle($order);
        }

        return redirect()->route('ticket-orders.show', $order->public_id);
    }

    public function show(string $publicId, SyncTicketOrder $sync, LimeShopClient $shop, BuildSeo $seo): Response
    {
        $order = $sync->handle(TicketOrder::query()->where('public_id', $publicId)->firstOrFail());

        return Inertia::render('TicketOrder', [
            'order' => [
                'number' => $order->lime_order_number ?? $order->id,
                'title' => $order->title,
                'quantity' => $order->quantity,
                'amount' => number_format($order->amount, 0, ',', "\u{00A0}").' ₽',
                'email' => $order->email,
                'status' => $order->status->value,
                'ticketUrl' => $order->status === TicketOrderStatus::Paid ? $shop->ticketUrl($order->public_id) : null,
                'canPay' => $order->status === TicketOrderStatus::Pending && $order->test_payment,
            ],
            'seo' => $seo->handle('Заказ билетов'),
        ]);
    }
}
