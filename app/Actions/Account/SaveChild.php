<?php

declare(strict_types=1);

namespace App\Actions\Account;

use App\Models\Child;
use App\Models\Customer;

class SaveChild
{
    /** @param  array{name: string, birthday: string}  $data */
    public function handle(Customer $customer, array $data, ?Child $child = null): Child
    {
        $child ??= new Child(['customer_id' => $customer->id]);

        $child->fill(['name' => trim($data['name']), 'birthday' => $data['birthday']])->save();

        return $child;
    }
}
