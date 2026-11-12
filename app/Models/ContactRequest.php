<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\ContactRequestStatus;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property string $name
 * @property string $phone
 * @property ?string $comment
 * @property ?string $source
 * @property ContactRequestStatus $status
 * @property ?string $manager_note
 * @property ?int $privacy_version
 * @property ?string $ip
 * @property ?Carbon $processed_at
 * @property Carbon $created_at
 */
#[Guarded(['id'])]
class ContactRequest extends Model
{
    protected $attributes = [
        'status' => 'new',
    ];

    protected function casts(): array
    {
        return [
            'status' => ContactRequestStatus::class,
            'privacy_version' => 'integer',
            'processed_at' => 'datetime',
        ];
    }
}
