<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Carbon;

/**
 * @property int $id
 * @property string $phone
 * @property ?string $name
 * @property ?string $email
 * @property ?int $privacy_version
 * @property ?Carbon $privacy_accepted_at
 * @property ?Carbon $last_login_at
 */
#[Guarded(['id'])]
class Customer extends Authenticatable
{
    protected $hidden = ['remember_token'];

    public function getAuthPassword(): ?string
    {
        // Customers authenticate with one-time SMS codes, not passwords.
        return null;
    }

    protected function casts(): array
    {
        return [
            'privacy_accepted_at' => 'datetime',
            'last_login_at' => 'datetime',
        ];
    }

    /** @return HasMany<Child, $this> */
    public function children(): HasMany
    {
        return $this->hasMany(Child::class)->orderBy('birthday')->orderBy('id');
    }
}
