<?php

declare(strict_types=1);

namespace App\Http\Controllers\Account;

use App\Actions\Account\SaveChild;
use App\Http\Controllers\Controller;
use App\Http\Requests\SaveChildRequest;
use App\Models\Child;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ChildController extends Controller
{
    public function store(SaveChildRequest $request, SaveChild $save): RedirectResponse
    {
        $save->handle($this->customer($request), $request->validated());

        return back();
    }

    public function update(SaveChildRequest $request, int $child, SaveChild $save): RedirectResponse
    {
        $customer = $this->customer($request);

        $save->handle($customer, $request->validated(), $this->find($customer, $child));

        return back();
    }

    public function destroy(Request $request, int $child): RedirectResponse
    {
        $this->find($this->customer($request), $child)->delete();

        return back();
    }

    private function customer(Request $request): Customer
    {
        /** @var Customer */
        return $request->user('customer');
    }

    private function find(Customer $customer, int $id): Child
    {
        return $customer->children()->findOrFail($id);
    }
}
