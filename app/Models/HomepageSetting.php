<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomepageSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'featured_categories',
        'featured_products',
        'is_active'
    ];

    protected $casts = [
        'featured_categories' => 'array',
        'featured_products' => 'array',
        'is_active' => 'boolean'
    ];

    /**
     * Get featured categories with full category data
     */
    public function getFeaturedCategoriesData()
    {
        if (!$this->featured_categories) {
            return collect();
        }

        return Category::whereIn('id', $this->featured_categories)
            ->select('id', 'name', 'image')
            ->get();
    }

    /**
     * Get featured products with full product data
     */
    public function getFeaturedProductsData()
    {
        if (!$this->featured_products) {
            return collect();
        }

        return ProductDetail::with(['company', 'category', 'images', 'zonePrices.zone', 'variations.zonePrices.zone'])
            ->whereIn('id', $this->featured_products)
            ->where('is_ecommerce', 1)
            ->where('stock_available', 1)
            ->get();
    }

    /**
     * Get the active homepage settings
     */
    public static function getActiveSettings()
    {
        return self::where('is_active', true)->first();
    }
}