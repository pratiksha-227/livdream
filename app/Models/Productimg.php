<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Productimg extends Model
{
    protected $fillable = [
        'productdetail_id',
        'image_path'
    ];

    

    public function productDetail(): BelongsTo
    {
        return $this->belongsTo(ProductDetail::class, 'productdetail_id');
    }
} 