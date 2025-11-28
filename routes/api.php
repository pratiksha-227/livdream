<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuotationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// CSRF Token endpoint for AJAX requests
Route::get('/csrf-token', function () {
    return response()->json([
        'csrf_token' => csrf_token()
    ]);
});

// Product Images Routes
Route::get('/products/{id}/images', [App\Http\Controllers\ProductController::class, 'getImages']);
Route::get('/product-images/{id}/samples', [App\Http\Controllers\ProductController::class, 'getSampleImages']);
Route::post('/products/store-samples', [App\Http\Controllers\ProductController::class, 'storeSampleImages']);
Route::delete('/sample-images/{id}', [App\Http\Controllers\ProductController::class, 'removeSampleImage']);

// Product Variation Images Route
Route::get('/products/{id}/variation-image/{color}', [App\Http\Controllers\ProductController::class, 'getVariationImage']);

Route::get('/quotation-data', function () {
    $categories = \App\Models\Category::select('id', 'name')->get();
    $applicationAreas = \App\Models\ProductDetail::select('application_area')
        ->whereNotNull('application_area')
        ->distinct()
        ->pluck('application_area')
        ->toArray();
    
    return response()->json([
        'categories' => $categories,
        'applicationAreas' => $applicationAreas
    ]);
});
