<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            // Only set default layout if not already provided by controller
            if (!$view->offsetExists('layout')) {
                // DEFAULT: Customer navbar for everyone (including guests)
                $layout = 'layouts.customer-nav';
                
                // Determine current route name
                $route = request()->route();
                $routeName = $route ? $route->getName() : null;

                // Check user authentication types
                $webGuardCheck = Auth::guard('web')->check();
                $clientGuardCheck = Auth::guard('client')->check();
                
                $isAdmin = false;
                $isEmployee = false;
                
                if ($webGuardCheck) {
                    $user = Auth::guard('web')->user();
                    if (isset($user->usertype)) {
                        $isAdmin = $user->usertype === 1;
                        $isEmployee = $user->usertype === 2;
                    }
                }
                
                // DEBUG INFO
                $debugInfo = [
                    'web_guard' => $webGuardCheck ? 'logged in' : 'not logged in',
                    'client_guard' => $clientGuardCheck ? 'logged in' : 'not logged in',
                    'is_admin' => $isAdmin ? 'YES' : 'NO',
                    'is_employee' => $isEmployee ? 'YES' : 'NO',
                    'default_layout' => 'layouts.customer-nav',
                ];
                
                // ONLY Admin and Employee get admin navbar
                if ($isAdmin || $isEmployee) {
                    $layout = 'layouts.nav';
                    $debugInfo['final_layout'] = 'layouts.nav (ADMIN/EMPLOYEE)';
                    // Clear customer layout flag for admin/employee
                    if (session('force_customer_layout')) {
                        session()->forget('force_customer_layout');
                    }
                }
                // Everyone else (clients, legacy customers, guests) gets customer navbar
                else {
                    $layout = 'layouts.customer-nav';
                    $debugInfo['final_layout'] = 'layouts.customer-nav (GUEST/CLIENT/CUSTOMER)';
                }

                // Allow manual override with query parameter (?admin=1 to force admin nav)
                if (request()->has('admin') && request()->boolean('admin')) {
                    $layout = 'layouts.nav';
                    $debugInfo['final_layout'] = 'layouts.nav (FORCED BY URL)';
                }

                $view->with('layout', $layout);
                $view->with('layoutDebug', $debugInfo);
            }

            // Always provide debug helpers
            $route = request()->route();
            $routeName = $route ? $route->getName() : null;
            
            // Provide authentication helpers to all views (without using helper functions)
            $isClient = Auth::guard('client')->check();
            $isAdmin = Auth::guard('web')->check() && isset(Auth::guard('web')->user()->usertype) && Auth::guard('web')->user()->usertype === 1;
            $isEmployee = Auth::guard('web')->check() && isset(Auth::guard('web')->user()->usertype) && Auth::guard('web')->user()->usertype === 2;
            $isLegacyCustomer = Auth::guard('web')->check() && isset(Auth::guard('web')->user()->usertype) && Auth::guard('web')->user()->usertype === 3;
            $isCustomer = $isClient || $isLegacyCustomer;
            
            // Determine user type name
            $userTypeName = 'guest';
            if ($isClient) {
                $userTypeName = 'client';
            } elseif ($isAdmin) {
                $userTypeName = 'admin';
            } elseif ($isEmployee) {
                $userTypeName = 'employee';
            } elseif ($isLegacyCustomer) {
                $userTypeName = 'legacy_customer';
            }
            
            $view->with('currentUserType', $userTypeName)
                 ->with('isCustomer', $isCustomer)
                 ->with('isClient', $isClient)
                 ->with('isAdmin', $isAdmin)
                 ->with('isEmployee', $isEmployee)
                 ->with('forceCustomerLayout', session('force_customer_layout') === true)
                 ->with('routeName', $routeName);
        });
    }
}
