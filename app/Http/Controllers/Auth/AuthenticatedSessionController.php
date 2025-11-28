<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;


class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Display the customer login view.
     */
    public function createCustomer(): View
    {
        return view('auth.customer-login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request)
    {
        $request->authenticate();
        $request->session()->regenerate();

        $user = Auth::user();
        $type = (int) ($user->usertype ?? 0);

        \Log::info('AuthenticatedSessionController@store: detected usertype', ['usertype' => $type]);

        // Check for redirect parameter first
        $redirectUrl = $request->input('redirect');
        if ($redirectUrl && $type === 3) {
            \Log::info('AuthenticatedSessionController@store: redirecting customer to specified URL', ['url' => $redirectUrl]);
            return redirect($redirectUrl);
        }

        // Redirect based on usertype
        if ($type === 1) {
            \Log::info('AuthenticatedSessionController@store: redirecting to dashboard');
            return redirect()->route('dashboard');
        }
        if ($type === 2) {
            \Log::info('AuthenticatedSessionController@store: redirecting to quotations.create_quotation');
            return redirect()->route('quotations.create_quotation');
        }
        if ($type === 3) {
            \Log::info('AuthenticatedSessionController@store: redirecting to quotations.new_quotation');
            return redirect()->route('quotations.new_quotation');
        }
        \Log::info('AuthenticatedSessionController@store: redirecting to quotations.new_quotation (default)');
        return redirect()->route('quotations.new_quotation');
    }

    /**
     * Handle phone-based login for clients.
     * Simple approach: only phone and name required.
     * New phone = new client registration, existing phone = client login.
     */
    public function phoneLogin(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|min:10',
            'name' => 'nullable|string|max:255',
            'redirect_to' => 'nullable|string',
            'product_id' => 'nullable|exists:productdetails,id',
            'product_quantity' => 'nullable|integer|min:1',
            'adhesives' => 'nullable|string'
        ]);

        try {
            $phone = $request->phone;
            $name = $request->name ?: 'walkin';

            // Check if a client with this phone number exists
            $client = \App\Models\Client::where('phone', $phone)->first();

            if (!$client) {
                // NEW CLIENT REGISTRATION - Create a new client with only phone and name
                $client = \App\Models\Client::create([
                    'name' => $name,
                    'phone' => $phone,
                    // All other fields remain null as requested
                ]);

                \Log::info('New client registered', [
                    'client_id' => $client->id,
                    'phone' => $phone,
                    'name' => $name,
                    'action' => 'registration'
                ]);
            } else {
                // EXISTING CLIENT LOGIN - Update name if provided and different
                if ($name !== 'walkin' && $client->name !== $name) {
                    $client->update(['name' => $name]);
                }

                \Log::info('Existing client login', [
                    'client_id' => $client->id,
                    'phone' => $phone,
                    'name' => $name,
                    'action' => 'login'
                ]);
            }

            // Log the client in using the client guard
            Auth::guard('client')->login($client);

            // Handle cart addition if redirect_to is 'cart'
            if ($request->redirect_to === 'cart' && $request->product_id) {
                try {
                    // Add product to cart using the same logic as QuotationController
                    $product = \App\Models\ProductDetail::findOrFail($request->product_id);
                    
                    // Find or create a draft quotation for the client
                    $quotation = \App\Models\Quotation::where('client_id', $client->id)
                        ->where('status', 'draft')
                        ->latest()
                        ->first();

                    if (!$quotation) {
                        $quotation = \App\Models\Quotation::create([
                            'client_id' => $client->id,  // Use client_id for client users
                            'created_by' => null,  // created_by should be null for client quotations
                            'status' => 'draft',
                            'total_amount' => 0,
                            'gst_amount' => 0,
                        ]);
                    }

                    // Calculate product amount
                    $unit_price = $product->selling_price ?? 0;
                    $quantity = $request->product_quantity ?? 1;
                    $product_amount = $unit_price * $quantity;

                    // Create quotation item
                    $item = \App\Models\QuotationItem::create([
                        'quotation_id' => $quotation->id,
                        'product_id' => $product->id,
                        'description' => $product->name ?? null,
                        'quantity' => $quantity,
                        'unit_price' => $unit_price,
                        'amount' => $product_amount,
                    ]);

                    // Handle adhesives if provided
                    if ($request->adhesives) {
                        $adhesives = json_decode($request->adhesives, true);
                        if (is_array($adhesives)) {
                            foreach ($adhesives as $adhesiveData) {
                                if (isset($adhesiveData['id'], $adhesiveData['units'])) {
                                    $adhesive = \App\Models\Adhesive::find($adhesiveData['id']);
                                    if ($adhesive) {
                                        $units = $adhesiveData['units'];
                                        $adh_unit_price = $adhesive->price ?? 0;
                                        $adh_amount = $adh_unit_price * $units;
                                        
                                        \App\Models\QuotationItemAdhesive::create([
                                            'quotation_item_id' => $item->id,
                                            'adhesive_id' => $adhesive->id,
                                            'units' => $units,
                                            'unit_price' => $adh_unit_price,
                                            'amount' => $adh_amount,
                                        ]);
                                    }
                                }
                            }
                        }
                    }

                    // Recalculate the quotation totals
                    $allItems = $quotation->items()->with('adhesives')->get();
                    $subtotal = 0;
                    $gst_percentage = 0;
                    foreach ($allItems as $qitem) {
                        $subtotal += $qitem->amount;
                        foreach ($qitem->adhesives as $adh) {
                            $subtotal += $adh->amount;
                        }
                        $gst_percentage = $qitem->product->gst_percentage ?? 0;
                    }
                    $gst_amount = $subtotal * ($gst_percentage / 100);
                    $total = $subtotal + $gst_amount;

                    $quotation->total_amount = $total;
                    $quotation->gst_amount = $gst_amount;
                    $quotation->save();

                    \Log::info('Product added to cart after login', [
                        'client_id' => $client->id,
                        'product_id' => $product->id,
                        'quotation_id' => $quotation->id
                    ]);

                } catch (\Exception $e) {
                    \Log::error('Error adding product to cart after login: ' . $e->getMessage());
                    // Continue with login even if cart addition fails
                }
            }

            // Determine redirect URL
            $redirectUrl = $request->redirect_to;
            if ($redirectUrl === 'dashboard') {
                $redirectUrl = route('customer.dashboard');
            } elseif ($redirectUrl === 'quotations') {
                $redirectUrl = route('quotations.new_quotation');
            } elseif ($redirectUrl === 'cart') {
                $redirectUrl = route('quotations.product_cart');
            } else {
                $redirectUrl = route('customer.dashboard');
            }

            \Log::info('Client authentication successful', [
                'client_id' => $client->id,
                'phone' => $phone,
                'redirect_url' => $redirectUrl,
                'session_id' => session()->getId(),
                'client_guard_check' => Auth::guard('client')->check(),
                'web_guard_check' => Auth::guard('web')->check(),
                'session_name' => config('session.cookie'),
                'session_lifetime' => config('session.lifetime')
            ]);

            // For cart redirect, use a redirect response to maintain session
            if ($request->redirect_to === 'cart') {
                \Log::info('Redirecting to cart after login', [
                    'redirect_url' => $redirectUrl,
                    'session_id' => session()->getId(),
                    'client_authenticated' => Auth::guard('client')->check()
                ]);
                return redirect($redirectUrl)->with('success', 'Login successful! Product added to cart.');
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Login successful!',
                'redirect' => $redirectUrl
            ]);

        } catch (\Exception $e) {
            \Log::error('Client phone login error: ' . $e->getMessage(), [
                'phone' => $request->phone,
                'name' => $request->name,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Login failed. Please try again.'
            ], 500);
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Check if it's a client logout
        if (Auth::guard('client')->check()) {
            Auth::guard('client')->logout();
            
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            // Redirect client to customer dashboard after logout
            return redirect()->route('customer.dashboard');
        } else {
            // Check user type before logout to determine redirect
            $user = Auth::user();
            $usertype = $user ? ($user->usertype ?? null) : null;
            
            Auth::logout();
            
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            // Redirect admin (usertype 1) and employee (usertype 2) to login page
            if ($usertype === 1 || $usertype === 2) {
                return redirect()->route('login');
            }
            
            // Redirect other users (legacy customers, etc.) to home page
            return redirect('/');
        }
    }
}