<?php

declare(strict_types=1);

namespace App\Actions\ContactRequests;

use App\Enums\LegalDocumentKind;
use App\Models\ContactRequest;
use App\Models\LegalDocument;

class SubmitContactRequest
{
    public function __construct(private readonly NotifyAboutContactRequest $notify) {}

    /** @param  array{name: string, phone: string, comment?: ?string, source?: ?string}  $data */
    public function handle(array $data, ?string $ip = null): ContactRequest
    {
        $request = ContactRequest::query()->create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'comment' => $data['comment'] ?? null,
            'source' => $data['source'] ?? null,
            'privacy_version' => LegalDocument::query()->published()
                ->where('kind', LegalDocumentKind::Privacy)
                ->value('version'),
            'ip' => $ip,
        ]);

        dispatch(fn () => $this->notify->handle($request))->afterResponse();

        return $request;
    }
}
