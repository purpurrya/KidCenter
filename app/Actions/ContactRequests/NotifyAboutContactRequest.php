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
            'Новая заявка с сайта',
            '',
            $request->name,
            $request->phone,
        ];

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
