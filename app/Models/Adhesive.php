<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Adhesive extends Model
{
    use HasFactory;
    
    protected $table = 'adhesives';

    protected $fillable = [
        'name',
        'company_id',
        'quantity',
        'purchase_cost',
        'selling_price',
         'quantity_unit',
         'warranty_value' ,
         'warranty_unit',
         'average',
         'adhesive_image',

    ];
    public function products()
    {
        return $this->hasMany(Product::class, 'adhesive_id');
    }
    // In App\Models\Adhesive
   // In App\Models\Adhesive.php
    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

}
