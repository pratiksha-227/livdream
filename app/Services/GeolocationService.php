<?php

namespace App\Services;

use App\Models\Zone;
use Illuminate\Support\Facades\Log;

class GeolocationService
{
    /**
     * Find the nearest zone based on coordinates
     */
    public function findNearestZone($latitude, $longitude)
    {
        $zones = Zone::whereNotNull('latitude')
                    ->whereNotNull('longitude')
                    ->get();

        $nearestZone = null;
        $minDistance = PHP_FLOAT_MAX;

        foreach ($zones as $zone) {
            $distance = $zone->distanceFrom($latitude, $longitude);
            
            if ($distance < $minDistance) {
                $minDistance = $distance;
                $nearestZone = $zone;
            }
        }

        return $nearestZone;
    }

    /**
     * Find zone that contains the coordinates within its radius
     */
    public function findZoneByLocation($latitude, $longitude)
    {
        $zones = Zone::whereNotNull('latitude')
                    ->whereNotNull('longitude')
                    ->get();

        foreach ($zones as $zone) {
            if ($zone->containsLocation($latitude, $longitude)) {
                return $zone;
            }
        }

        return null;
    }

    /**
     * Get all zones with their distance from given coordinates
     */
    public function getZonesWithDistance($latitude, $longitude)
    {
        $zones = Zone::whereNotNull('latitude')
                    ->whereNotNull('longitude')
                    ->get()
                    ->map(function ($zone) use ($latitude, $longitude) {
                        return [
                            'zone' => $zone,
                            'distance' => $zone->distanceFrom($latitude, $longitude)
                        ];
                    })
                    ->sortBy('distance');

        return $zones;
    }
}
