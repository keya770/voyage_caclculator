<?php

namespace App\Services;

use App\Models\Port;
use App\Models\WaterBody;

class MaritimeCalculationService
{
    const EARTH_RADIUS_KM = 6371;
    const KM_TO_NAUTICAL_MILES = 0.539957;

    /**
     * Convert degrees to radians.
     */
    private function toRadians(float $degrees): float
    {
        return ($degrees * M_PI) / 180;
    }

    /**
     * Calculate distance between two points using Haversine formula.
     * Returns distance in nautical miles.
     */
    public function calculateDistanceNm(Port $point1, Port $point2): float
    {
        $lat1 = $point1->latitude;
        $lon1 = $point1->longitude;
        $lat2 = $point2->latitude;
        $lon2 = $point2->longitude;

        $dLat = $this->toRadians($lat2 - $lat1);
        $dLon = $this->toRadians($lon2 - $lon1);

        $a = 
            sin($dLat / 2) * sin($dLat / 2) +
            cos($this->toRadians($lat1)) * cos($this->toRadians($lat2)) *
            sin($dLon / 2) * sin($dLon / 2);
            
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        $distanceKm = self::EARTH_RADIUS_KM * $c;
        
        return $distanceKm * self::KM_TO_NAUTICAL_MILES;
    }

    /**
     * Calculate estimated transit time in hours.
     */
    public function calculateTransitTime(float $distanceNm, float $speedKnots): float
    {
        if ($speedKnots <= 0) {
            return 0;
        }
        return $distanceNm / $speedKnots;
    }

    /**
     * Format hours into readable string (days and hours).
     */
    public function formatTransitTime(float $hours): string
    {
        if (!is_finite($hours) || $hours < 0) {
            return '-';
        }
        
        $days = floor($hours / 24);
        $remainingHours = round($hours - $days * 24);
        
        if ($days === 0) {
            return $remainingHours . 'h';
        } else {
            return $days . 'd ' . $remainingHours . 'h';
        }
    }

    /**
     * Format freight rate value with appropriate units.
     */
    public function formatRateValue(float $rate, string $basis): string
    {
        $formattedValue = number_format($rate);
        
        switch ($basis) {
            case 'TC Day':
                return 'USD ' . $formattedValue . '/day';
            case 'USD/ton':
                return 'USD ' . $formattedValue . '/ton';
            case 'USD/FEU':
                return 'USD ' . $formattedValue . '/FEU';
            case 'USD/TEU':
                return 'USD ' . $formattedValue . '/TEU';
            case 'LumpSum':
                return 'USD ' . $formattedValue;
            default:
                return 'USD ' . $formattedValue;
        }
    }

    /**
     * Determine water bodies crossed based on ports.
     */
    public function determineWaterbodies(Port $pol, Port $pod): array
    {
        $waterbodies = [];
        
        // Gulf region (UAE, Oman, Kuwait, Saudi Arabia Gulf ports)
        $gulfPorts = ['AE', 'OM', 'KW', 'SA'];
        $isPolGulf = $this->isPortInCountry($pol, $gulfPorts) && $pol->longitude > 50;
        $isPodGulf = $this->isPortInCountry($pod, $gulfPorts) && $pod->longitude > 50;
        
        // Red Sea ports (Saudi Arabia Red Sea coast, Egypt)
        $redSeaPorts = ['SA', 'EG'];
        $isPolRedSea = $this->isPortInCountry($pol, $redSeaPorts) && $pol->longitude < 45;
        $isPodRedSea = $this->isPortInCountry($pod, $redSeaPorts) && $pod->longitude < 45;
        
        // Mediterranean ports
        $isPolMediterranean = $this->isInMediterranean($pol);
        $isPodMediterranean = $this->isInMediterranean($pod);
        
        // Indian Ocean ports
        $isPolIndianOcean = $this->isInIndianOcean($pol);
        $isPodIndianOcean = $this->isInIndianOcean($pod);
        
        // Far East ports
        $isPolFarEast = $this->isInFarEast($pol);
        $isPodFarEast = $this->isInFarEast($pod);
        
        // Add waterbodies based on route
        if ($isPolGulf || $isPodGulf) {
            $waterbodies[] = 'Arabian Gulf (Persian Gulf)';
        }
        
        if (($isPolGulf || $isPodGulf) && ($isPolIndianOcean || $isPodIndianOcean)) {
            $waterbodies[] = 'Gulf of Oman';
            $waterbodies[] = 'Arabian Sea';
        }
        
        if ($isPolIndianOcean || $isPodIndianOcean) {
            if (!in_array('Arabian Sea', $waterbodies)) {
                $waterbodies[] = 'Arabian Sea';
            }
        }
        
        if ($this->isInBayOfBengal($pol) || $this->isInBayOfBengal($pod)) {
            $waterbodies[] = 'Bay of Bengal';
        }
        
        if ($isPolFarEast || $isPodFarEast) {
            if ($this->isInStraitOfMalacca($pol) || $this->isInStraitOfMalacca($pod)) {
                $waterbodies[] = 'Strait of Malacca';
            }
            $waterbodies[] = 'South China Sea';
        }
        
        if ($isPolRedSea || $isPodRedSea) {
            $waterbodies[] = 'Red Sea';
            if ($this->isInEgypt($pol) || $this->isInEgypt($pod)) {
                $waterbodies[] = 'Suez Canal Zone';
            }
        }
        
        if ($isPolMediterranean || $isPodMediterranean) {
            $waterbodies[] = 'Mediterranean Sea';
        }
        
        if ($this->isInNorthSea($pol) || $this->isInNorthSea($pod)) {
            $waterbodies[] = 'North Sea';
        }
        
        // Default to Open Ocean if no specific waterbodies identified
        if (empty($waterbodies)) {
            $waterbodies[] = 'Open Ocean';
        }
        
        return array_unique($waterbodies);
    }

