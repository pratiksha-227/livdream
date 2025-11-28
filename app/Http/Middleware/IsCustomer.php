<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfNotCustomer
{
    public function handle($request, Closure $next)
    {
        // If not logged in or not a customer, redirect to customer login
        if (!Auth::check() || (int)Auth::user()->usertype !== 3) {
            return redirect()->route('login.customer');
        }
        return $next($request);
    }
}
