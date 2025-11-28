<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\Validator;

class ProductcatergoryController extends Controller
{
    /**
     * Display a listing of the product categories.
     */
    public function index()
    {
        $categories = ProductCategory::latest()->paginate(10);
        return view('Product_category.index', compact('categories'));
    }

    /**
     * Show the form for creating a new product category.
     */
    public function create()
    {
        return view('Product_category.create');
    }

    /**
     * Store a newly created product category in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:product_categories',
            'description' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        ProductCategory::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('productcategories.index')
            ->with('success', 'Product category created successfully.');
    }

    /**
     * Display the specified product category.
     */
    public function show(ProductCategory $productcategory)
    {
        return view('Product_category.show', compact('productcategory'));
    }

    /**
     * Show the form for editing the specified product category.
     */
    public function edit(ProductCategory $productcategory)
    {
        return view('Product_category.edit', compact('productcategory'));
    }

    /**
     * Update the specified product category in storage.
     */
    public function update(Request $request, ProductCategory $productcategory)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:product_categories,name,' . $productcategory->id,
            'description' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $productcategory->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('productcategories.index')
            ->with('success', 'Product category updated successfully.');
    }

    /**
     * Remove the specified product category from storage.
     */
    public function destroy(ProductCategory $productcategory)
    {
        $productcategory->delete();

        return redirect()->route('productcategories.index')
            ->with('success', 'Product category deleted successfully.');
    }

    /**
     * Remove multiple product categories from storage.
     */
    public function bulkDelete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids' => 'required|array',
            'ids.*' => 'exists:product_categories,id'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->with('error', 'Invalid category selection.');
        }

        ProductCategory::whereIn('id', $request->ids)->delete();

        return redirect()->route('productcategories.index')
            ->with('success', 'Selected categories have been deleted successfully.');
    }
}
