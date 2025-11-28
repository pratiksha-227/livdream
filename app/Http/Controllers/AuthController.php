<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            // Redirect based on usertype
            $user = Auth::user();

            if ($user->usertype == 1) {
                return redirect()->route('admin.dashboard');
            } elseif ($user->usertype == 2) {
                return redirect()->route('employee.dashboard');
            } elseif ($user->usertype == 3) {
                return redirect()->route('customer.dashboard');
            }
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}
