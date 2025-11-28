<?php


use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\AdhesiveController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SampleController;
use App\Http\Controllers\ZoneController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RelationController;
use App\Http\Controllers\ProductcatergoryController;
use App\Http\Controllers\ApplicationAreaController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductVariationController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AuthController;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\HomepageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// Routes loaded successfully

Route::get('/', function () {
    // Check authentication and redirect accordingly
    if (Auth::check() && Auth::user()->is_admin) {
        return redirect()->route('dashboard');
    }
    if (Auth::check() && Auth::user()->is_employee) {
        return redirect()->route('quotations.create_quotation');
    }
    if (Auth::check() && Auth::user()->is_customer) {
        return redirect()->route('customer.dashboard');
    }
    // Default for guests
    return redirect()->route('customer.dashboard');
    // return redirect()->route('quotations.new_quotation');
});

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/products', [ProductController::class, 'create'])->name('product.create')->middleware(['auth', 'verified']);


// Route::middleware('auth:admins')->group(function () {
//     Route::get('/dashboard', [DashboardController::class, 'index'])
//         ->name('dashboard');
// });
// Route::middleware('auth:employees')->group(function () {
//     Route::get('/create-quotation', [QuotationController::class, 'create'])
//         ->middleware(['auth'])
//         ->name('quotations.create_quotation');
//     // Add other admin/employee-only routes here if needed
// });

