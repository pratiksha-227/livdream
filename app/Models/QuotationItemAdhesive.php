<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuotationItemAdhesive extends Model
{
    use HasFactory;

    protected $fillable = [
        'quotation_item_id', 'adhesive_id', 'units', 'unit_price', 'amount'
    ];

    public function quotationItem()
    {
        return $this->belongsTo(QuotationItem::class);
    }

    public function adhesive()
    {
        return $this->belongsTo(Adhesive::class);
    }
}
