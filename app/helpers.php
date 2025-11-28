<?php

use Illuminate\Support\Facades\Auth;

if (!function_exists('is_client_authenticated')) {
    /**
     * Check if user is authenticated as a client (using client guard)
     * 
     * @return bool
     */
    function is_client_authenticated()
    {
        return Auth::guard('client')->check();
    }
}

if (!function_exists('is_admin')) {
    /**
     * Check if user is authenticated as admin (usertype 1)
     * 
     * @return bool
     */
    function is_admin()
    {
        return Auth::guard('web')->check() && 
               isset(Auth::guard('web')->user()->usertype) && 
               Auth::guard('web')->user()->usertype === 1;
    }
}

if (!function_exists('is_employee')) {
    /**
     * Check if user is authenticated as employee (usertype 2)
     * 
     * @return bool
     */
    function is_employee()
    {
        return Auth::guard('web')->check() && 
               isset(Auth::guard('web')->user()->usertype) && 
               Auth::guard('web')->user()->usertype === 2;
    }
}

if (!function_exists('is_legacy_customer')) {
    /**
     * Check if user is authenticated as legacy customer (usertype 3)
     * 
     * @return bool
     */
    function is_legacy_customer()
    {
        return Auth::guard('web')->check() && 
               isset(Auth::guard('web')->user()->usertype) && 
               Auth::guard('web')->user()->usertype === 3;
    }
}

if (!function_exists('is_customer')) {
    /**
     * Check if user is authenticated as customer (client guard OR usertype 3)
     * 
     * @return bool
     */
    function is_customer()
    {
        return is_client_authenticated() || is_legacy_customer();
    }
}

if (!function_exists('should_show_customer_nav')) {
    /**
     * Determine if customer navigation should be shown
     * 
     * @return bool
     */
    function should_show_customer_nav()
    {
        return is_customer() || session('force_customer_layout') === true;
    }
}

if (!function_exists('should_show_admin_nav')) {
    /**
     * Determine if admin/employee navigation should be shown
     * 
     * @return bool
     */
    function should_show_admin_nav()
    {
        return (is_admin() || is_employee()) && !should_show_customer_nav();
    }
}

if (!function_exists('get_authenticated_user')) {
    /**
     * Get the currently authenticated user from any guard
     * 
     * @return \Illuminate\Contracts\Auth\Authenticatable|null
     */
    function get_authenticated_user()
    {
        if (Auth::guard('client')->check()) {
            return Auth::guard('client')->user();
        }
        
        if (Auth::guard('web')->check()) {
            return Auth::guard('web')->user();
        }
        
        return null;
    }
}

if (!function_exists('get_user_type_name')) {
    /**
     * Get the user type name as a string
     * 
     * @return string
     */
    function get_user_type_name()
    {
        if (is_client_authenticated()) {
            return 'client';
        }
        
        if (is_admin()) {
            return 'admin';
        }
        
        if (is_employee()) {
            return 'employee';
        }
        
        if (is_legacy_customer()) {
            return 'legacy_customer';
        }
        
        return 'guest';
    }
}

