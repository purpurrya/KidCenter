<?php

declare(strict_types=1);

namespace App\Actions\ContactRequests;

use App\Enums\LegalDocumentKind;
use App\Enums\ServiceType;
use App\Models\Child;
use App\Models\ContactRequest;
use App\Models\Customer;
use App\Models\LegalDocument;
use App\Models\Service;
use App\Models\Ticket;

class SubmitBookingRequest
{
    public function __construct(private readonly NotifyAboutContactRequest $notify) {}

    /**
     * @param  array{offer_type: string, offer_id: int, date: string, time?: ?string, children: int, child_ids?: ?list<int>, name: string, phone: string, comment?: ?string}  $data
     */
    public function handle(array $data, ?Customer $customer = null, ?string $ip = null): ContactRequest
    {
        $offer = $data['offer_type'] === 'ticket'
            ? Ticket::query()->published()->findOrFail($data['offer_id'])
            : Service::query()->published()->findOrFail($data['offer_id']);

        $children = $customer && ($data['child_ids'] ?? []) !== []
            ? $customer->children()->whereIn('id', $data['child_ids'])->get(['id', 'name'])
                ->map(fn (Child $child) => ['id' => $child->id, 'name' => $child->name])->values()->all()
            : [];

        $request = ContactRequest::query()->create([
            'customer_id' => $customer?->id,
            'name' => trim($data['name']),
            'phone' => $data['phone'],
            'comment' => $data['comment'] ?? null,
            'source' => 'Бронирование',
            'booking_title' => $offer instanceof Service ? self::title($offer) : $offer->title,
            'booking_included' => $offer instanceof Service && $offer->type === ServiceType::Package ? ($offer->included ?? []) : [],
            'visit_date' => $data['date'],
            'visit_time' => $offer instanceof Ticket ? null : ($data['time'] ?? null),
            'children_count' => max($data['children'], count($children)),
            'booking_children' => $children,
            'offer_type' => $data['offer_type'],
            'offer_id' => $offer->id,
            'price' => $offer->price,
            'privacy_version' => LegalDocument::query()->published()
                ->where('kind', LegalDocumentKind::Privacy)
                ->value('version'),
            'ip' => $ip,
        ]);

        dispatch(fn () => $this->notify->handle($request))->afterResponse();

        return $request;
    }

    private static function title(Service $service): string
    {
        $kind = match ($service->type) {
            ServiceType::Room => 'Комната',
            ServiceType::Quest => 'Квест',
            ServiceType::Package => 'Пакет',
            ServiceType::Animator => 'Программа',
        };

        return "{$kind} «{$service->title}»";
    }
}