Route::middleware('auth')->group(function () {
    // Customer addresses (max 3)
    Route::get('/me/addresses', [UserController::class, 'addressesIndex'])->name('me.addresses.index');
    Route::post('/me/addresses', [UserController::class, 'addressStore'])->name('me.addresses.store');
    Route::put('/me/addresses/{id}', [UserController::class, 'addressUpdate'])->name('me.addresses.update');
    Route::delete('/me/addresses/{id}', [UserController::class, 'addressDestroy'])->name('me.addresses.destroy');
        Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/customer/register', [RegisteredUserController::class, 'store'])->name('customer.register');
    // (moved) Do not define /login inside auth middleware; it's defined in auth.php

    Route::get('/companies/create', [CompanyController::class, 'create'])->name('companies.create');
    Route::post('/companies', [CompanyController::class, 'store'])->name('companies.store');
    Route::get('/companies/{id}/edit', [CompanyController::class, 'edit'])->name('companies.edit');
    Route::put('/companies/{id}', [CompanyController::class, 'update'])->name('companies.update');
    Route::get('companies/{id}', [CompanyController::class, 'show'])->name('companies.show');
    Route::delete('/companies/{id}', [CompanyController::class, 'destroy'])->name('companies.destroy');



    Route::get('/adhesive', [AdhesiveController::class, 'create'])->name('adhesive.create');
    Route::post('/adhesive', [AdhesiveController::class, 'store'])->name('adhesive.store');
    Route::get('/adhesives', [AdhesiveController::class, 'index'])->name('adhesive.index');
Route::get('/adhesive/edit/{id}', [AdhesiveController::class, 'edit'])->name('adhesive.edit');
        
Route::get('/adhesive/{id}', [AdhesiveController::class, 'show'])->name('adhesive.show');



Route::put('/adhesive/{id}', [AdhesiveController::class, 'update'])->name('adhesive.update');

Route::delete('/adhesive/destroy/{id}', [AdhesiveController::class, 'destroy'])->name('adhesive.destroy');
Route::delete('/adhesive/bulk-delete', [AdhesiveController::class, 'bulkDelete'])->name('adhesive.bulk-delete');


    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/show-products', [ProductController::class, 'index'])->name('products.show');
    Route::get('/products/{id}', [ProductController::class, 'show'])->name('product.show');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('product.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('product.destroy');
    
    

    Route::get('/edit-product-image/{id}/{product_id}', [ProductController::class, 'editProductImage'])->name('product.image.edit');

    // Product Image Routes
    Route::get('/get-product-image/{id}', [ProductController::class, 'getProductImage']);
    Route::post('/update-product-image/{id}', [ProductController::class, 'updateProductImage']);
    Route::delete('/remove-product-image/{id}', [ProductController::class, 'removeProductImage']);
    
    // Sample Image Routes
    Route::get('/get-sample-image/{id}', [ProductController::class, 'getSampleImage']);
    Route::post('/add-sample-image', [ProductController::class, 'addSampleImage']);
    Route::post('/update-sample-image/{id}', [ProductController::class, 'updateSampleImage']);
    Route::delete('/remove-sample-image/{id}', [ProductController::class, 'removeSampleImage']);

    Route::get('/show-compnies', [CompanyController::class, 'index'])->name('companies.index');

    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/create-categories', [CategoryController::class, 'create'])->name('category.create');
    Route::get('/index-categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/edit-categories/{id}', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/update-categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/delete-categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::get('/show-categories/{id}', [CategoryController::class, 'show'])->name('categories.show');
    Route::delete('/categories/bulk-delete', [CategoryController::class, 'bulkDelete'])->name('categories.bulk-delete');



    Route::get('/create-sample', [SampleController::class, 'create'])->name('sample.create');
    Route::get('/index-sample', [SampleController::class, 'index'])->name('sample.index');
    // Route::post('/samples', [SampleController::class, 'store'])->name('samples.store');
    Route::get('/samples/{id}', [SampleController::class, 'show'])->name('samples.show');
    Route::get('/samples/{id}/edit', [SampleController::class, 'edit'])->name('samples.edit');
    Route::put('/samples/{id}', [SampleController::class, 'update'])->name('samples.update');
    
    Route::delete('/samples/{id}', [SampleController::class, 'destroy'])->name('samples.destroy');  
    Route::post('/upload-image', [SampleController::class, 'uploadImage'])->name('samples.uploadImage');
    Route::get('/get-samples-by-company/{companyId}', [SampleController::class, 'getSamplesByCompany'])->name('samples.getSamplesByCompany');
    Route::get('/get-sample-by-id/{id}', [SampleController::class, 'getSampleById'])->name('samples.getSampleById');
    Route::get('/get-sample-by-company-id/{companyId}', [SampleController::class, 'getSampleByCompanyId'])->name('samples.getSampleByCompanyId'); 
    Route::post('/sample', [SampleController::class, 'store'])->name('sample.store');
    Route::post('samples/bulk-delete', [SampleController::class, 'bulkDelete'])->name('samples.bulk-delete');    
   

    // Zone routes
    Route::get('/zones', [ZoneController::class, 'index'])->name('zones.index');
    Route::get('/zones/create', [ZoneController::class, 'create'])->name('zones.create');
    Route::post('/zones', [ZoneController::class, 'store'])->name('zones.store');
    Route::get('/zones/{id}', [ZoneController::class, 'show'])->name('zones.show');
    Route::get('/zones/{id}/edit', [ZoneController::class, 'edit'])->name('zones.edit');
    Route::put('/zones/{id}', [ZoneController::class, 'update'])->name('zones.update');
    Route::delete('/zones/{id}', [ZoneController::class, 'destroy'])->name('zones.destroy');
    Route::delete('/zones/bulk-delete', [ZoneController::class, 'bulkDelete'])->name('zones.bulk-delete');
    
 


    Route::get('/create-quotation', [QuotationController::class, 'create'])
    ->middleware(['auth'])
    ->name('quotations.create_quotation');
    Route::get('/new-quotation', [QuotationController::class, 'newQuotation'])->name('quotations.new_quotation');

    Route::post('/product-cart', [QuotationController::class, 'productCart'])->name('quotations.product_cart.post');
    Route::post('/remove-from-cart', [QuotationController::class, 'removeFromCart'])->name('quotations.remove_from_cart');
    Route::post('/duplicate-cart-item', [QuotationController::class, 'duplicateCartItem'])->name('quotations.duplicate_cart_item');
    Route::post('/toggle-favorite', [QuotationController::class, 'toggleFavorite'])->name('quotations.toggle_favorite');
    Route::post('/add-to-compare', [QuotationController::class, 'addToCompare'])->name('quotations.add_to_compare');
    
    // Debug route to test if routing is working
    Route::get('/test-payment-route', function() {
        \Log::info('Test payment route hit', [
            'timestamp' => now(),
            'user_authenticated' => auth()->check(),
            'user_id' => auth()->id()
        ]);
        return 'Test payment route working!';
    })->middleware('auth');
    
    // Debug route to test advanced payment route specifically
    Route::get('/debug-advanced-payment', function() {
        \Log::info('Debug advanced payment route hit', [
            'timestamp' => now(),
            'user_authenticated' => auth()->check(),
            'user_id' => auth()->id(),
            'route_name' => 'quotations.advanced_payment',
            'route_url' => route('quotations.advanced_payment')
        ]);
        return 'Debug advanced payment route working! Route URL: ' . route('quotations.advanced_payment');
    })->middleware('auth');
    
    // Test route for advanced payment with quotation ID
    Route::get('/test-advanced-payment/{quotation_id}', function($quotation_id) {
        \Log::info('Test advanced payment route hit', [
            'timestamp' => now(),
            'user_authenticated' => auth()->check(),
            'user_id' => auth()->id(),
            'quotation_id' => $quotation_id,
            'route_url' => route('quotations.advanced_payment', ['quotation_id' => $quotation_id])
        ]);
        return 'Test advanced payment route working! Quotation ID: ' . $quotation_id . ' | Route URL: ' . route('quotations.advanced_payment', ['quotation_id' => $quotation_id]);
    })->middleware('auth');

    // Route::get('/create-user', [UserController::class, 'createuser'])->name('user.create');
    // Route::post('/users', [UserController::class, 'store'])->name('users.store');



   
    Route::resource('companies', CompanyController::class);

    Route::post('/products/store-form', [ProductController::class, 'storeProductForm'])->name('products.store-form');
    Route::post('/products/store-image', [ProductController::class, 'storeProductImage'])->name('products.store-image');
    Route::post('/products/store-samples', [ProductController::class, 'storeSampleImages'])->name('products.store-samples');
    Route::delete('/remove-product-image/{id}', [ProductController::class, 'removeProductImage']);
    Route::delete('/remove-sample-image/{id}', [ProductController::class, 'removeSampleImage']);
    Route::get('/get-product-image/{id}', [ProductController::class, 'getProductImage']);
    Route::post('/update-product-image/{id}', [ProductController::class, 'updateProductImage']);
    Route::get('/get-sample-image/{id}', [ProductController::class, 'getSampleImage']);
    Route::post('/update-sample-image/{id}', [ProductController::class, 'updateSampleImage']);
    // routes/web.php
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');

    Route::post('/products/bulk-delete', [ProductController::class, 'bulkDelete'])->name('products.bulk-delete');


    // Admin-only user create/store routes are defined below under ['auth','admin'] middleware

    Route::get('/relations/create', [RelationController::class, 'create'])->name('relations.create');
    Route::post('/relations', [RelationController::class, 'store'])->name('relations.store');
    Route::get('/relations/index', [RelationController::class, 'index'])->name('relations.index');
    Route::get('/relations/{id}', [RelationController::class, 'show'])->name('relations.show');
    Route::get('/relations/{id}/edit', [RelationController::class, 'edit'])->name('relations.edit');
    Route::put('/relations/{id}', [RelationController::class, 'update'])->name('relations.update');
    Route::delete('/relations/{id}', [RelationController::class, 'destroy'])->name('relations.destroy');



    Route::resource('productcategories', ProductcatergoryController::class);
    Route::delete('productcategories/bulk-delete', [ProductcatergoryController::class, 'bulkDelete'])->name('productcategories.bulk-delete');

    // Product Categories Routes (alternative naming)
    Route::get('/product-categories/create', [ProductcatergoryController::class, 'create'])->name('product-categories.create');
    Route::get('/product-categories', [ProductcatergoryController::class, 'index'])->name('product-categories.index');
    Route::post('/product-categories', [ProductcatergoryController::class, 'store'])->name('product-categories.store');
    Route::get('/product-categories/{id}', [ProductcatergoryController::class, 'show'])->name('product-categories.show');
    Route::get('/product-categories/{id}/edit', [ProductcatergoryController::class, 'edit'])->name('product-categories.edit');
    Route::put('/product-categories/{id}', [ProductcatergoryController::class, 'update'])->name('product-categories.update');
    Route::delete('/product-categories/{id}', [ProductcatergoryController::class, 'destroy'])->name('product-categories.destroy');
    Route::delete('/product-categories/bulk-delete', [ProductcatergoryController::class, 'bulkDelete'])->name('product-categories.bulk-delete');

    // Variation routes
    Route::put('/variations/{id}', [ProductController::class, 'updateVariation'])->name('variations.update');
    Route::delete('/variations/{id}', [ProductController::class, 'deleteVariation'])->name('variations.delete');
    Route::post('/variations/{id}/pricing', [ProductController::class, 'updateVariationPricing'])->name('variations.pricing.update');

    // Product Variation routes (new controller)
    Route::put('/product-variations/{id}', [ProductVariationController::class, 'update'])->name('product-variations.update');
    Route::delete('/product-variations/{id}', [ProductVariationController::class, 'destroy'])->name('product-variations.destroy');

    Route::delete('application_areas/bulk-delete', [ApplicationAreaController::class, 'bulkDelete'])->name('application_areas.bulk-delete');
    Route::resource('application_areas', ApplicationAreaController::class);

    // Debug route for checking adhesives
    Route::get('/debug/adhesives', [ProductController::class, 'debugAdhesives'])->name('debug.adhesives');
    // Customer login routes live in routes/auth.php under guest middleware.
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/auth/admin-login', [AuthController::class, 'adminLogin'])->name('auth.admin-login');
    Route::post('/auth/admin-login', [AuthController::class, 'adminLoginPost'])->name('auth.admin-login.post');


});

// Routes that don't require authentication
Route::get('/quotations/product_cart', function(\Illuminate\Http\Request $request) {
    \Log::info('=== CART ROUTE ACCESSED (BEFORE MIDDLEWARE) ===', [
        'timestamp' => now()->toISOString(),
        'web_auth_check' => auth()->guard('web')->check(),
        'client_auth_check' => auth()->guard('client')->check(),
        'web_user_id' => auth()->guard('web')->id(),
        'client_user_id' => auth()->guard('client')->id(),
        'session_id' => session()->getId(),
        'referer' => $request->header('referer'),
        'user_agent' => $request->userAgent(),
        'session_data' => session()->all(),
        'client_guard_user' => auth()->guard('client')->user() ? auth()->guard('client')->user()->id : null,
    ]);
    
    return app(QuotationController::class)->productCart();
})->name('quotations.product_cart');

Route::post('/quotations/product_cart', [QuotationController::class, 'addToCart'])->name('quotations.add_to_cart');
Route::get('/quotations/cart-count', [QuotationController::class, 'getCartCount'])->name('quotations.cart_count');

// Quotation summary route - accessible by both web and client users
Route::get('/quotation-summary/{quotation_id}', [QuotationController::class, 'quotationsummary'])->name('quotations.quatations_summary');

// Payment terms route - accessible by both web and client users
Route::get('/quotation-terms', [QuotationController::class, 'paymentsterms'])->name('quotations.payment_terms');

// Advanced payment route - accessible by both web and client users
Route::get('/quotation-payment', [QuotationController::class, 'advancedpayment'])->name('quotations.advanced_payment');

Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/users/create', [UserController::class, 'create'])->name('user.create');
    Route::post('/users', [UserController::class, 'store'])->name('user.store');
});

