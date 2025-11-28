<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffClientEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'staff_id',
        'staff_type',
        'name',
        'phone',
        'whatsapp_number',
        'email',
        'address',
        'city',
        'zip',
        'company_name',
        'gst_number',
    ];

    /**
     * Get the staff member (admin/employee) who created this entry
     */
    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    /**
     * Get all quotations linked to this staff client entry
     */
    public function quotations()
    {
        return $this->hasMany(Quotation::class, 'staff_client_entry_id');
    }
}

