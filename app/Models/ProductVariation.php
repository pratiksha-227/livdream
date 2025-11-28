<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariation extends Model
{
    protected $table = 'product_variations';
    protected $fillable = [
        'productdetail_id',
        'variation_type',
        'variation_value',
        'image_path',
        'variation_price',
        'zone_prices'
    ];

    protected $casts = [
        'zone_prices' => 'array',
        'variation_price' => 'decimal:2',
    ];
    public function productDetail()
    {
        return $this->belongsTo(ProductDetail::class, 'productdetail_id');
    }
    
    public function zonePrices()
    {
        return $this->hasMany(ProductVariationZonePrice::class, 'product_variation_id');
    }
} 