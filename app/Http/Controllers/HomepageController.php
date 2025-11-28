<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HomepageSetting;
use App\Models\Category;
use App\Models\ProductDetail;

class HomepageController extends Controller
{
    /**
     * Display the homepage settings management page
     */
    public function index()
    {
        $settings = HomepageSetting::getActiveSettings();
        $categories = Category::select('id', 'name', 'image')->get();
        
        // Get all ecommerce products that are in stock
        $products = ProductDetail::with(['company', 'category'])
            ->where('is_ecommerce', 1)
            ->where('stock_available', 1)
            ->select('id', 'name', 'product_code', 'selling_price', 'company_id', 'category_id')
            ->get();

        return view('admin.hompage-setting.index', compact('settings', 'categories', 'products'));
    }

    /**
     * Store or update homepage settings
     */
    public function store(Request $request)
    {
        $request->validate([
            'featured_categories' => 'array|max:6',
            'featured_products' => 'array|max:4',
            'featured_categories.*' => 'integer|exists:categories,id',
            'featured_products.*' => 'integer|exists:productdetails,id',
        ]);

        // Deactivate all existing settings
        HomepageSetting::where('is_active', true)->update(['is_active' => false]);

        // Create new active settings
        HomepageSetting::create([
            'featured_categories' => $request->featured_categories ?? [],
            'featured_products' => $request->featured_products ?? [],
            'is_active' => true
        ]);

        return redirect()->route('admin.homepage-settings.index')
            ->with('success', 'Homepage settings updated successfully!');
    }

    /**
     * Get categories for AJAX
     */
    public function getCategories()
    {
        $categories = Category::select('id', 'name', 'image')->get();
        return response()->json($categories);
    }

    /**
     * Get products for AJAX
     */
    public function getProducts()
    {
        $products = ProductDetail::with(['company', 'category'])
            ->where('is_ecommerce', 1)
            ->where('stock_available', 1)
            ->select('id', 'name', 'product_code', 'selling_price', 'company_id', 'category_id')
            ->get();
        
        return response()->json($products);
    }
}