<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductVariationZonePrice extends Model
{
    use HasFactory;
    
    protected $table = 'product_variation_zone_prices';
    protected $fillable = ['product_variation_id', 'zone_id', 'price'];

    public function productVariation()
    {
        return $this->belongsTo(ProductVariation::class, 'product_variation_id');
    }

    public function zone()
    {
        return $this->belongsTo(Zone::class, 'zone_id');
    }
}
