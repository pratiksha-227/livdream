<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductSize;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductService
{
    /**
     * Create a new product with related data
     */
    public function createProduct(array $data)
    {
        return DB::transaction(function () use ($data) {
            // Create the product
            $product = Product::create([
                'company_id' => $data['company_id'],
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'product_code' => $data['product_code'],
                'gst' => $data['gst'],
                'warranty_duration' => $data['warranty_duration'] ?? null,
                'warranty_type' => $data['warranty_type'],
                'adhesive_id' => $data['adhesive_id'],
                'labor_charge' => $data['labor_charge'],
                'estimate_delivery_duration' => $data['estimate_delivery_duration'] ?? null,
                'estimate_delivery_type' => $data['estimate_delivery_type'],
                'user_id' => auth()->id(),
            ]);

            // Handle product images
            if (isset($data['product_image'])) {
                $this->handleProductImages($product, $data);
            }

            // Handle product sizes
            if (isset($data['length']) || isset($data['width']) || isset($data['thickness'])) {
                $this->handleProductSizes($product, $data);
            }

            // Handle custom parameters
            if (isset($data['custom_keys'])) {
                $this->handleCustomParameters($product, $data);
            }

            return $product;
        });
    }

    /**
     * Update an existing product
     */
    public function updateProduct(Product $product, array $data)
    {
        return DB::transaction(function () use ($product, $data) {
            // Update the product
            $product->update([
                'company_id' => $data['company_id'],
                'category_id' => $data['category_id'],
                'name' => $data['name'],
                'product_code' => $data['product_code'],
                'gst' => $data['gst'],
                'warranty_duration' => $data['warranty_duration'] ?? null,
                'warranty_type' => $data['warranty_type'],
                'adhesive_id' => $data['adhesive_id'],
                'labor_charge' => $data['labor_charge'],
                'estimate_delivery_duration' => $data['estimate_delivery_duration'] ?? null,
                'estimate_delivery_type' => $data['estimate_delivery_type'],
            ]);

            // Handle product images
            if (isset($data['product_image'])) {
                $this->handleProductImages($product, $data);
            }

            // Handle product sizes
            if (isset($data['length']) || isset($data['width']) || isset($data['thickness'])) {
                $product->productSizes()->delete();
                $this->handleProductSizes($product, $data);
            }

            // Handle custom parameters
            if (isset($data['custom_keys'])) {
                $this->handleCustomParameters($product, $data);
            }

            return $product;
        });
    }

    /**
     * Delete a product and its related data
     */
    public function deleteProduct(Product $product)
    {
        return DB::transaction(function () use ($product) {
            // Delete product images from storage
            foreach ($product->productImages as $image) {
                if (Storage::exists('public/' . $image->product_image)) {
                    Storage::delete('public/' . $image->product_image);
                }
            }

            // Delete related records
            $product->productImages()->delete();
            $product->productSizes()->delete();
            
            // Delete the product
            $product->delete();
        });
    }

    /**
     * Handle product images
     */
    private function handleProductImages(Product $product, array $data)
    {
        foreach ($data['product_image'] as $index => $image) {
            $imagePath = $image->store('product-images', 'public');
            
            ProductImage::create([
                'product_id' => $product->id,
                'product_image' => $imagePath,
                'pdf_name' => $data['pdf_name'][$index] ?? null,
                'product_color' => $data['product_color'][$index] ?? null,
                'product_code' => $data['product_code'][$index] ?? null,
                'purchase_cost' => $data['purchase_cost'][$index] ?? 0,
                'selling_price' => $data['selling_price'][$index] ?? 0,
                'discount_price' => $data['discount_price'][$index] ?? 0,
                'stock_available' => $data['stock_available'][$index] ?? 0,
            ]);
        }
    }

    /**
     * Handle product sizes
     */
    private function handleProductSizes(Product $product, array $data)
    {
        $sizes = [];

        if (isset($data['length'])) {
            foreach ($data['length'] as $index => $length) {
                $sizes[] = [
                    'product_id' => $product->id,
                    'key' => 'length',
                    'value' => $length,
                    'unit' => $data['unit'],
                    'user_id' => auth()->id(),
                ];
            }
        }

        if (isset($data['width'])) {
            foreach ($data['width'] as $index => $width) {
                $sizes[] = [
                    'product_id' => $product->id,
                    'key' => 'width',
                    'value' => $width,
                    'unit' => $data['unit'],
                    'user_id' => auth()->id(),
                ];
            }
        }

        if (isset($data['thickness'])) {
            foreach ($data['thickness'] as $index => $thickness) {
                $sizes[] = [
                    'product_id' => $product->id,
                    'key' => 'thickness',
                    'value' => $thickness,
                    'unit' => $data['unit'],
                    'user_id' => auth()->id(),
                ];
            }
        }

        if (!empty($sizes)) {
            ProductSize::insert($sizes);
        }
    }

    /**
     * Handle custom parameters
     */
    private function handleCustomParameters(Product $product, array $data)
    {
        $parameters = [];

        foreach ($data['custom_keys'] as $index => $key) {
            if (!empty($key) && !empty($data['custom_values'][$index])) {
                $parameters[] = [
                    'product_id' => $product->id,
                    'key' => $key,
                    'value' => $data['custom_values'][$index],
                    'unit' => $data['unit'],
                    'user_id' => auth()->id(),
                ];
            }
        }

        if (!empty($parameters)) {
            ProductSize::insert($parameters);
        }
    }
} 