// Product Categories Routes

// Test route for debugging
Route::get('/test-product-update/{id}', function($id) {
    $product = \App\Models\ProductDetail::with(['images', 'sampleImages', 'zonePrices'])->findOrFail($id);
    return response()->json([
        'product' => $product->toArray(),
        'images' => $product->images->toArray(),
        'sample_images' => $product->sampleImages->toArray(),
        'zone_prices' => $product->zonePrices->toArray(),
    ]);
});

// Temporary test route for debugging images
Route::get('/test-images', function() {
    $products = App\Models\ProductDetail::with('images')->take(5)->get();
    $result = [];
    foreach($products as $product) {
        $result[] = [
            'product_id' => $product->id,
            'product_name' => $product->name,
            'images_count' => $product->images->count(),
            'first_image_path' => $product->images->first() ? $product->images->first()->image_path : null,
            'first_image_url' => $product->images->first() ? asset('storage/' . $product->images->first()->image_path) : null
        ];
    }
    return response()->json($result);
});

Route::post('/quotations/create', [QuotationController::class, 'createQuotation'])->name('quotations.create');
Route::post('/quotations/add-product', [QuotationController::class, 'addProduct'])->name('quotations.add-product');
Route::post('/quotations/add-client', [QuotationController::class, 'addClientDetails'])->name('quotations.add-client');
Route::post('/quotations/start-new', [QuotationController::class, 'startNewQuotation'])->name('quotations.start_new_quotation');
Route::post('/quotations/save-new', [QuotationController::class, 'saveNewQuotation'])->name('quotations.save_new_quotation');
Route::get('/quotations/{quotation_id}/client-details', [QuotationController::class, 'clientDetails'])->name('quotations.client_details');
Route::post('/quotations/{quotation_id}/client-details', [QuotationController::class, 'updateClientDetails'])->name('quotations.update_client_details');
Route::get('/quotations/{quotation_id}/confirm-order', [QuotationController::class, 'confirmOrder'])->name('quotations.confirm_order');
Route::post('/quotations/{quotation_id}/save-client', [QuotationController::class, 'saveAndAssignClient'])->name('quotations.save_client');
Route::get('/quotations/drafts', [QuotationController::class, 'allDraftCarts'])->name('quotations.all_draft_carts');
Route::get('/quotations', [QuotationController::class, 'index'])->name('quotations.index');

