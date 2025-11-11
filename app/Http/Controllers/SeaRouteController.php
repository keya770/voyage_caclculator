<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\SeaRouteHelper;

class SeaRouteController extends Controller
{
    /**
     * Generate sea route between two points
     * 
     * Query parameters:
     * - fromLat: Starting latitude (required)
     * - fromLng: Starting longitude (required)
     * - toLat: Ending latitude (required)
     * - toLng: Ending longitude (required)
     * - points: Number of points (optional, default: 160)
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function route(Request $request)
    {
        $fromLat = $request->input('fromLat');
        $fromLng = $request->input('fromLng');
        $toLat = $request->input('toLat');
        $toLng = $request->input('toLng');
        $points = $request->input('points', 160);

        // Validate inputs
        if (!is_numeric($fromLat) || !is_numeric($fromLng) || 
            !is_numeric($toLat) || !is_numeric($toLng)) {
            return response()->json([
                'error' => 'Invalid coordinates. All parameters (fromLat, fromLng, toLat, toLng) are required and must be numeric.'
            ], 400);
        }

        try {
            $path = SeaRouteHelper::getRoute(
                (float) $fromLat,
                (float) $fromLng,
                (float) $toLat,
                (float) $toLng,
                (int) $points
            );

            return response()->json([
                'type' => 'Feature',
                'geometry' => [
                    'type' => 'LineString',
                    'coordinates' => array_map(fn($p) => [$p[1], $p[0]], $path) // Convert [lat, lng] to [lng, lat] for GeoJSON
                ],
                'properties' => [
                    'color' => '#00baff',
                    'from' => ['lat' => $fromLat, 'lng' => $fromLng],
                    'to' => ['lat' => $toLat, 'lng' => $toLng],
                    'points' => count($path),
                    'land_avoidance' => true,
                    'warn' => file_exists(storage_path('app/geo/land_polygons.geojson')) && class_exists('geoPHP') ? null : 'land-mask-missing'
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error('Error generating sea route', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'Failed to generate route',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Alias for generateRoute (for backward compatibility)
     */
    public function generateRoute(Request $request)
    {
        return $this->route($request);
    }

