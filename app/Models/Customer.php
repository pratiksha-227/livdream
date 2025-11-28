<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'password_bin',
    ];

    // If you want to hide the password field when serializing
    protected $hidden = [
        'password',
    ];

    public function user()
    {
        return $this->hasOne(User::class);
    }
}