// Bulk actions for quotations
Route::post('/quotations/bulk-confirm', [QuotationController::class, 'bulkConfirm'])->name('quotations.bulk_confirm');
Route::post('/quotations/bulk-delete', [QuotationController::class, 'bulkDelete'])->name('quotations.bulk_delete');
// Show a single quotation/cart details
Route::get('/quotations/{id}', [QuotationController::class, 'show'])->name('quotations.show');

require __DIR__.'/auth.php';

Route::get('/new-quotation', [QuotationController::class, 'newQuotation'])->name('quotations.new_quotation');
Route::get('/product-list', [QuotationController::class, 'productList'])->name('quotations.product_list');
Route::get('/quotations/product-details/{id}', [QuotationController::class, 'productDetails'])->name('quotations.product_details');
Route::post('/set-selected-zone', [QuotationController::class, 'setSelectedZone'])->name('quotations.set_selected_zone');

Route::post('/quotations/assign-client-bulk', [QuotationController::class, 'assignClientToQuotations'])->name('quotations.assign_client_bulk');

Route::get('/quotations/assign-client-bulk', [QuotationController::class, 'assignClientBulkPage'])->name('quotations.assign_client_bulk_page');

Route::post('/quotations/save-assign-client-bulk', [QuotationController::class, 'saveAndAssignClientBulk'])->name('quotations.save_assign_client_bulk');

