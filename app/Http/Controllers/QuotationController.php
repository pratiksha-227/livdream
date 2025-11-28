<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Zone;
use App\Models\Quotation;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use App\Mail\QuotationSummaryMail;

class QuotationController extends Controller
{
    public function newQuotation()
    {
        $categories = Category::select('id', 'name', 'image')->get();
        $zones = Zone::all();
        
        // Get homepage settings for featured products
        $homepageSettings = \App\Models\HomepageSetting::getActiveSettings();
        
        // Get ecommerce products like in customer dashboard
        if ($homepageSettings && $homepageSettings->featured_products) {
            $ecommerceProducts = \App\Models\ProductDetail::with(['company', 'category', 'images', 'zonePrices.zone', 'variations.zonePrices.zone'])
                ->whereIn('id', $homepageSettings->featured_products)
                ->where('is_ecommerce', 1)
                ->where('stock_available', 1)
                ->get();
        } else {
            // Fallback to first 8 ecommerce products
            $ecommerceProducts = \App\Models\ProductDetail::with(['company', 'category', 'images', 'zonePrices.zone', 'variations.zonePrices.zone'])
                ->where('is_ecommerce', 1)
                ->where('stock_available', 1)
                ->take(8)
                ->get();
        }
        
        // If no ecommerce products found, get any products with images as fallback
        if ($ecommerceProducts->isEmpty()) {
            $ecommerceProducts = \App\Models\ProductDetail::with(['company', 'category', 'images', 'zonePrices.zone', 'variations.zonePrices.zone'])
                ->where('stock_available', 1)
                ->take(8)
                ->get();
        }
        
        return view('quotations.new_quotation', compact('categories', 'zones', 'ecommerceProducts'));
    }
    
    // Helper method to get current cart count for a user
    public function getCartCount()
    {
        $isAuthenticated = auth()->check() || auth()->guard('client')->check();
        
        if (!$isAuthenticated) {
            // For guest users, count items in session
            $cartData = session('guest_cart', []);
            $guestCartCount = 0;
            foreach ($cartData as $item) {
                $guestCartCount += $item['product_quantity'] ?? 1;
            }
            return response()->json(['cart_count' => $guestCartCount]);
        }
        
        // For authenticated users
        $userId = auth()->id() ?? auth()->guard('client')->id();
        $isClientUser = auth()->guard('client')->check();
        
        $totalCartItems = 0;
        if ($isClientUser) {
            $userQuotations = \App\Models\Quotation::where('client_id', $userId)->where('status', 'draft')->get();
        } else {
            $userQuotations = \App\Models\Quotation::where('user_id', $userId)->where('status', 'draft')->get();
        }
        
        foreach ($userQuotations as $q) {
            $totalCartItems += $q->items()->sum('quantity');
        }
        
        return response()->json(['cart_count' => $totalCartItems]);
    }

    public function setSelectedZone(Request $request)
    {
        $request->validate([
            'zone_id' => 'required|exists:zones,id',
        ]);
        session(['selected_zone_id' => $request->zone_id]);
        return back()->with('success', 'Zone selected.');
    }

    public function saveNewQuotation(Request $request)
    {
        \Log::info('=== DEBUG: saveNewQuotation method called ===');
        \Log::info('Request data:', $request->all());
        \Log::info('Session zone ID:', ['zone_id' => session('selected_zone_id')]);
        \Log::info('User logged in:', ['logged_in' => auth()->check()]);
        \Log::info('User type:', ['user_type' => auth()->check() ? auth()->user()->usertype : 'not logged in']);
        
        // If customer is not logged in, redirect to login first (zone is chosen from navbar after login)
        if (!auth()->check()) {
            if ($request->filled('service_type')) {
                session(['pending_service_type' => $request->service_type]);
            }
            session(['url.intended' => route('quotations.new_quotation')]);
            return redirect()->route('login')->with('info', 'Please login to continue.');
        }

        // Handle zone selection for different user types
        $zoneId = null;
        
        \Log::info('=== DEBUG: Zone handling ===');
        \Log::info('User is admin check:', ['is_admin' => auth()->check() && method_exists(auth()->user(), 'isAdmin') && !auth()->user()->isAdmin()]);
        \Log::info('User type:', ['user_type' => auth()->user()->usertype]);
        
        // For customers, prefer zone selected from navbar (session)
        if (auth()->check() && method_exists(auth()->user(), 'isAdmin') && !auth()->user()->isAdmin()) {
            $sessionZoneId = session('selected_zone_id');
            \Log::info('Customer zone handling:', ['session_zone' => $sessionZoneId, 'request_zone' => $request->zone_id]);
            if (!$request->filled('zone_id') && $sessionZoneId) {
                $zoneId = $sessionZoneId;
            } else {
                $zoneId = $request->zone_id;
            }
            if (!$zoneId) {
                \Log::info('DEBUG: No zone found for customer - returning back');
                return back()->with('error', 'Please select your zone from the navbar.');
            }
        } else {
            // For admin/employee users, handle both geolocation and manual selection
            \Log::info('Admin/Employee zone handling:', ['zone_selection_method' => $request->zone_selection_method]);
            if ($request->filled('zone_selection_method')) {
                if ($request->zone_selection_method === 'geolocation') {
                    $zoneId = $request->zone_id_geo;
                } else {
                    $zoneId = $request->zone_id_manual;
                }
            } else {
                // For admin users, use session zone if available
                $sessionZoneId = session('selected_zone_id');
                if ($sessionZoneId) {
                    $zoneId = $sessionZoneId;
                } else {
                    $zoneId = $request->zone_id;
                }
            }
        }
        
        \Log::info('Final zone ID:', ['zone_id' => $zoneId]);

        // Validate based on user type and selection method
        $validationRules = [
            'service_type' => 'required|string',
        ];
        
        \Log::info('=== DEBUG: Validation rules ===');
        \Log::info('Validation rules before adding zone:', $validationRules);
        
        // Add zone validation based on selection method
        if (auth()->check() && (auth()->user()->usertype === 1 || auth()->user()->usertype === 2)) {
            // Admin/Employee validation
            if ($request->filled('zone_selection_method')) {
                if ($request->zone_selection_method === 'geolocation') {
                    $validationRules['zone_id_geo'] = 'required|exists:zones,id';
                } else {
                    $validationRules['zone_id_manual'] = 'required|exists:zones,id';
                }
            } else {
                // For admin users, don't require zone_id in request since we use session
                \Log::info('DEBUG: Admin user - not requiring zone_id in request');
            }
        } else {
            // Customer validation
            $validationRules['zone_id'] = 'required|exists:zones,id';
        }
        
        \Log::info('Final validation rules:', $validationRules);
        
        try {
            $request->validate($validationRules);
            \Log::info('DEBUG: Validation passed');
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::info('DEBUG: Validation failed:', ['errors' => $e->errors()]);
            throw $e;
        }

        // Override zone_id with the determined value
        $request->merge(['zone_id' => $zoneId]);

        // Persist selected zone and service for the session
        session([
            'selected_zone_id' => $request->zone_id,
            'selected_service_type' => $request->service_type,
        ]);

        $quotationData = [
            'user_id' => auth()->id(),
            'created_by' => auth()->id(),
            'service_type' => $request->service_type,
            'zone_id' => $request->zone_id,
            'status' => 'draft',
            'total_amount' => 0,
            'gst_amount' => 0,
        ];
        if (method_exists(auth()->user(), 'isAdmin') && !auth()->user()->isAdmin()) {
            $quotationData['client_user_id'] = auth()->id();
        }
        $quotation = Quotation::create($quotationData);

        \Log::info('=== DEBUG: About to redirect ===');
        \Log::info('Service type:', ['service_type' => $request->service_type]);
        \Log::info('Zone ID:', ['zone_id' => $zoneId]);
        \Log::info('Redirect URL:', ['url' => route('quotations.product_list', [
            'category' => $request->service_type,
            'zone' => $zoneId
        ])]);

        // Store selected service_type and zone_id in session or pass as query params
        return redirect()->route('quotations.product_list', [
            'category' => $request->service_type,
            'zone' => $zoneId
        ])->with('success', 'Quotation created! Now add products.');
    }

