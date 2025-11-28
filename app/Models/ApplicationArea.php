<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplicationArea extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];

    // Many-to-many relationship with Product
    public function products()
    {
        return $this->belongsToMany(ProductDetail::class, 'application_area_product', 'application_area_id', 'product_id');
    }
}