Route::get('/quotations/{quotation}/share', [QuotationController::class, 'shareQuotation'])->name('quotations.share');

Route::get('/quotations/{id}/send-summary', [QuotationController::class, 'sendQuotationSummary'])->name('quotations.send_summary');

Route::get('/quotations/{id}/download', [QuotationController::class, 'downloadPdf'])->name('quotations.download');

Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');

Route::post('/products/{product}/clearance-price', [ProductController::class, 'updateClearancePrice'])->name('products.updateClearancePrice');

// Common Services Page - accessible by all user types
Route::get('/services', [CustomerController::class, 'commonServices'])->name('common.services');

// Common Ecommerce Products Page - accessible by all user types
Route::get('/ecommerce', [CustomerController::class, 'commonEcommerce'])->name('common.ecommerce');

// Ecommerce Cart Routes
Route::get('/ecommerce/cart', [CustomerController::class, 'ecommerceCart'])->name('ecommerce.cart');
Route::post('/ecommerce/add-to-cart', [CustomerController::class, 'addToEcommerceCart'])->name('ecommerce.add-to-cart');
Route::post('/ecommerce/update-cart', [CustomerController::class, 'updateEcommerceCart'])->name('ecommerce.update-cart');
Route::post('/ecommerce/remove-from-cart', [CustomerController::class, 'removeFromEcommerceCart'])->name('ecommerce.remove-from-cart');
Route::post('/ecommerce/clear-cart', [CustomerController::class, 'clearEcommerceCart'])->name('ecommerce.clear-cart');

