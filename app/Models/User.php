<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'phone',
        'password',
        'usertype',
        'address',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'usertype' => 'integer',
        ];

    /**
     * Get the companies associated with the user.
     */
    public function companies()
    {
        return $this->hasMany(Company::class);
    }

    /**
     * Check if user is admin
     */
    public function isAdmin()
    {
        return $this->usertype === 1;
    }

    /**
     * Check if user is active
     */
    public function isActive()
    {
        return $this->is_active;
    }

   

 

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function addresses()
    {
        return $this->hasMany(UserAddress::class);
    }

    public function admin()
    {
        return $this->hasOne(Admin::class, 'id', 'reference_id');
    }

    public function employee()
    {
        return $this->hasOne(Employee::class, 'id', 'reference_id');
    }

    /**
     * Get the user's email from the related table.
     */
    public function getEmailAttribute()
    {
        if ($this->usertype === 1 && $this->admin) {
            return $this->admin->email;
        } elseif ($this->usertype === 2 && $this->employee) {
            return $this->employee->email;
        } elseif ($this->usertype === 3 && $this->customer) {
            return $this->customer->email;
        }
        return null;
    }
}
