<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Zone extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'zones',
        'user_id',
        'latitude',
        'longitude',
        'radius',
        'is_active'
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'radius' => 'integer'
    ];

    public function productZonePrices(): HasMany
    {
        return $this->hasMany(ProductZonePrice::class);
    }

    /**
     * Get the price for a specific product in this zone
     */
    public function getProductPrice($productId)
    {
        return $this->productZonePrices()
            ->where('product_id', $productId)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Calculate distance between this zone and given coordinates using Haversine formula
     */
    public function distanceFrom($latitude, $longitude)
    {
        if (!$this->latitude || !$this->longitude) {
            return null;
        }

        $earthRadius = 6371; // Earth's radius in kilometers

        $latFrom = deg2rad($this->latitude);
        $lonFrom = deg2rad($this->longitude);
        $latTo = deg2rad($latitude);
        $lonTo = deg2rad($longitude);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $a = sin($latDelta / 2) * sin($latDelta / 2) +
             cos($latFrom) * cos($latTo) *
             sin($lonDelta / 2) * sin($lonDelta / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }

    /**
     * Check if given coordinates are within this zone's radius
     */
    public function containsLocation($latitude, $longitude)
    {
        if (!$this->latitude || !$this->longitude || !$this->radius) {
            return false;
        }

        $distance = $this->distanceFrom($latitude, $longitude);
        return $distance !== null && $distance <= $this->radius;
    }
}