    public function create()
    {
        return view('quotations.create_quotation');
    }

    public function productList(Request $request)
    {
        $categories = Category::select('id', 'name', 'image')->get();
        $zones = Zone::all();

        $query = \App\Models\ProductDetail::with(['images', 'category', 'zonePrices.zone', 'variations', 'variations.zonePrices']);

        // Filter by category (service_type) if provided
        if ($request->filled('category')) {
            $categoryNames = explode(',', $request->category);
            $query->whereHas('category', function($q) use ($categoryNames) {
                $q->whereIn('name', $categoryNames);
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

        $products = $query->latest()->get();

        // Save current search as previous before updating to new search
        session([
            'previous_service_type' => session('current_service_type'),
            'previous_zone' => session('current_zone'),
            'current_service_type' => $request->get('category'),
            'current_zone' => $request->get('zone'),
        ]);

        // Persist selected zone for navbar
        if ($request->filled('zone')) {
            session(['selected_zone_id' => $request->get('zone')]);
        }

        // Determine layout based on authentication
        // Check both web and client guards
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
        
        // Build debug info
        $layoutDebug = [
            'web_guard' => $webGuardCheck ? 'logged in' : 'not logged in',
            'client_guard' => $clientGuardCheck ? 'logged in' : 'not logged in',
            'is_admin' => $isAdmin ? 'YES' : 'NO',
            'is_employee' => $isEmployee ? 'YES' : 'NO',
            'default_layout' => 'layouts.customer-nav',
            'final_layout' => $layout . ($isAdmin || $isEmployee ? ' (ADMIN/EMPLOYEE)' : ' (GUEST/CLIENT/CUSTOMER)')
        ];
        
        \Log::info('=== DEBUG: Layout determination ===');
        \Log::info('Layout Debug:', $layoutDebug);
        
        return view('quotations.product_list', compact('products', 'categories', 'zones', 'layout', 'layoutDebug'));
    }

    public function productCart()
    {
        \Log::info('=== PRODUCT CART METHOD CALLED ===', [
            'web_auth_check' => auth()->guard('web')->check(),
            'client_auth_check' => auth()->guard('client')->check(),
            'web_user_id' => auth()->guard('web')->id(),
            'client_user_id' => auth()->guard('client')->id(),
        ]);
        
        $quotations = collect();
        $guestCart = collect();
        
        if (!auth()->guard('web')->check() && !auth()->guard('client')->check()) {
            // Handle guest cart from session
            $guestCartData = session('guest_cart', []);
            foreach ($guestCartData as $cartItem) {
                $product = \App\Models\ProductDetail::with(['images', 'category', 'zonePrices.zone'])->find($cartItem['product_id']);
                if ($product) {
                    $guestCart->push([
                        'product' => $product,
                        'quantity' => $cartItem['product_quantity'],
                        'adhesives' => $cartItem['adhesives'],
                        'added_at' => $cartItem['added_at']
                    ]);
                }
            }
        } else {
            // Handle authenticated user cart (both regular users and clients)
            \Log::info('=== EXECUTING QUOTATIONS QUERY ===', [
                'web_check' => auth()->guard('web')->check(),
                'client_check' => auth()->guard('client')->check(),
                'web_id' => auth()->guard('web')->id(),
                'client_id' => auth()->guard('client')->id(),
            ]);
            
            // First, let's check what quotations exist for this client
            $clientId = auth()->guard('client')->id();
            $allClientQuotations = \App\Models\Quotation::where('client_id', $clientId)->get();
            \Log::info('=== ALL CLIENT QUOTATIONS ===', [
                'client_id' => $clientId,
                'total_quotations' => $allClientQuotations->count(),
                'quotations' => $allClientQuotations->map(function($q) {
                    return [
                        'id' => $q->id,
                        'client_id' => $q->client_id,
                        'status' => $q->status,
                        'created_at' => $q->created_at
                    ];
                })
            ]);
            
            $quotations = \App\Models\Quotation::where(function($query) {
                // Check if it's a regular user
                if (auth()->guard('web')->check()) {
                    $query->where('user_id', auth()->guard('web')->id());
                }
                // Check if it's a client
                if (auth()->guard('client')->check()) {
                    $query->orWhere('client_id', auth()->guard('client')->id());
                }
            })
            ->where('status', 'draft')
            ->with([
                'items.product.images', 
                'items.product.category', 
                'items.product.zonePrices.zone',
                'items.adhesives.adhesive'
            ])
            ->orderByDesc('created_at')
            ->get();

            \Log::info('Viewing all draft carts', [
                'user_id' => auth()->guard('web')->id(),
                'client_id' => auth()->guard('client')->id(),
                'quotation_ids' => $quotations->pluck('id'),
                'quotation_count' => $quotations->count(),
                'quotations_data' => $quotations->map(function($q) {
                    return [
                        'id' => $q->id,
                        'user_id' => $q->user_id,
                        'client_id' => $q->client_id,
                        'status' => $q->status,
                        'items_count' => $q->items->count()
                    ];
                })
            ]);
        }

        $clients = \App\Models\Client::all();
        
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
        
        return view('quotations.product_cart', compact('quotations', 'guestCart', 'clients', 'layout'));
    }

    public function productDetails($id)
    {
        $product = \App\Models\ProductDetail::with(['images', 'sampleImages', 'category', 'zonePrices', 'variations.zonePrices'])
            ->findOrFail($id);

        // Get adhesives assigned to this product
        $selectedAdhesives = [];
        if (isset($product->adhesive_id)) {
            if (is_array($product->adhesive_id)) {
                if (count($product->adhesive_id) === 1 && is_string($product->adhesive_id[0]) && str_contains($product->adhesive_id[0], ',')) {
                    $selectedAdhesives = array_map('trim', explode(',', $product->adhesive_id[0]));
                } else {
                    $selectedAdhesives = $product->adhesive_id;
                }
            } elseif (is_string($product->adhesive_id) && $product->adhesive_id !== '') {
                $selectedAdhesives = array_map('trim', explode(',', $product->adhesive_id));
            }
        }

        // Clean and convert string IDs to integers
        $selectedAdhesives = array_map(function($id) {
            $cleanId = trim($id, ' "[]\'');
            return (int) $cleanId;
        }, $selectedAdhesives);

        // Remove any zero values (invalid IDs)
        $selectedAdhesives = array_filter($selectedAdhesives, function($id) {
            return $id > 0;
        });

        // Fetch only the adhesives that are assigned to this product
        $adhesives = \App\Models\Adhesive::with('company')
            ->whereIn('id', $selectedAdhesives)
            ->get();

        // Get all application areas for reference
        $application_areas = \App\Models\ApplicationArea::all();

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

        return view('quotations.product_details', compact('product', 'adhesives', 'application_areas', 'layout'));
    }

    public function addToCart(Request $request)
    {
        \Log::info('=== DEBUG: addToCart method called ===');
        \Log::info('Request data:', $request->all());
        \Log::info('Request headers:', $request->headers->all());
        \Log::info('Is AJAX request:', ['ajax' => $request->ajax(), 'wants_json' => $request->wantsJson()]);
        \Log::info('User authentication:', ['web_auth' => auth()->check(), 'client_auth' => auth()->guard('client')->check()]);
        
        // Handle both authenticated and unauthenticated users
        // Check both web guard and client guard
        $isAuthenticated = auth()->check() || auth()->guard('client')->check();
        if (!$isAuthenticated) {
            // For unauthenticated users, store cart data in session
            $cartData = session('guest_cart', []);
            $cartItem = [
                'product_id' => $request->product_id,
                'product_quantity' => $request->product_quantity,
                'adhesives' => $request->adhesives,
                'added_at' => now()
            ];
            $cartData[] = $cartItem;
            session(['guest_cart' => $cartData]);
            
            // Handle AJAX requests
            if ($request->ajax() || $request->wantsJson()) {
                $guestCartCount = 0;
                foreach ($cartData as $item) {
                    $guestCartCount += $item['product_quantity'] ?? 1;
                }
                
                return response()->json([
                    'success' => true,
                    'message' => 'Product added to cart! Please login to proceed with checkout.',
                    'cart_count' => $guestCartCount,
                    'requires_login' => true
                ]);
            }
            
            return redirect()->route('quotations.product_cart')->with('success', 'Product added to cart! Please login to proceed with checkout.');
        }
        
        // Get user ID from either web guard or client guard
        $userId = auth()->id() ?? auth()->guard('client')->id();

        $request->validate([
            'product_id' => 'required|exists:productdetails,id',
            'product_quantity' => 'required|integer|min:1',
            'adhesives' => 'nullable|string',
        ]);
        
        \Log::info('Validation passed successfully');

        \DB::beginTransaction();
        try {
            // Get product info first
            $product = \App\Models\ProductDetail::findOrFail($request->product_id);
            \Log::info('Product loaded:', ['product_id' => $product->id, 'product_name' => $product->name, 'is_ecommerce' => $product->is_ecommerce]);

            // For ecommerce products, get zone from session or request
            $zoneId = null;
            if ($product->is_ecommerce) {
                $zoneId = $request->zone_id ?? session('selected_zone_id');
                \Log::info('Ecommerce product zone handling:', ['zone_id' => $zoneId, 'request_zone' => $request->zone_id, 'session_zone' => session('selected_zone_id')]);
            }

            // Check if this is coming from product cart (has existing quotations)
            // For client guard users, use client_id; for web guard users, use user_id
            $isClientUser = auth()->guard('client')->check();
            $existingQuotations = $isClientUser 
                ? \App\Models\Quotation::where('client_id', $userId)->where('status', 'draft')->count()
                : \App\Models\Quotation::where('user_id', $userId)->where('status', 'draft')->count();

            if ($existingQuotations > 0) {
                // Create a new quotation with same service type and zone
                $quotationData = [
                    'status' => 'draft',
                    'total_amount' => 0,
                    'gst_amount' => 0,
                    'service_type' => $product->category->name ?? ($request->service_type ?? 'Ecommerce Product'),
                    'zone_id' => $zoneId ?? ($product->zonePrices && $product->zonePrices->first() ? $product->zonePrices->first()->zone_id : null),
                ];
                
                if ($isClientUser) {
                    $quotationData['client_id'] = $userId;
                    $quotationData['created_by'] = null; // Client users don't have a created_by user
                } else {
                    $quotationData['user_id'] = $userId;
                    $quotationData['created_by'] = $userId; // Web users have created_by
                }
                
                $quotation = \App\Models\Quotation::create($quotationData);
                \Log::info('Created new draft quotation for user:', ['quotation' => $quotation]);
            } else {
                // Find or create a draft quotation for the user (first time)
                $quotation = $isClientUser 
                    ? \App\Models\Quotation::where('client_id', $userId)->where('status', 'draft')->latest()->first()
                    : \App\Models\Quotation::where('user_id', $userId)->where('status', 'draft')->latest()->first();

                if (!$quotation) {
                    $quotationData = [
                        'status' => 'draft',
                        'total_amount' => 0,
                        'gst_amount' => 0,
                        'service_type' => $product->category->name ?? ($request->service_type ?? 'Ecommerce Product'),
                        'zone_id' => $zoneId ?? ($product->zonePrices && $product->zonePrices->first() ? $product->zonePrices->first()->zone_id : null),
                    ];
                    
                    if ($isClientUser) {
                        $quotationData['client_id'] = $userId;
                        $quotationData['created_by'] = null; // Client users don't have a created_by user
                    } else {
                        $quotationData['user_id'] = $userId;
                        $quotationData['created_by'] = $userId; // Web users have created_by
                    }
                    
                    $quotation = \App\Models\Quotation::create($quotationData);
                    \Log::info('Created new draft quotation for user:', ['quotation' => $quotation]);
                }
            }

            // Calculate product amount
            $unit_price = $product->selling_price ?? 0;
            $quantity = $request->product_quantity;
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

            // Add adhesives (if any) and calculate adhesive total for this item
            $adhesive_total = 0;
            if ($request->filled('adhesives')) {
                $adhesives = json_decode($request->adhesives, true);
                if (is_array($adhesives)) {
                    foreach ($adhesives as $adh) {
                        $adhesive = \App\Models\Adhesive::find($adh['id']);
                        if ($adhesive) {
                            $units = $adh['units'];
                            $adh_unit_price = $adhesive->selling_price ?? 0;
                            $adh_amount = $adh_unit_price * $units;
                            $adhesive_total += $adh_amount;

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

            // Recalculate the quotation totals (for all items in the quotation)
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

            \DB::commit();

            // Handle AJAX requests
            if ($request->ajax() || $request->wantsJson()) {
                // Calculate total items in all user's draft quotations
                $totalCartItems = 0;
                if ($isClientUser) {
                    $userQuotations = \App\Models\Quotation::where('client_id', $userId)->where('status', 'draft')->get();
                } else {
                    $userQuotations = \App\Models\Quotation::where('user_id', $userId)->where('status', 'draft')->get();
                }
                
                foreach ($userQuotations as $q) {
                    $totalCartItems += $q->items()->sum('quantity');
                }
                
                \Log::info('AJAX response data:', [
                    'cart_count' => $totalCartItems,
                    'quotation_id' => $quotation->id,
                    'total_amount' => $quotation->total_amount
                ]);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Product added to quotation successfully!',
                    'cart_count' => $totalCartItems,
                    'quotation_id' => $quotation->id,
                    'total_amount' => $quotation->total_amount
                ]);
            }

            return redirect()->route('quotations.product_cart')->with('success', 'Product added to cart successfully!');

        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error('Error adding product to cart: ' . $e->getMessage());
            
            // Handle AJAX requests
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error adding product to quotation: ' . $e->getMessage(),
                ], 500);
            }
            
            return redirect()->route('quotations.product_cart')->with('error', 'Error adding product to cart: ' . $e->getMessage());
        }
    }

    public function startNewQuotation(Request $request)
    {
        // REMOVE this block:
        // $previousDraft = \App\Models\Quotation::where('user_id', auth()->id())
        //     ->where('status', 'draft')
        //     ->latest()
        //     ->first();
        // if ($previousDraft) {
        //     $previousDraft->delete();
        // }

        // Just create a new draft quotation
        $quotation = \App\Models\Quotation::create([
            'user_id' => auth()->id(),
            'created_by' => auth()->id(),
            'client_user_id' => (method_exists(auth()->user(), 'isAdmin') && !auth()->user()->isAdmin()) ? auth()->id() : null,
            'status' => 'draft',
            'total_amount' => 0,
            'gst_amount' => 0,
        ]);

        return redirect()->route('quotations.new_quotation')->with('success', 'Started a new quotation. Add products to begin!');
    }

    // Show the client details form for a confirmed quotation
    public function clientDetails($quotation_id)
    {
        $quotation = \App\Models\Quotation::with('client')->findOrFail($quotation_id);
        $clients = \App\Models\Client::all();
        $client = null;
        $addresses = collect();
        if (auth()->check() && method_exists(auth()->user(), 'isAdmin') && !auth()->user()->isAdmin()) {
            $client = \App\Models\Client::where('user_id', auth()->id())->first();
            $addresses = auth()->user()->addresses()->latest()->get();
        }

        // Only allow if the quotation is confirmed and user has access
        if ($quotation->status !== 'confirmed') {
            return redirect()->back()->with('error', 'You can only update client details for confirmed orders.');
        }
        
        // Check if user has access to this quotation
        $hasAccess = false;
        if (auth()->guard('web')->check()) {
            $hasAccess = $quotation->user_id === auth()->guard('web')->id();
        } elseif (auth()->guard('client')->check()) {
            $hasAccess = $quotation->client_id === auth()->guard('client')->id();
        }
        
        if (!$hasAccess) {
            return redirect()->back()->with('error', 'You do not have access to this quotation.');
        }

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

        return view('quotations.client_details', compact('quotation', 'clients', 'client', 'addresses', 'layout'));
    }

    // Update the client details for a confirmed quotation
    public function updateClientDetails(Request $request, $quotation_id)
    {
        $quotation = \App\Models\Quotation::findOrFail($quotation_id);

        if ($quotation->status !== 'confirmed') {
            return redirect()->back()->with('error', 'You can only update client details for confirmed orders.');
        }

        $request->validate([
            'client_id' => 'required|exists:clients,id', // Make sure client_id is valid
            // Add other fields as needed
        ]);

        $quotation->client_id = $request->client_id;
        // Update other fields if needed
        $quotation->save();

        return redirect()->route('quotations.client_details', $quotation_id)->with('success', 'Client details updated!');
    }

    // Confirm the quotation and redirect to client details
    public function confirmOrder($quotation_id)
    {
        $quotation = \App\Models\Quotation::findOrFail($quotation_id);
        
        // Check authentication and ownership based on guard
        $canConfirm = false;
        if (auth()->guard('web')->check()) {
            $canConfirm = $quotation->user_id === auth()->guard('web')->id();
        } elseif (auth()->guard('client')->check()) {
            $canConfirm = $quotation->client_id === auth()->guard('client')->id();
        }
        
        if (!$canConfirm || $quotation->status !== 'draft') {
            return redirect()->back()->with('error', 'Cannot confirm this quotation.');
        }

        $quotation->status = 'confirmed';
        $quotation->save();

        return redirect()->route('quotations.client_details', $quotation_id);
    }

    // Show the quotation summary page
    public function quotationsummary($quotation_id)
    {
        $quotation = Quotation::with([
            'client',
            'staffClientEntry',
            'zone',
            'items.product',
            'items.zone', // if item has a zone
            'items.adhesives.adhesive'
        ])->findOrFail($quotation_id);
        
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
        
        return view('quotations.quotation_summary', compact('quotation', 'layout'));
    }

    public function saveAndAssignClient(Request $request, $quotation_id)
    {
        $quotation = \App\Models\Quotation::findOrFail($quotation_id);

        if ($quotation->status !== 'confirmed') {
            return redirect()->back()->with('error', 'You can only update client details for confirmed orders.');
        }

        // Validate client data (customer vs admin/employee vs client guard)
        $isCustomer = auth()->guard('web')->check() && auth()->user()->usertype === 3;
        $isStaff = auth()->guard('web')->check() && in_array(auth()->user()->usertype, [1, 2]);
        $isClientGuard = auth()->guard('client')->check();
        
        if ($isCustomer) {
            $request->validate([
                'fullName' => 'required|string|max:255',
                'phonenumber' => 'required|string|max:20',
                'email' => 'nullable|email',
                'address_id' => 'nullable|exists:user_addresses,id',
                'address' => 'required_without:address_id|string|max:255',
                'city' => 'required_without:address_id|string|max:100',
                'pincode' => 'nullable|string|max:20',
                'company' => 'nullable|string|max:255',
                'gst' => 'nullable|string|max:30',
            ]);
        } else {
            $request->validate([
                'fullName' => 'required|string|max:255',
                'phonenumber' => 'required|string|max:20',
                'email' => 'nullable|email',
                'address' => 'required|string|max:255',
                'city' => 'required|string|max:100',
                'pincode' => 'required|string|max:20',
                'company' => 'nullable|string|max:255',
                'gst' => 'nullable|string|max:30',
            ]);
        }

        // If the current user is a customer, upsert their client row and link it
        if ($isCustomer) {
            $client = \App\Models\Client::firstOrNew(['user_id' => auth()->id()]);
            $client->fill([
                'name' => $request->fullName,
                'phone' => $request->phonenumber,
                'whatsapp_number' => $request->whatsappnumber,
                'email' => $request->email,
                'address' => $request->address,
                'city' => $request->city,
                'zip' => $request->pincode,
                'company_name' => $request->company,
                'gst_number' => $request->gst,
            ]);
            $client->user_id = auth()->id();
            $client->save();
            
            \Log::info('Client saved for customer', [
                'user_id' => auth()->id(),
                'client_id' => $client->id,
                'client_data' => $client->toArray(),
                'request_data' => $request->only(['fullName', 'phonenumber', 'whatsappnumber', 'email', 'address', 'city', 'pincode', 'company', 'gst'])
            ]);

            // If address_id selected, link it. Else save address as a new entry if under limit and not duplicate
            $user = auth()->user();
            $selectedAddressId = $request->address_id;
            if ($selectedAddressId && $user) {
                $address = $user->addresses()->where('id', $selectedAddressId)->first();
                if ($address) {
                    $quotation->address_id = $address->id;
                }
            } else if ($request->filled('address') && $request->filled('city') && $user) {
                $existingCount = $user->addresses()->count();
                if ($existingCount < 3) {
                    $duplicate = $user->addresses()->where([
                        'address_line1' => $request->address,
                        'city' => $request->city,
                        'zip' => $request->pincode,
                    ])->first();
                    if (!$duplicate) {
                        $new = $user->addresses()->create([
                            'label' => 'Address ' . ($existingCount + 1),
                            'address_line1' => $request->address,
                            'address_line2' => null,
                            'city' => $request->city,
                            'state' => null,
                            'zip' => $request->pincode,
                            'is_default' => $existingCount === 0,
                        ]);
                        $quotation->address_id = $new->id;
                    } else {
                        $quotation->address_id = $duplicate->id;
                    }
                }
            }

            $quotation->client_id = $client->id;
            $quotation->client_user_id = auth()->id();
            $quotation->created_by = auth()->id();
            $quotation->save();
            $messageKey = 'success';
            $message = 'Your details were saved and linked to the quotation.';
        } elseif ($isClientGuard) {
            // Client guard user - update the existing client record and link to quotation
            $client = \App\Models\Client::find(auth()->guard('client')->id());
            if ($client) {
                $client->fill([
                    'name' => $request->fullName,
                    'phone' => $request->phonenumber,
                    'whatsapp_number' => $request->whatsappnumber,
                    'email' => $request->email,
                    'address' => $request->address,
                    'city' => $request->city,
                    'zip' => $request->pincode,
                    'company_name' => $request->company,
                    'gst_number' => $request->gst,
                ]);
                $client->save();
                
                $quotation->client_id = $client->id;
                $quotation->save();
                
                $messageKey = 'success';
                $message = 'Your details were updated and linked to the quotation.';
            } else {
                return redirect()->back()->with('error', 'Client record not found.');
            }
        } elseif ($isStaff) {
            // Admin/Employee flow - save to staff_client_entries table
            $staffUser = auth()->user();
            
            // Determine staff type (admin=1, employee=2)
            $staffType = ($staffUser->usertype == 1) ? 'admin' : 'employee';
            
            // Check if client with this phone already exists
            $existingEntry = \App\Models\StaffClientEntry::where('phone', $request->phonenumber)->first();
            
            if ($existingEntry) {
                // Update existing entry
                $existingEntry->update([
                    'name' => $request->fullName,
                    'whatsapp_number' => $request->whatsappnumber,
                    'email' => $request->email,
                    'address' => $request->address,
                    'city' => $request->city,
                    'zip' => $request->pincode,
                    'company_name' => $request->company,
                    'gst_number' => $request->gst,
                ]);
                
                $staffClientEntry = $existingEntry;
                $messageKey = 'info';
                $message = 'Existing client updated and linked to quotation.';
                
                \Log::info('Staff client entry updated', [
                    'staff_id' => $staffUser->id,
                    'entry_id' => $staffClientEntry->id,
                    'quotation_id' => $quotation_id,
                ]);
            } else {
                // Create new staff client entry
                $staffClientData = [
                    'staff_id' => $staffUser->id,
                    'staff_type' => $staffType,
                    'name' => $request->fullName,
                    'phone' => $request->phonenumber,
                    'whatsapp_number' => $request->whatsappnumber,
                    'email' => $request->email,
                    'address' => $request->address,
                    'city' => $request->city,
                    'zip' => $request->pincode,
                    'company_name' => $request->company,
                    'gst_number' => $request->gst,
                ];
                
                $staffClientEntry = \App\Models\StaffClientEntry::create($staffClientData);
                
                $messageKey = 'success';
                $message = 'New client created and linked to quotation.';
                
                \Log::info('Staff client entry created', [
                    'staff_id' => $staffUser->id,
                    'staff_type' => $staffType,
                    'entry_id' => $staffClientEntry->id,
                    'quotation_id' => $quotation_id,
                ]);
            }

            $quotation->staff_client_entry_id = $staffClientEntry->id;
            $quotation->created_by = $staffUser->id;
            $quotation->save();
        } else {
            // Fallback for any other case
            \Log::warning('Unexpected user type in saveAndAssignClient', [
                'user_id' => auth()->id(),
                'guard' => auth()->guard('web')->check() ? 'web' : 'other',
                'quotation_id' => $quotation_id
            ]);
            return redirect()->back()->with('error', 'Unable to determine user type.');
        }

        return redirect()->route('quotations.quatations_summary', $quotation_id)
            ->with($messageKey, $message);
    }

    // Show all draft quotations (carts) for the user
    public function allDraftCarts()
    {
        $quotations = \App\Models\Quotation::where('user_id', auth()->id())
            ->where('status', 'draft')
            ->with(['items.product.images', 'items.product.category', 'items.adhesives.adhesive'])
            ->orderByDesc('created_at')
            ->get();

        \Log::info('Viewing all draft carts for user: ' . auth()->id(), [
            'quotation_ids' => $quotations->pluck('id'),
        ]);

        return view('quotations.all_draft_carts', compact('quotations'));
    }

    // Bulk confirm selected quotations
    public function bulkConfirm(Request $request)
    {
        \Log::info('bulkConfirm selected_carts', ['selected_carts' => $request->input('selected_carts', [])]);
        $ids = $request->input('selected_carts', []);
        if (empty($ids)) {
            return redirect()->back()->with('error', 'No carts selected.');
        }
        
        // Filter out non-numeric values and ensure they are integers
        $validIds = array_filter($ids, function($id) {
            return is_numeric($id) && $id > 0;
        });
        
        if (empty($validIds)) {
            return redirect()->back()->with('error', 'No valid quotations selected.');
        }
        
        // Handle both web guard and client guard authentication
        $query = \App\Models\Quotation::whereIn('id', $validIds)->where('status', 'draft');
        
        if (auth()->guard('web')->check()) {
            $query->where('user_id', auth()->guard('web')->id());
        } elseif (auth()->guard('client')->check()) {
            $query->where('client_id', auth()->guard('client')->id());
        } else {
            return redirect()->back()->with('error', 'Authentication required.');
        }
        
        $updated = $query->update(['status' => 'confirmed']);
        
        // Store confirmed IDs in session for use on client details page
        session(['just_confirmed_ids' => $validIds]);

        $firstQuotationId = $validIds[0];
        return redirect()->route('quotations.client_details', $firstQuotationId)
            ->with('success', "$updated quotation(s) confirmed! Please add client details.");
    }

    // Bulk delete selected quotations
    public function bulkDelete(Request $request)
    {
        $ids = $request->input('selected_carts', []);
        if (empty($ids)) {
            return redirect()->back()->with('error', 'No carts selected.');
        }
        
        // Filter out non-numeric values and ensure they are integers
        $validIds = array_filter($ids, function($id) {
            return is_numeric($id) && $id > 0;
        });
        
        if (empty($validIds)) {
            return redirect()->back()->with('error', 'No valid quotations selected.');
        }
        
        $deleted = \App\Models\Quotation::whereIn('id', $validIds)
            ->where('user_id', auth()->id())
            ->where('status', 'draft')
            ->delete();
        return redirect()->back()->with('success', "$deleted cart(s) deleted.");
    }

    // Show a single quotation/cart details
    public function show($id)
    {
        $quotation = \App\Models\Quotation::with([
            'client',
            'staffClientEntry',
            'zone',
            'items.product',
            'items.zone',
            'items.adhesives.adhesive',
            'payments'
        ])->findOrFail($id);
        return view('quotations.show', compact('quotation'));
    }

    // Show all quotations for the user
    public function index()
    {
        // Check authentication guards and user types
        $webUser = auth()->guard('web')->user();
        $clientUser = auth()->guard('client')->user();
        
        $isAdmin = false;
        if ($webUser && isset($webUser->usertype)) {
            $isAdmin = $webUser->usertype == 1;
        }
        
        // Admin sees all quotations, others see only their own
        if ($isAdmin) {
            $quotations = Quotation::with(['creator', 'user', 'client', 'staffClientEntry', 'payments'])->get();
        } else {
            // Regular user or client: see only their own quotations
            $quotations = Quotation::where(function($query) {
                // Check if it's a regular user
                if (auth()->guard('web')->check()) {
                    $query->where('user_id', auth()->guard('web')->id());
                }
                // Check if it's a client
                if (auth()->guard('client')->check()) {
                    $query->orWhere('client_id', auth()->guard('client')->id());
                }
            })
            ->with(['creator', 'user', 'client', 'staffClientEntry', 'payments'])
            ->get();
        }
        
        \Log::info('Quotations index loaded', [
            'web_user_id' => auth()->guard('web')->id(),
            'client_user_id' => auth()->guard('client')->id(),
            'web_usertype' => $webUser ? $webUser->usertype : null,
            'quotations_count' => $quotations->count(),
            'confirmed_count' => $quotations->where('status', 'confirmed')->count()
        ]);
        
        return view('quotations.index', compact('quotations'));
    }

    // Show payment terms page
    public function paymentsterms()
    {
        // Get the latest quotation for the current user (both web and client guards)
        $quotation = null;
        
        if (auth()->guard('web')->check()) {
            // Web guard user
            $quotation = \App\Models\Quotation::where('user_id', auth()->guard('web')->id())
                ->where('status', 'confirmed')
                ->latest()
                ->first();
        } elseif (auth()->guard('client')->check()) {
            // Client guard user
            $quotation = \App\Models\Quotation::where('client_id', auth()->guard('client')->id())
                ->where('status', 'confirmed')
                ->latest()
                ->first();
        }

        if (!$quotation) {
            return redirect()->route('quotations.product_cart')
                ->with('error', 'No confirmed quotation found. Please confirm a quotation first.');
        }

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

        return view('quotations.payment_terms', compact('quotation', 'layout'));
    }

    // Show advanced payment page
    public function advancedpayment(Request $request)
    {
        \Log::info('Advanced payment method called', [
            'web_user_id' => auth()->guard('web')->id(),
            'client_user_id' => auth()->guard('client')->id(),
            'web_authenticated' => auth()->guard('web')->check(),
            'client_authenticated' => auth()->guard('client')->check(),
            'timestamp' => now(),
            'quotation_id_param' => $request->get('quotation_id')
        ]);

        try {
            // Get quotation by ID from request parameter
            $quotationId = $request->get('quotation_id');
            
            if (!$quotationId) {
                \Log::warning('No quotation ID provided', [
                    'web_user_id' => auth()->guard('web')->id(),
                    'client_user_id' => auth()->guard('client')->id(),
                    'redirecting_to' => 'quotations.index'
                ]);
                return redirect()->route('quotations.index')
                    ->with('error', 'No quotation ID provided.');
            }

            // Get the specific quotation by ID and ensure it belongs to the current user
            // Check authentication guards and user types
            $webUser = auth()->guard('web')->user();
            $clientUser = auth()->guard('client')->user();
            
            $isAdmin = false;
            if ($webUser && isset($webUser->usertype)) {
                $isAdmin = $webUser->usertype == 1;
            }
            
            if ($isAdmin) {
                // Admin: can access any quotation
                $quotation = \App\Models\Quotation::where('id', $quotationId)
                    ->where('status', 'confirmed')
                    ->with('payments')
                    ->first();
            } else {
                // Regular user or client: can only access their own quotations
                $quotation = \App\Models\Quotation::where(function($query) {
                    // Check if it's a regular user
                    if (auth()->guard('web')->check()) {
                        $query->where('user_id', auth()->guard('web')->id());
                    }
                    // Check if it's a client
                    if (auth()->guard('client')->check()) {
                        $query->orWhere('client_id', auth()->guard('client')->id());
                    }
                })
                ->where('id', $quotationId)
                ->where('status', 'confirmed')
                ->with('payments')
                ->first();
            }

            // Debug: Check each condition separately
            $quotationById = \App\Models\Quotation::find($quotationId);
            $quotationByStatus = \App\Models\Quotation::where('id', $quotationId)->where('status', 'confirmed')->first();
            
            \Log::info('Quotation query debug', [
                'quotation_id' => $quotationId,
                'web_user_id' => auth()->guard('web')->id(),
                'client_user_id' => auth()->guard('client')->id(),
                'web_usertype' => $webUser ? $webUser->usertype : null,
                'quotation_exists' => $quotationById ? true : false,
                'quotation_by_status' => $quotationByStatus ? true : false,
                'quotation_by_status_details' => $quotationByStatus ? [
                    'id' => $quotationByStatus->id,
                    'user_id' => $quotationByStatus->user_id,
                    'client_id' => $quotationByStatus->client_id,
                    'status' => $quotationByStatus->status
                ] : null,
                'is_admin' => $isAdmin
            ]);

            \Log::info('Quotation query result', [
                'quotation_found' => $quotation ? true : false,
                'quotation_id' => $quotation ? $quotation->id : null,
                'quotation_status' => $quotation ? $quotation->status : null,
                'total_amount' => $quotation ? $quotation->total_amount : null,
                'payments_count' => $quotation ? $quotation->payments->count() : 0
            ]);

            if (!$quotation) {
                // Get the quotation without restrictions to see what's wrong
                $rawQuotation = \App\Models\Quotation::find($quotationId);
                
                \Log::warning('Quotation not found or not accessible', [
                    'user_id' => auth()->id(),
                    'usertype' => $user->usertype,
                    'requested_quotation_id' => $quotationId,
                    'raw_quotation_exists' => $rawQuotation ? true : false,
                    'raw_quotation_data' => $rawQuotation ? [
                        'id' => $rawQuotation->id,
                        'user_id' => $rawQuotation->user_id,
                        'status' => $rawQuotation->status,
                        'total_amount' => $rawQuotation->total_amount
                    ] : null,
                    'redirecting_to' => 'quotations.index'
                ]);
                $errorMessage = 'Quotation not found or not accessible.';
                if ($rawQuotation) {
                    if ($rawQuotation->status !== 'confirmed') {
                        $errorMessage = "Quotation #{$quotationId} exists but has status '{$rawQuotation->status}'. Only confirmed quotations can be paid.";
                    } elseif ($user->usertype != 1 && $rawQuotation->user_id != auth()->id()) {
                        $errorMessage = "Quotation #{$quotationId} belongs to another user and cannot be accessed.";
                    }
                }
                
                return redirect()->route('quotations.index')
                    ->with('error', $errorMessage);
            }

            \Log::info('Rendering advanced payment view', [
                'quotation_id' => $quotation->id,
                'view_name' => 'quotations.advanced_payment',
                'quotation_data' => [
                    'id' => $quotation->id,
                    'status' => $quotation->status,
                    'total_amount' => $quotation->total_amount,
                    'user_id' => $quotation->user_id,
                    'payments_count' => $quotation->payments->count()
                ]
            ]);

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
            
            return view('quotations.advanced_payment', compact('quotation', 'layout'));
        } catch (\Exception $e) {
            \Log::error('Error in advancedpayment method', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'user_id' => auth()->id()
            ]);
            
            return redirect()->route('quotations.index')
                ->with('error', 'An error occurred while loading the payment page.');
        }
    }

    public function assignClientToQuotations(Request $request)
    {
        $request->validate([
            'quotation_ids' => 'required|array',
            'quotation_ids.*' => 'exists:quotations,id',
            'client_id' => 'required|exists:clients,id',
        ]);

        \Log::info('Assigning client to quotations', [
            'ids' => $request->quotation_ids,
            'user_id' => auth()->id(),
            'count' => \App\Models\Quotation::whereIn('id', $request->quotation_ids)
                ->where('user_id', auth()->id())
                ->where('status', 'confirmed')
                ->count()
        ]);

        \App\Models\Quotation::whereIn('id', $request->quotation_ids)
            ->where('user_id', auth()->id())
            ->where('status', 'confirmed')
            ->update(['client_id' => $request->client_id]);

        session()->forget('just_confirmed_ids');
        return redirect()->route('quotations.index')->with('success', 'Client assigned to all selected quotations!');
    }

    public function confirmAndClient(Request $request)
    {
        $ids = $request->input('selected_carts', []);
        $confirmedIds = [];
        foreach ($ids as $id) {
            $quotation = \App\Models\Quotation::find($id);
            if ($quotation && $quotation->status == 'draft') {
                $quotation->status = 'confirmed';
                $quotation->save();
                $confirmedIds[] = $quotation->id;
            }
        }
        if (empty($confirmedIds)) {
            return redirect()->back()->with('error', 'Please select at least one quotation.');
        }
        // Store in session for the next step
        session(['just_confirmed_ids' => $confirmedIds]);
        return redirect()->back();
    }

    public function assignClientBulk(Request $request)
    {
        $ids = $request->input('quotation_ids', []);
        $clientId = $request->input('client_id');
        foreach ($ids as $id) {
            $quotation = \App\Models\Quotation::find($id);
            if ($quotation) {
                $quotation->client_id = $clientId;
                $quotation->save();
            }
        }
        session()->forget('just_confirmed_ids');
        return redirect()->route('quotations.index')->with('success', 'Client assigned to all selected quotations.');
    }

    public function assignClientBulkPage(Request $request)
    {
        $quotationIds = $request->input('quotation_ids', []);
        $clients = \App\Models\Client::all();
        return view('quotations.assign_client_bulk', compact('quotationIds', 'clients'));
    }

    public function saveAndAssignClientBulk(Request $request)
    {
        $request->validate([
            'fullName' => 'required|string|max:255',
            'phonenumber' => 'required|string|max:20',
            'email' => 'nullable|email',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'pincode' => 'required|string|max:20',
            'company' => 'nullable|string|max:255',
            'gst' => 'nullable|string|max:30',
            'quotation_ids' => 'required|array',
            'quotation_ids.*' => 'exists:quotations,id',
        ]);

        $currentUser = auth()->user();
        $isAdminOrEmployee = in_array($currentUser->usertype, [1, 2]); // 1=admin, 2=employee

        if ($isAdminOrEmployee) {
            // Admin/Employee flow - save to staff_client_entries table
            $staffType = ($currentUser->usertype == 1) ? 'admin' : 'employee';
            
            // Check if client with this phone already exists
            $existingEntry = \App\Models\StaffClientEntry::where('phone', $request->phonenumber)->first();
            
            if ($existingEntry) {
                // Update existing entry
                $existingEntry->update([
                    'name' => $request->fullName,
                    'whatsapp_number' => $request->whatsappnumber,
                    'email' => $request->email,
                    'address' => $request->address,
                    'city' => $request->city,
                    'zip' => $request->pincode,
                    'company_name' => $request->company,
                    'gst_number' => $request->gst,
                ]);
                
                $staffClientEntry = $existingEntry;
                $messageKey = 'info';
                $message = 'Existing client updated and linked to all quotations.';
                
                \Log::info('Bulk staff client entry updated', [
                    'entry_id' => $staffClientEntry->id,
                    'quotation_ids' => $request->quotation_ids,
                ]);
            } else {
                // Create new staff client entry
                $staffClientData = [
                    'staff_id' => $currentUser->id,
                    'staff_type' => $staffType,
                    'name' => $request->fullName,
                    'phone' => $request->phonenumber,
                    'whatsapp_number' => $request->whatsappnumber,
                    'email' => $request->email,
                    'address' => $request->address,
                    'city' => $request->city,
                    'zip' => $request->pincode,
                    'company_name' => $request->company,
                    'gst_number' => $request->gst,
                ];
                
                $staffClientEntry = \App\Models\StaffClientEntry::create($staffClientData);
                
                $messageKey = 'success';
                $message = 'New client created and linked to all quotations.';
                
                \Log::info('Bulk staff client entry created', [
                    'staff_id' => $currentUser->id,
                    'staff_type' => $staffType,
                    'entry_id' => $staffClientEntry->id,
                    'quotation_ids' => $request->quotation_ids,
                ]);
            }

            // Link all quotations to this staff client entry
            \App\Models\Quotation::whereIn('id', $request->quotation_ids)
                ->where('user_id', $currentUser->id)
                ->where('status', 'confirmed')
                ->update([
                    'staff_client_entry_id' => $staffClientEntry->id,
                    'created_by' => $currentUser->id,
                ]);
        } else {
            // Customer flow - save to clients table (usertype=3)
            $selfClient = \App\Models\Client::firstOrCreate(['user_id' => auth()->id()], [
                'name' => $request->fullName,
                'phone' => $request->phonenumber,
                'whatsapp_number' => $request->whatsappnumber,
                'email' => $request->email,
                'address' => $request->address,
                'city' => $request->city,
                'zip' => $request->pincode,
                'company_name' => $request->company,
                'gst_number' => $request->gst,
            ]);
            
            \App\Models\Quotation::whereIn('id', $request->quotation_ids)
                ->where('user_id', auth()->id())
                ->where('status', 'confirmed')
                ->update([
                    'client_id' => $selfClient->id,
                    'client_user_id' => auth()->id(),
                    'created_by' => auth()->id(),
                ]);
            
            $messageKey = 'success';
            $message = 'Your details were saved and linked to all quotations.';
        }

        session()->forget('just_confirmed_ids');
        return redirect()->route('quotations.payment_terms')
            ->with($messageKey, $message);
    }

    public function shareQuotation($quotation_id)
    {
        $quotation = \App\Models\Quotation::with([
            'client',
            'staffClientEntry',
            'zone',
            'items.product',
            'items.zone',
            'items.adhesives.adhesive'
        ])->findOrFail($quotation_id);

        // Generate PDF
       // Optional: Calculate amount in words, terms, declaration, companyName, etc.
        $grandTotal = $quotation->total_amount ?? 0;
        dd($this->numberToWords($grandTotal));
        $amountInWords = $this->numberToWords($grandTotal) . ' Only';
        $companyName = 'Your Company Name';
        $terms = 'Your terms and conditions go here.';
        $declaration = 'We declare that this quotation shows the actual price of the goods described and that all particulars are true and correct.';

        $pdf = Pdf::loadView('quotations.quotation_summary_pdf', [
            'quotation' => $quotation,
            'amountInWords' => $amountInWords, // <-- this must be set
            'companyName' => $companyName,
            'terms' => $terms,
            'declaration' => $declaration,
        ]);
        $pdfContent = $pdf->output();

        // Save PDF temporarily
        $pdfFileName = 'quotation_' . $quotation->id . '.pdf';
        Storage::delete('public/quotations/' . $pdfFileName); // Remove old file if exists
        Storage::put('public/quotations/' . $pdfFileName, $pdf->output()); // Save new file
        
        // Determine which client data to use
        $clientData = $quotation->staffClientEntry ?? $quotation->client;
        
        // Send Email
        if ($clientData && $clientData->email) {
            Mail::send([], [], function ($message) use ($clientData, $pdfContent, $pdfFileName) {
                $message->to($clientData->email)
                    ->subject('Your Quotation from Lived Dream')
                    ->html('Please find your quotation attached.')
                    ->attachData($pdfContent, $pdfFileName, [
                        'mime' => 'application/pdf',
                    ]);
            });
        }

        // WhatsApp: Generate a link (cannot send file directly)
        $whatsappNumber = $clientData->whatsapp_number ?? null;
        if ($whatsappNumber) {
            $pdfUrl = asset('storage/quotations/' . $pdfFileName);
            $whatsappMessage = urlencode("Please find your quotation here: $pdfUrl");
            $whatsappLink = "https://wa.me/$whatsappNumber?text=$whatsappMessage";
            return redirect($whatsappLink);
        }

        // Redirect back if no WhatsApp number
        return back()->with('success', 'PDF generated and email sent!');
    }

    public function sendQuotationSummary($quotationId)
    {
        $quotation = Quotation::with(['items.product.category', 'client', 'staffClientEntry'])->findOrFail($quotationId);

        // Determine which client data to use
        $clientData = $quotation->staffClientEntry ?? $quotation->client;

        // Generate PDF from Blade view
        $pdf = Pdf::loadView('quotations.quotation_summary_pdf', ['quotation' => $quotation]);

        // Send email with PDF attached
        if ($clientData && $clientData->email) {
            Mail::to($clientData->email)
                ->send(new QuotationSummaryMail($quotation, $pdf->output()));
            return back()->with('success', 'Quotation summary sent!');
        }

        return back()->with('error', 'No email address found for client.');
    }

    public function downloadPdf($id)
    {
        $quotation = Quotation::with([
            'client',
            'staffClientEntry',
            'zone',
            'items.product',
            'items.zone',
            'items.adhesives.adhesive'
        ])->findOrFail($id);

        $grandTotal = $quotation->total_amount ?? 0;
        $amountInWords = $this->numberToWords($grandTotal) . ' Only';

        $companyName = 'Your Company Name';
        $terms = 'Your terms and conditions go here.';
        $declaration = 'We declare that this quotation shows the actual price of the goods described and that all particulars are true and correct.';

        $pdf = Pdf::loadView('quotations.quotation_summary_pdf', [
            'quotation' => $quotation,
            'amountInWords' => $amountInWords,
            'companyName' => $companyName,
            'terms' => $terms,
            'declaration' => $declaration,
        ]);

        return $pdf->download('quotation_' . $quotation->id . '.pdf');
    }

    private function numberToWords($number)
    {
        $f = new \NumberFormatter("en", \NumberFormatter::SPELLOUT);
        return ucwords($f->format($number));
    }

    public function showAdvancePayment($quotationId)
    {
        $quotation = Quotation::findOrFail($quotationId);
        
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
        
        return view('quotations.advanced_payment', compact('quotation', 'layout'));
    }

    public function payments()
    {
        return $this->hasMany(\App\Models\Payment::class, 'quotation_id');
    }

    public function myQuotations()
    {
        $user = auth()->user();
        // Show only quotations created by this user
        $quotations = Quotation::where('user_id', $user->id)->get();
        return view('quotations.my_quotations', compact('quotations'));
    }

    public function removeFromCart(Request $request)
    {
        $request->validate([
            'quotation_item_id' => 'required|exists:quotation_items,id',
        ]);

        try {
            $item = \App\Models\QuotationItem::findOrFail($request->quotation_item_id);
            
            // Check if user owns this quotation
            if ($item->quotation->user_id !== auth()->id()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }

            $quotation = $item->quotation;
            $item->delete();

            // Recalculate quotation totals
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

            return response()->json(['success' => true, 'message' => 'Item removed from cart']);

        } catch (\Exception $e) {
            \Log::error('Error removing from cart: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error removing item'], 500);
        }
    }