    /**
     * Get sea route (great-circle path) between two coordinates
     * 
     * Query parameters:
     * - lat1: Starting latitude (required)
     * - lon1: Starting longitude (required)
     * - lat2: Ending latitude (required)
     * - lon2: Ending longitude (required)
     * - points: Number of intermediate points (optional, default: 100)
     * 
     * Example: GET /api/sea-route?lat1=31.2304&lon1=121.4737&lat2=1.3521&lon2=103.8198
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getRoute(Request $request)
    {
        // Validate input
        $request->validate([
            'lat1' => 'required|numeric|between:-90,90',
            'lon1' => 'required|numeric|between:-180,180',
            'lat2' => 'required|numeric|between:-90,90',
            'lon2' => 'required|numeric|between:-180,180',
        ]);

        $lat1 = (float) $request->input('lat1');
        $lon1 = (float) $request->input('lon1');
        $lat2 = (float) $request->input('lat2');
        $lon2 = (float) $request->input('lon2');
        $points = (int) $request->input('points', 100);

        try {
            // Generate great-circle route
            $coordinates = $this->generateGreatCircleRoute($lat1, $lon1, $lat2, $lon2, $points);
            
            // Calculate distance using Haversine formula
            $distanceKm = $this->haversineDistance($lat1, $lon1, $lat2, $lon2);
            
            // Convert coordinates to GeoJSON format [lng, lat]
            $geoJsonCoordinates = array_map(function($coord) {
                return [$coord[1], $coord[0]]; // [lng, lat] for GeoJSON
            }, $coordinates);

            return response()->json([
                'type' => 'Feature',
                'geometry' => [
                    'type' => 'LineString',
                    'coordinates' => $geoJsonCoordinates
                ],
                'properties' => [
                    'distance_km' => round($distanceKm, 2),
                    'distance_nm' => round($distanceKm / 1.852, 2), // Nautical miles
                    'from' => [
                        'lat' => $lat1,
                        'lon' => $lon1
                    ],
                    'to' => [
                        'lat' => $lat2,
                        'lon' => $lon2
                    ],
                    'points' => count($coordinates)
                ]
            ], 200, [], JSON_PRETTY_PRINT);

        } catch (\Exception $e) {
            \Log::error('Error generating sea route', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'Failed to generate route',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate intermediate points along a great-circle route
     * 
     * @param float $lat1 Starting latitude
     * @param float $lon1 Starting longitude
     * @param float $lat2 Ending latitude
     * @param float $lon2 Ending longitude
     * @param int $points Number of intermediate points
     * @return array Array of [lat, lon] coordinates
     */
    private function generateGreatCircleRoute($lat1, $lon1, $lat2, $lon2, $points = 100)
    {
        $coordinates = [];
        
        // Convert degrees to radians
        $lat1Rad = deg2rad($lat1);
        $lon1Rad = deg2rad($lon1);
        $lat2Rad = deg2rad($lat2);
        $lon2Rad = deg2rad($lon2);
        
        // Calculate great circle distance
        $d = 2 * asin(sqrt(
            pow(sin(($lat2Rad - $lat1Rad) / 2), 2) +
            cos($lat1Rad) * cos($lat2Rad) * pow(sin(($lon2Rad - $lon1Rad) / 2), 2)
        ));
        
        // Handle edge case: if points are the same or very close
        if ($d < 0.0001) {
            return [[$lat1, $lon1], [$lat2, $lon2]];
        }
        
        $sinD = sin($d);
        
        // Generate intermediate points
        for ($i = 0; $i <= $points; $i++) {
            $fraction = $i / $points;
            
            // Calculate intermediate point using spherical interpolation
            $a = sin((1 - $fraction) * $d) / $sinD;
            $b = sin($fraction * $d) / $sinD;
            
            $x = $a * cos($lat1Rad) * cos($lon1Rad) + $b * cos($lat2Rad) * cos($lon2Rad);
            $y = $a * cos($lat1Rad) * sin($lon1Rad) + $b * cos($lat2Rad) * sin($lon2Rad);
            $z = $a * sin($lat1Rad) + $b * sin($lat2Rad);
            
            $lat = atan2($z, sqrt($x * $x + $y * $y));
            $lon = atan2($y, $x);
            
            // Convert back to degrees
            $coordinates[] = [
                rad2deg($lat),
                rad2deg($lon)
            ];
        }
        
        return $coordinates;
    }

    /**
     * Calculate distance between two points using Haversine formula
     * 
     * @param float $lat1 Latitude of first point
     * @param float $lon1 Longitude of first point
     * @param float $lat2 Latitude of second point
     * @param float $lon2 Longitude of second point
     * @return float Distance in kilometers
     */
    private function haversineDistance($lat1, $lon1, $lat2, $lon2)
    {
        // Earth's radius in kilometers
        $earthRadiusKm = 6371.0;
        
        // Convert degrees to radians
        $lat1Rad = deg2rad($lat1);
        $lon1Rad = deg2rad($lon1);
        $lat2Rad = deg2rad($lat2);
        $lon2Rad = deg2rad($lon2);
        
        // Calculate differences
        $deltaLat = $lat2Rad - $lat1Rad;
        $deltaLon = $lon2Rad - $lon1Rad;
        
        // Haversine formula
        $a = sin($deltaLat / 2) * sin($deltaLat / 2) +
             cos($lat1Rad) * cos($lat2Rad) *
             sin($deltaLon / 2) * sin($deltaLon / 2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        
        // Distance in kilometers
        $distanceKm = $earthRadiusKm * $c;
        
        return $distanceKm;
    }
}
