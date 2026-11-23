<?php

declare(strict_types=1);

namespace App\Http\Controllers\Account;

use App\Actions\Account\SendLoginCode;
use App\Actions\Account\SignInWithCode;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginCodeRequest;
use App\Http\Requests\SignInRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function code(LoginCodeRequest $request, SendLoginCode $send): RedirectResponse
    {
        $send->handle($request->validated('phone'));

        return back()->with('loginCodeSent', $request->validated('phone'));
    }

    public function login(SignInRequest $request, SignInWithCode $signIn): RedirectResponse
    {
        $customer = $signIn->handle($request->validated('phone'), $request->validated('code'));

        Auth::guard('customer')->login($customer, remember: true);
        $request->session()->regenerate();

        return redirect()->route('account');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('customer')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
