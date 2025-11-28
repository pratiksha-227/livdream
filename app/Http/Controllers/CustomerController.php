<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Zone;
use App\Models\ProductDetail;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    /**
     * Display the customer dashboard with categories and products
     */
    public function dashboard()
    {
        // Get homepage settings
        $homepageSettings = \App\Models\HomepageSetting::getActiveSettings();
        
        // Get featured categories if settings exist
        if ($homepageSettings && $homepageSettings->featured_categories) {
            $categories = Category::whereIn('id', $homepageSettings->featured_categories)
                ->select('id', 'name', 'image')
                ->get();
        } else {
            // Fallback to all categories if no settings
            $categories = Category::select('id', 'name', 'image')->get();
        }
        
        $zones = Zone::select('id', 'zones', 'latitude', 'longitude', 'radius')->get();
        
        // Get featured ecommerce products if settings exist
        if ($homepageSettings && $homepageSettings->featured_products) {
            $ecommerceProducts = ProductDetail::with(['company', 'category', 'images', 'zonePrices.zone', 'variations.zonePrices.zone'])
                ->whereIn('id', $homepageSettings->featured_products)
                ->where('is_ecommerce', 1)
                ->where('stock_available', 1)
                ->get();
        } else {
            // Fallback to first 8 ecommerce products
            $ecommerceProducts = ProductDetail::with(['company', 'category', 'images', 'zonePrices.zone', 'variations.zonePrices.zone'])
                ->where('is_ecommerce', 1)
                ->where('stock_available', 1)
                ->take(8) // Show only 8 ecommerce products on the main page
                ->get();
        }
        
        return view('customer.dashboard', compact('categories', 'zones', 'ecommerceProducts'));
    }

    /**
     * Display the sidebar demo page
     */
    public function sidebarDemo()
    {
        $zones = Zone::select('id', 'zones', 'latitude', 'longitude', 'radius')->get();
        return view('customer.sidebar-demo', compact('zones'));
    }

    /**
     * Display the public customer landing page (no authentication required)
     */
    public function publicDashboard()
    {
        // Get homepage settings
        $homepageSettings = \App\Models\HomepageSetting::getActiveSettings();
        
        // Get featured categories if settings exist
        if ($homepageSettings && $homepageSettings->featured_categories) {
            $categories = Category::whereIn('id', $homepageSettings->featured_categories)
                ->select('id', 'name', 'image')
                ->get();
        } else {
            // Fallback to all categories if no settings
            $categories = Category::select('id', 'name', 'image')->get();
        }
        
        $zones = Zone::select('id', 'zones', 'latitude', 'longitude', 'radius')->get();
        
        // Get featured ecommerce products if settings exist
        if ($homepageSettings && $homepageSettings->featured_products) {
            $ecommerceProducts = ProductDetail::with(['company', 'category', 'images', 'zonePrices.zone', 'variations.zonePrices.zone'])
                ->whereIn('id', $homepageSettings->featured_products)
                ->where('is_ecommerce', 1)
                ->where('stock_available', 1)
                ->get();
        } else {
            // Fallback to first 8 ecommerce products
            $ecommerceProducts = ProductDetail::with(['company', 'category', 'images', 'zonePrices.zone', 'variations.zonePrices.zone'])
                ->where('is_ecommerce', 1)
                ->where('stock_available', 1)
                ->take(8) // Show only 8 ecommerce products on the main page
                ->get();
        }
        
        return view('customer.dashboard', compact('categories', 'zones', 'ecommerceProducts'));
    }

    /**
     * Display common services page for all user types
     */
    public function commonServices(Request $request)
    {
        $categories = Category::select('id', 'name', 'image')->get();
        $zones = Zone::select('id', 'zones', 'latitude', 'longitude', 'radius')->get();
        
        // Build query for products
        $query = ProductDetail::with(['company', 'category', 'images', 'zonePrices.zone', 'variations.zonePrices.zone']);
        
        // Filter by category if provided
        if ($request->filled('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('name', $request->category);
            });
        }
        
        // Filter by zone if provided
        if ($request->filled('zone')) {
            $zoneId = $request->zone;
            $query->where(function($q) use ($zoneId) {
                $q->whereHas('zonePrices', function($sub) use ($zoneId) {
                    $sub->where('zone_id', $zoneId);
                })
                ->orWhereHas('variations.zonePrices', function($sub) use ($zoneId) {
                    $sub->where('zone_id', $zoneId);
                });
            });
        }
        
        // Filter by stock availability
        if ($request->filled('stock_available')) {
            $query->where('stock_available', 1);
        }
        
        if ($request->filled('back_order')) {
            $query->where('back_order', 1);
        }
        
        // Get products
        $products = $query->latest()->paginate(12);
        
        // Determine layout based on authentication guards
        $webGuardCheck = auth()->guard('web')->check();
        $clientGuardCheck = auth()->guard('client')->check();
        
        $isAdmin = false;
        $isEmployee = false;
        
        if ($webGuardCheck) {
            $user = auth()->guard('web')->user();
            if (isset($user->usertype)) {
                $isAdmin = $user->usertype === 1;
                $isEmployee = $user->usertype === 2;
            }
        }
        
        // Admin/Employee get admin navbar, everyone else (including client guard) gets customer navbar
        if ($isAdmin || $isEmployee) {
            $layout = 'layouts.nav';
        } else {
            $layout = 'layouts.customer-nav';
        }
        
        return view('common.services', compact('products', 'categories', 'zones', 'layout'));
    }

    /**
     * Display common ecommerce products page for all user types
     */
    public function commonEcommerce(Request $request)
    {
        $categories = Category::select('id', 'name', 'image')->get();
        $zones = Zone::select('id', 'zones', 'latitude', 'longitude', 'radius')->get();
        
        // Build query for ecommerce products only
        $query = ProductDetail::with(['company', 'category', 'images', 'zonePrices.zone', 'variations.zonePrices.zone'])
            ->where('is_ecommerce', 1);
        
        // Filter by category if provided
        if ($request->filled('category')) {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('name', $request->category);
            });
        }
        
        // Filter by zone if provided
        if ($request->filled('zone')) {
            $zoneId = $request->zone;
            $query->where(function($q) use ($zoneId) {
                $q->whereHas('zonePrices', function($sub) use ($zoneId) {
                    $sub->where('zone_id', $zoneId);
                })
                ->orWhereHas('variations.zonePrices', function($sub) use ($zoneId) {
                    $sub->where('zone_id', $zoneId);
                });
            });
        }
        
        // Filter by stock availability
        if ($request->filled('stock_available')) {
            $query->where('stock_available', 1);
        }
        
        if ($request->filled('back_order')) {
            $query->where('back_order', 1);
        }
        
        // Get products
        $products = $query->latest()->paginate(12);
        
        // Determine layout based on authentication guards
        $webGuardCheck = auth()->guard('web')->check();
        $clientGuardCheck = auth()->guard('client')->check();
        
        $isAdmin = false;
        $isEmployee = false;
        
        if ($webGuardCheck) {
            $user = auth()->guard('web')->user();
            if (isset($user->usertype)) {
                $isAdmin = $user->usertype === 1;
                $isEmployee = $user->usertype === 2;
            }
        }
        
        // Admin/Employee get admin navbar, everyone else (including client guard) gets customer navbar
        if ($isAdmin || $isEmployee) {
            $layout = 'layouts.nav';
        } else {
            $layout = 'layouts.customer-nav';
        }
        
        return view('common.ecommerce', compact('products', 'categories', 'zones', 'layout'));
    }

    /**
     * Add product to ecommerce cart
     */
    public function addToEcommerceCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:productdetails,id',
            'quantity' => 'required|integer|min:1',
            'zone_id' => 'required|exists:zones,id'
        ]);

        try {
            $product = ProductDetail::findOrFail($request->product_id);
            
            // Check if product is available for ecommerce
            if (!$product->is_ecommerce) {
                return response()->json([
                    'success' => false,
                    'message' => 'This product is not available for direct purchase.'
                ], 400);
            }

            // Get or create cart session
            $cart = session()->get('ecommerce_cart', []);
            $cartKey = $request->product_id . '_' . $request->zone_id;
            
            // Calculate price based on zone
            $zonePrice = $product->zonePrices->firstWhere('zone_id', $request->zone_id);
            $price = $zonePrice ? $zonePrice->selling_price : $product->selling_price;
            
            if (isset($cart[$cartKey])) {
                $cart[$cartKey]['quantity'] += $request->quantity;
            } else {
                $cart[$cartKey] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $request->quantity,
                    'price' => $price,
                    'zone_id' => $request->zone_id,
                    'image' => $product->images->first() ? $product->images->first()->image_path : null,
                    'variation_name' => null // Default for simple products
                ];
            }
            
            session()->put('ecommerce_cart', $cart);
            
            $cartCount = array_sum(array_column($cart, 'quantity'));
            
            return response()->json([
                'success' => true,
                'message' => 'Product added to cart successfully!',
                'cart_count' => $cartCount
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error adding product to ecommerce cart: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while adding the product to cart.'
            ], 500);
        }
    }

    /**
     * Display ecommerce cart
     */
    public function ecommerceCart()
    {
        $cart = session()->get('ecommerce_cart', []);
        $zones = Zone::select('id', 'zones')->get();
        $total = 0;
        
        // Calculate total and prepare cart data
        foreach ($cart as $key => $item) {
            $product = ProductDetail::with(['images', 'zonePrices'])->find($item['product_id']);
            if ($product) {
                $zonePrice = $product->zonePrices->firstWhere('zone_id', $item['zone_id']);
                $price = $zonePrice ? $zonePrice->selling_price : $product->selling_price;
                $itemTotal = $price * $item['quantity'];
                
                // Update cart item with calculated price
                $cart[$key]['price'] = $price;
                $cart[$key]['total'] = $itemTotal;
                $cart[$key]['image'] = $product->images->first() ? asset('storage/' . $product->images->first()->image_path) : asset('img/no-image.png');
                
                $total += $itemTotal;
            }
        }
        
        return view('products.ecommerce.cart', compact('cart', 'zones', 'total'));
    }

    /**
     * Update cart item quantity
     */
    public function updateEcommerceCart(Request $request)
    {
        $request->validate([
            'cart_key' => 'required|string',
            'quantity' => 'required|integer|min:1'
        ]);

        try {
            $cart = session()->get('ecommerce_cart', []);
            
            if (isset($cart[$request->cart_key])) {
                $cart[$request->cart_key]['quantity'] = $request->quantity;
                session()->put('ecommerce_cart', $cart);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Cart updated successfully!'
                ]);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Cart item not found.'
            ], 404);
            
        } catch (\Exception $e) {
            \Log::error('Error updating ecommerce cart: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while updating the cart.'
            ], 500);
        }
    }

    /**
     * Remove item from ecommerce cart
     */
    public function removeFromEcommerceCart(Request $request)
    {
        $request->validate([
            'cart_key' => 'required|string'
        ]);

        try {
            $cart = session()->get('ecommerce_cart', []);
            
            if (isset($cart[$request->cart_key])) {
                unset($cart[$request->cart_key]);
                session()->put('ecommerce_cart', $cart);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Item removed from cart successfully!'
                ]);
            }
            
            return response()->json([
                'success' => false,
                'message' => 'Cart item not found.'
            ], 404);
            
        } catch (\Exception $e) {
            \Log::error('Error removing from ecommerce cart: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while removing the item.'
            ], 500);
        }
    }

    /**
     * Clear entire ecommerce cart
     */
    public function clearEcommerceCart()
    {
        try {
            session()->forget('ecommerce_cart');
            
            return response()->json([
                'success' => true,
                'message' => 'Cart cleared successfully!'
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error clearing ecommerce cart: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while clearing the cart.'
            ], 500);
        }
    }

    /**
     * Check authentication status for AJAX requests
     */
    public function checkAuth()
    {
        $isAuthenticated = auth()->check() || auth()->guard('client')->check();
        
        return response()->json([
            'authenticated' => $isAuthenticated,
            'web_guard' => auth()->check(),
            'client_guard' => auth()->guard('client')->check(),
            'user_id' => auth()->id() ?? auth()->guard('client')->id()
        ]);
    }
}
