<?php

namespace App\Helpers;

use League\Geotools\Coordinate\Coordinate;
use League\Geotools\Geotools;

class SeaRouteHelper
{
    /**
     * Generate sea route between two points, avoiding land
     * 
     * @param float $fromLat Starting latitude
     * @param float $fromLng Starting longitude
     * @param float $toLat Ending latitude
     * @param float $toLng Ending longitude
     * @param int $points Number of interpolated points (default 160)
     * @return array Array of [lat, lng] coordinates
     */
    public static function getRoute($fromLat, $fromLng, $toLat, $toLng, $points = 160)
    {
        $geotools = new Geotools();
        $coordA = new Coordinate([$fromLat, $fromLng]);
        $coordB = new Coordinate([$toLat, $toLng]);
        $greatCircle = $geotools->greatCircle();
        $greatCircle->setFrom($coordA)->setTo($coordB);

        $route = [];
        for ($i = 0; $i <= $points; $i++) {
            $fraction = $i / $points;
            $coord = $greatCircle->interpolate($fraction);
            [$lat, $lng] = self::adjustIfLand($coord->getLatitude(), $coord->getLongitude());
            $route[] = [$lat, $lng];
        }

        return $route;
    }

    /**
     * Adjust coordinate if it's on land
     * 
     * @param float $lat Latitude
     * @param float $lng Longitude
     * @return array [lat, lng] adjusted coordinates
     */
    protected static function adjustIfLand($lat, $lng)
    {
        static $landPolygons = null;
        static $landPolygonsLoaded = false;
        
        if (!$landPolygonsLoaded) {
            $geojsonPath = storage_path('app/geo/land_polygons.geojson');
            
            if (!file_exists($geojsonPath)) {
                \Log::warning('Land polygons file not found', ['path' => $geojsonPath]);
                $landPolygonsLoaded = true; // Mark as loaded to avoid repeated checks
                return [$lat, $lng];
            }
            
            if (!class_exists('geoPHP')) {
                \Log::warning('GeoPHP class not found - install with: composer require phayes/geophp');
                $landPolygonsLoaded = true;
                return [$lat, $lng];
            }
            
            try {
                $geojson = file_get_contents($geojsonPath);
                if (!$geojson) {
                    \Log::error('Could not read land polygons file');
                    $landPolygonsLoaded = true;
                    return [$lat, $lng];
                }
                
                $landPolygons = \geoPHP::load($geojson, 'geojson');
                
                if (!$landPolygons) {
                    \Log::error('Failed to load land polygons from GeoJSON');
                    $landPolygonsLoaded = true;
                    return [$lat, $lng];
                }
                
                $landPolygonsLoaded = true;
                \Log::info('Land polygons loaded successfully');
            } catch (\Exception $e) {
                \Log::error('Error loading land polygons', ['error' => $e->getMessage()]);
                $landPolygonsLoaded = true;
                return [$lat, $lng];
            }
        }
        
        // If land polygons not loaded or unavailable, return original point
        if ($landPolygons === null) {
            return [$lat, $lng];
        }

        try {
            $point = \geoPHP::load("POINT($lng $lat)", 'wkt');
            
            if (!$point) {
                return [$lat, $lng];
            }

            if ($landPolygons->contains($point)) {
                // Start with smaller radius, increase progressively
                $radii = [0.3, 0.5, 0.7, 1.0]; // degrees (~33km, 55km, 77km, 111km)
                
                foreach ($radii as $radius) {
                    // Try multiple angles in a circle (more angles for better coverage)
                    $angleStep = $radius <= 0.5 ? 10 : 15; // Smaller step for smaller radius
                    
                    for ($angle = 0; $angle < 360; $angle += $angleStep) {
                        $latShift = $radius * cos(deg2rad($angle));
                        $lngShift = $radius * sin(deg2rad($angle)) / max(cos(deg2rad($lat)), 0.01); // Avoid division by zero
                        
                        $newLat = $lat + $latShift;
                        $newLng = $lng + $lngShift;
                        
                        // Normalize coordinates
                        if ($newLng > 180) $newLng -= 360;
                        if ($newLng < -180) $newLng += 360;
                        if ($newLat > 90) $newLat = 90;
                        if ($newLat < -90) $newLat = -90;
                        
                        try {
                            $test = \geoPHP::load("POINT($newLng $newLat)", 'wkt');
                            
                            if ($test && !$landPolygons->contains($test)) {
                                return [$newLat, $newLng];
                            }
                        } catch (\Exception $e) {
                            // Continue to next angle
                            continue;
                        }
                    }
                }
                
                // If still on land after all attempts, try moving perpendicular to great circle
                // This helps in narrow passages
                $radius = 1.5;
                for ($angle = 0; $angle < 360; $angle += 30) {
                    $latShift = $radius * cos(deg2rad($angle));
                    $lngShift = $radius * sin(deg2rad($angle)) / max(cos(deg2rad($lat)), 0.01);
                    
                    $newLat = $lat + $latShift;
                    $newLng = $lng + $lngShift;
                    
                    // Normalize coordinates
                    if ($newLng > 180) $newLng -= 360;
                    if ($newLng < -180) $newLng += 360;
                    if ($newLat > 90) $newLat = 90;
                    if ($newLat < -90) $newLat = -90;
                    
                    try {
                        $test = \geoPHP::load("POINT($newLng $newLat)", 'wkt');
                        
                        if ($test && !$landPolygons->contains($test)) {
                            return [$newLat, $newLng];
                        }
                    } catch (\Exception $e) {
                        continue;
                    }
                }
            }
        } catch (\Exception $e) {
            \Log::warning('Error adjusting land point', [
                'error' => $e->getMessage(),
                'lat' => $lat,
                'lng' => $lng
            ]);
        }

        return [$lat, $lng];
    }
}
