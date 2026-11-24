<?php

declare(strict_types=1);

namespace App\Actions\ContactRequests;

use App\Actions\Notifications\NotifyStaff;
use App\Filament\Resources\ContactRequests\ContactRequestResource;
use App\Models\ContactRequest;

class NotifyAboutContactRequest
{
    public function __construct(private readonly NotifyStaff $notifyStaff) {}

    public function handle(ContactRequest $request): bool
    {
        $lines = [
            $request->booking_title ? 'Новая заявка на бронирование' : 'Новая заявка с сайта',
            '',
            $request->name,
            $request->phone,
        ];

        if ($request->booking_title) {
            $lines[] = '';
            $lines[] = $request->booking_title;
            $lines[] = implode(', ', array_filter([
                $request->visit_date?->format('d.m.Y'),
                $request->visit_time,
                $request->children_count ? 'детей: '.$request->children_count : null,
            ]));
        }

        if (filled($request->comment)) {
            $lines[] = '';
            $lines[] = $request->comment;
        }

        if (filled($request->source)) {
            $lines[] = '';
            $lines[] = 'Страница: '.$request->source;
        }

        $lines[] = ContactRequestResource::getUrl();

        return $this->notifyStaff->handle(implode("\n", $lines));
    }
}
