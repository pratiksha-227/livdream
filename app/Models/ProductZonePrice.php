<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductZonePrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_detail_id',
        'zone_id',
        'selling_price',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'selling_price' => 'decimal:2',
        'is_active' => 'boolean'
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(ProductDetail::class, 'product_detail_id');
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }
} 