    /**
     * Calculate route details with waterbody detection and coordinate generation.
     */
    public function calculateRouteDetails(Port $pol, Port $pod): array
    {
        $distance = $this->calculateDistanceNm($pol, $pod);
        $waterBodies = $this->determineWaterbodies($pol, $pod);
        $waypoints = $this->generateWaypoints($pol, $pod);
        $transitTime = $this->calculateTransitTime($distance, 13); // Default 13 knots
        
        return [
            'distance' => $distance,
            'crossed_water_bodies' => $waterBodies,
            'waypoints' => $waypoints,
            'transit_time' => $transitTime,
            'estimated_days' => $transitTime / 24
        ];
    }

    /**
     * Generate waypoints along the route.
     */
    private function generateWaypoints(Port $pol, Port $pod): array
    {
        $waypoints = [];
        $steps = 20;
        
        for ($i = 0; $i <= $steps; $i++) {
            $t = $i / $steps;
            $lat = $pol->latitude + ($pod->latitude - $pol->latitude) * $t;
            $lon = $pol->longitude + ($pod->longitude - $pol->longitude) * $t;
            $waypoints[] = [$lat, $lon];
        }
        
        return $waypoints;
    }

    /**
     * Helper methods for geographic detection.
     */
    private function isPortInCountry(Port $port, array $countryCodes): bool
    {
        foreach ($countryCodes as $code) {
            if (str_contains($port->country, $code)) {
                return true;
            }
        }
        return false;
    }

    private function isInMediterranean(Port $port): bool
    {
        return $port->latitude > 30 && $port->latitude < 47 && 
               $port->longitude > -5 && $port->longitude < 37;
    }

    private function isInIndianOcean(Port $port): bool
    {
        return str_contains($port->country, 'India') || 
               str_contains($port->country, 'Pakistan') || 
               str_contains($port->country, 'Bangladesh') || 
               str_contains($port->country, 'Sri Lanka');
    }

    private function isInFarEast(Port $port): bool
    {
        return str_contains($port->country, 'Singapore') || 
               str_contains($port->country, 'China') || 
               str_contains($port->country, 'HK') || 
               $port->longitude > 100;
    }

    private function isInBayOfBengal(Port $port): bool
    {
        return (str_contains($port->country, 'India') && $port->latitude < 20) ||
               str_contains($port->country, 'Bangladesh');
    }

    private function isInStraitOfMalacca(Port $port): bool
    {
        return str_contains($port->country, 'Singapore');
    }

    private function isInEgypt(Port $port): bool
    {
        return str_contains($port->country, 'Egypt');
    }

    private function isInNorthSea(Port $port): bool
    {
        return str_contains($port->country, 'Netherlands') || $port->latitude > 50;
    }
}