Route::get('/customer/dashboard', [CustomerController::class, 'dashboard'])
    ->name('customer.dashboard');

Route::get('/customer/check-auth', [CustomerController::class, 'checkAuth'])
    ->name('customer.check_auth');



// Add this inside the admin middleware group (around line 128-293)
Route::get('/homepage-settings', [App\Http\Controllers\HomepageController::class, 'index'])->name('admin.homepage-settings.index');
Route::post('/homepage-settings', [App\Http\Controllers\HomepageController::class, 'store'])->name('admin.homepage-settings.store');
Route::get('/homepage-settings/categories', [App\Http\Controllers\HomepageController::class, 'getCategories'])->name('admin.homepage-settings.categories');
Route::get('/homepage-settings/products', [App\Http\Controllers\HomepageController::class, 'getProducts'])->name('admin.homepage-settings.products');

// Debug route for testing cart route generation
Route::get('/debug/cart-route', function() {
    return response()->json([
        'cart_route_url' => route('quotations.product_cart'),
        'dashboard_route_url' => route('customer.dashboard'),
        'auth_check' => [
            'web' => auth()->guard('web')->check(),
            'client' => auth()->guard('client')->check(),
        ],
        'session_id' => session()->getId(),
        'session_data' => session()->all(),
    ]);
});

// Debug route to test cart page access
    Route::get('/debug/test-cart', function() {
        \Log::info('Debug cart access test', [
            'web_auth_check' => auth()->guard('web')->check(),
            'client_auth_check' => auth()->guard('client')->check(),
            'web_user_id' => auth()->guard('web')->id(),
            'client_user_id' => auth()->guard('client')->id(),
            'session_id' => session()->getId(),
            'session_data' => session()->all(),
        ]);

        return response()->json([
            'message' => 'Debug cart access successful',
            'auth_check' => [
                'web' => auth()->guard('web')->check(),
                'client' => auth()->guard('client')->check(),
            ],
            'user_ids' => [
                'web' => auth()->guard('web')->id(),
                'client' => auth()->guard('client')->id(),
            ],
            'session_id' => session()->getId(),
        ]);
    })->middleware('auth');

    // Debug route to test direct cart access
    Route::get('/debug/cart-direct', function() {
        \Log::info('=== DIRECT CART ACCESS TEST ===', [
            'timestamp' => now()->toISOString(),
            'web_auth_check' => auth()->guard('web')->check(),
            'client_auth_check' => auth()->guard('client')->check(),
            'web_user_id' => auth()->guard('web')->id(),
            'client_user_id' => auth()->guard('client')->id(),
            'session_id' => session()->getId(),
            'referer' => request()->header('referer'),
            'user_agent' => request()->userAgent(),
        ]);

        return redirect()->route('quotations.product_cart');
    })->middleware('auth');

// Debug route for category images
Route::get('/debug/category-images', function() {
    $categories = \App\Models\Category::select('id', 'name', 'image')->get();
    
    $results = [];
    foreach ($categories as $category) {
        if ($category->image) {
            $imagePath = $category->image;
            $results[] = [
                'id' => $category->id,
                'name' => $category->name,
                'image_field' => $imagePath,
                'checks' => [
                    'public_storage_exists' => file_exists(public_path('storage/' . ltrim($imagePath, '/'))),
                    'storage_exists' => file_exists(storage_path('app/public/' . ltrim($imagePath, '/'))),
                    'public_exists' => file_exists(public_path(ltrim($imagePath, '/'))),
                    'storage_link_exists' => is_link(public_path('storage')),
                ],
                'paths' => [
                    'public_storage_path' => public_path('storage/' . ltrim($imagePath, '/')),
                    'storage_path' => storage_path('app/public/' . ltrim($imagePath, '/')),
                    'public_path' => public_path(ltrim($imagePath, '/')),
                ],
                'urls' => [
                    'asset_storage' => asset('storage/' . ltrim($imagePath, '/')),
                    'asset_direct' => asset(ltrim($imagePath, '/')),
                ]
            ];
        }
    }
    
    return response()->json($results);
});


