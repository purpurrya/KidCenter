<?php

declare(strict_types=1);

namespace App\Actions\ContactRequests;

use App\Enums\ContactRequestStatus;
use App\Models\ContactRequest;

class ProcessContactRequest
{
    public function handle(ContactRequest $request, ?string $note = null): void
    {
        $request->update([
            'status' => ContactRequestStatus::Processed,
            'manager_note' => $note,
            'processed_at' => now(),
        ]);
    }
}
