<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'admins'; // <-- use plural

    protected $fillable = [
        'username',
        'phone',
        'address',
        'email',      // add this if not present
        'password',
        'password_bin',
        'usertype', // <-- Make sure this is included
    ];

    protected $hidden = [
        'password',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
