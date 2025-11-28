<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'gst',
        'city',
        'pincode',
        'type',
        'relation_id',
        'product_category',
        'zone',
        'user_id',
        'is_active'
    ];

  

    public function godowns()
    {
        return $this->hasMany(Godown::class);
    }

    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function sample()
    {
        return $this->hasMany(Sample::class);
    }
    public function relation()
    {
        return $this->belongsTo(Relation::class, 'relation_id');
    }
    public function zone()
{
    return $this->belongsTo(Zone::class, 'zone_id');
}

public function productCategories()
{
    return $this->belongsToMany(ProductCategory::class, 'company_product_categories');
}
protected $casts = [
    'product_categories' => 'array'
];

}
