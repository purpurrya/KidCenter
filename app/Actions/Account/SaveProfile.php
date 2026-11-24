<?php

declare(strict_types=1);

namespace App\Actions\Account;

use App\Models\Customer;

class SaveProfile
{
    /** @param  array{name: string, email?: ?string}  $data */
    public function handle(Customer $customer, array $data): Customer
    {
        $email = trim($data['email'] ?? '');

        $customer->fill([
            'name' => trim($data['name']),
            'email' => $email === '' ? null : mb_strtolower($email),
        ])->save();

        return $customer;
    }
}
