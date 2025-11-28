<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'quotation_id', 'total_amount', 'amount', 'remaining_amount', 'payment_type', 'payment_description', 'remark'
    ];

    public function quotation()
    {
        return $this->belongsTo(Quotation::class);
    }
}