    public function duplicateCartItem(Request $request)
    {
        $request->validate([
            'quotation_item_id' => 'required|exists:quotation_items,id',
        ]);

        try {
            $originalItem = \App\Models\QuotationItem::with('adhesives')->findOrFail($request->quotation_item_id);
            
            // Check if user owns this quotation
            if ($originalItem->quotation->user_id !== auth()->id()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }

            // Create duplicate item
            $duplicateItem = \App\Models\QuotationItem::create([
                'quotation_id' => $originalItem->quotation_id,
                'product_id' => $originalItem->product_id,
                'description' => $originalItem->description,
                'quantity' => $originalItem->quantity,
                'unit_price' => $originalItem->unit_price,
                'amount' => $originalItem->amount,
            ]);

            // Duplicate adhesives if any
            foreach ($originalItem->adhesives as $adhesive) {
                \App\Models\QuotationItemAdhesive::create([
                    'quotation_item_id' => $duplicateItem->id,
                    'adhesive_id' => $adhesive->adhesive_id,
                    'units' => $adhesive->units,
                    'unit_price' => $adhesive->unit_price,
                    'amount' => $adhesive->amount,
                ]);
            }

            // Recalculate quotation totals
            $quotation = $originalItem->quotation;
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

            return response()->json(['success' => true, 'message' => 'Item duplicated successfully']);

        } catch (\Exception $e) {
            \Log::error('Error duplicating cart item: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error duplicating item'], 500);
        }
    }

    public function toggleFavorite(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:productdetails,id',
        ]);

        try {
            // For now, just return success since we don't have a favorites table
            // You can implement this later if needed
            return response()->json(['success' => true, 'message' => 'Favorite toggled']);

        } catch (\Exception $e) {
            \Log::error('Error toggling favorite: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error toggling favorite'], 500);
        }
    }

    public function addToCompare(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:productdetails,id',
        ]);

        try {
            // For now, just return success since we don't have a compare table
            // You can implement this later if needed
            return response()->json(['success' => true, 'message' => 'Added to compare']);

        } catch (\Exception $e) {
            \Log::error('Error adding to compare: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error adding to compare'], 500);
        }
    }
}