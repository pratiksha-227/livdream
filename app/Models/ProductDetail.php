<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductDetail extends Model
{
    use HasFactory;

    protected $table = 'productdetails';

    protected $fillable = [
        'company_id',
        'category_id',
        'name',
        'pdf_name',
        'product_code',
        'application_area',
        'length',
        'width',
        'thickness',
        'unit',
        'gst_percentage',
        'warranty_period',
        'warranty_type',
        'purchase_code',
        'purchase_cost',
        'selling_code',
        'selling_price',
        'display_code',
        'display_cost',
        'discount_price',
        'clearance_price',
        'stock_available',
        'out_of_stock',
        'back_order',
        'adhesive_id',
        'other_parameters',
        'is_ecommerce',
        'product_description',
        'is_featured_service',
        'is_featured_ecommerce',
        'featured_order'
    ];

    protected $casts = [
        'other_parameters' => 'array',
         // Cast JSON column to array
        'gst_percentage' => 'decimal:2',
        'warranty_period' => 'integer',
        'adhesive_id' => 'array',
        'purchase_cost' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'stock_available' => 'boolean',
        'out_of_stock' => 'boolean',
        'back_order' => 'boolean',
        'application_area' => 'array',
        'is_ecommerce' => 'boolean',
        'is_featured_service' => 'boolean',
        'is_featured_ecommerce' => 'boolean',
        'featured_order' => 'integer',
    ];

    // Relationships

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function adhesive()
    {
        return $this->belongsTo(Adhesive::class);
    }

    public function images()
    {
        return $this->hasMany(Productimg::class, 'productdetail_id');
    }

    public function sampleImages()
    {
        return $this->hasMany(ProductSample::class, 'productdetail_id');
    }

    public function sizes()
    {
        return $this->hasMany(ProductSize::class, 'productdetail_id');
    }

    public function zonePrices()
    {
        return $this->hasMany(ProductZonePrice::class, 'product_detail_id');
    }

    public function variations()
    {
        return $this->hasMany(ProductVariation::class, 'productdetail_id');
    }

    public function getZonePrice($zoneId)
    {
        return $this->zonePrices()
            ->where('zone_id', $zoneId)
            ->first();
    }
    public function applicationAreas()
    {
        return $this->belongsToMany(ApplicationArea::class, 'application_area_id');
    }

    public function productDetail()
    {
        return $this->hasOne(ProductDetail::class, 'product_id');
    }
}
