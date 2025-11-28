<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'client_id', 'client_user_id', 'created_by', 'address_id', 'staff_client_entry_id',
        'service_type', 'zone_id', 'status', 'total_amount', 'gst_amount', 'notes'
    ];

    protected $casts = [
        'estimated_delivery_date' => 'date',
        'total_area' => 'decimal:2',
        'product_cost' => 'decimal:2',
        'labour_charge' => 'decimal:2',
        'loading_charge' => 'decimal:2',
        'transportation_charge' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'advance_payment' => 'decimal:2'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function staffClientEntry()
    {
        return $this->belongsTo(StaffClientEntry::class, 'staff_client_entry_id');
    }

    public function clientUser()
    {
        return $this->belongsTo(User::class, 'client_user_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function address()
    {
        return $this->belongsTo(UserAddress::class, 'address_id');
    }

    public function items()
    {
        return $this->hasMany(QuotationItem::class);
    }

    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }

    public function payments()
    {
        return $this->hasMany(\App\Models\Payment::class, 'quotation_id');
    }

    public static function generateQuotationNumber()
    {
        $lastQuotation = self::latest()->first();
        $number = $lastQuotation ? intval(substr($lastQuotation->quotation_number, 3)) + 1 : 1;
        return 'QT-' . str_pad($number, 6, '0', STR_PAD_LEFT);
    }

    public function calculateTotalCost()
    {
        $this->total_cost = $this->product_cost + 
                           $this->labour_charge + 
                           $this->loading_charge + 
                           $this->transportation_charge;
        return $this->total_cost;
    }
} 