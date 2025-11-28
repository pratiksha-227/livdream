<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuotationItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'quotation_id', 'product_id', 'description', 'quantity', 'unit_price', 'amount'
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'amount' => 'decimal:2'
    ];

    public function quotation()
    {
        return $this->belongsTo(Quotation::class);
    }

    public function product()
    {
        return $this->belongsTo(ProductDetail::class, 'product_id');
    }

    public function adhesives()
    {
        return $this->hasMany(QuotationItemAdhesive::class);
    }

    public function zone()
    {
        return $this->belongsTo(\App\Models\Zone::class);
    }

    public function calculateTotalPrice()
    {
        $this->total = ($this->quantity * $this->unit_price) + 
                            ($this->adhesive_quantity * $this->adhesive_cost);
        return $this->total;
    }
} 