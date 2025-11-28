<?php

namespace App\Http\Controllers;

use App\Services\GeolocationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class GeolocationController extends Controller
{
    protected $geolocationService;

    public function __construct(GeolocationService $geolocationService)
    {
        $this->geolocationService = $geolocationService;
    }

    /**
     * Detect zone based on user coordinates
     */
    public function detectZone(Request $request): JsonResponse
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180'
        ]);

        $latitude = $request->latitude;
        $longitude = $request->longitude;

        try {
            // First try to find a zone that contains the location
            $zone = $this->geolocationService->findZoneByLocation($latitude, $longitude);

            // If no zone contains the location, find the nearest one
            if (!$zone) {
                $zone = $this->geolocationService->findNearestZone($latitude, $longitude);
            }

            if ($zone) {
                // Store the selected zone in session
                session(['selected_zone_id' => $zone->id]);
                
                return response()->json([
                    'success' => true,
                    'zone' => [
                        'id' => $zone->id,
                        'latitude' => $zone->latitude,
                        'longitude' => $zone->longitude,
                        'radius' => $zone->radius,
                        'distance' => $zone->distanceFrom($latitude, $longitude)
                    ],
                    'message' => 'Zone detected successfully'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'No zone found for your location'
            ], 404);

        } catch (\Exception $e) {
            Log::error('Geolocation detection failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to detect zone. Please try again.'
            ], 500);
        }
    }

    /**
     * Get all zones with distances from user location
     */
    public function getZonesWithDistance(Request $request): JsonResponse
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180'
        ]);

        $zones = $this->geolocationService->getZonesWithDistance(
            $request->latitude, 
            $request->longitude
        );

        return response()->json([
            'success' => true,
            'zones' => $zones->map(function ($item) {
                return [
                    'id' => $item['zone']->id,
                    'name' => $item['zone']->zones,
                    'area' => $item['zone']->area,
                    'distance' => round($item['distance'], 2)
                ];
            })
        ]);
    }
}
