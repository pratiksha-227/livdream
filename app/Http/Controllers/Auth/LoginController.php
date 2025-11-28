<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class LoginController extends Controller
{
    public function login(LoginRequest $request)
    {
        Log::info('Login attempt', ['email' => $request->input('email')]);

        $request->authenticate();
        $user = Auth::user();

        if (!$user) {
            Log::warning('Login failed', ['email' => $request->input('email')]);
            return back()->withErrors(['email' => 'Invalid credentials provided.']);
        }

        Log::info('Login successful', ['email' => $request->input('email')]);

        $usertype = $user->usertype; // 1=admin, 2=employee, 3=customer

        // If a redirect parameter is present, use it for customers
        if ($usertype == 3) {
            $redirectUrl = $request->input('redirect');
            if ($redirectUrl) {
                return redirect($redirectUrl);
            }
            return redirect()->route('quotations.create_quotation');
        }

        // Admin and employee go to dashboard
        return redirect()->route('dashboard');
    }

    protected function authenticated(Request $request, $user)
    {
        if ($request->has('redirect')) {
            return redirect($request->input('redirect'));
        }
        // Default redirect
        return redirect()->intended($this->redirectPath());
    }
}
