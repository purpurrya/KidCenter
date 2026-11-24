<?php

declare(strict_types=1);

namespace App\Http\Controllers\Account;

use App\Actions\Account\SaveProfile;
use App\Http\Controllers\Controller;
use App\Http\Requests\SaveProfileRequest;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;

class ProfileController extends Controller
{
    public function __invoke(SaveProfileRequest $request, SaveProfile $save): RedirectResponse
    {
        /** @var Customer $customer */
        $customer = $request->user('customer');

        $save->handle($customer, $request->validated());

        return back();
    }
}
