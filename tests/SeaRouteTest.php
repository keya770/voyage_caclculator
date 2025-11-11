<?php

/**
 * Sea Route Generation Test Script
 * 
 * Usage: php tests/SeaRouteTest.php
 * 
 * Tests maritime route generation with land avoidance
 */

require __DIR__ . '/../vendor/autoload.php';

use App\Helpers\SeaRouteHelper;

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "╔═══════════════════════════════════════════════════════════════╗\n";
echo "║     Maritime Route Generation Test Suite                     ║\n";
echo "╚═══════════════════════════════════════════════════════════════╝\n\n";

$helper = new SeaRouteHelper();

// Test cases
$testCases = [
    [
        'name' => 'Singapore → Jebel Ali',
        'fromLat' => 1.3521,
        'fromLng' => 103.8198,
        'toLat' => 25.2048,
        'toLng' => 55.27,
        'expected' => 'Ocean-only path via Indian Ocean / Arabian Sea'
    ],
    [
        'name' => 'Singapore → Port Said',
        'fromLat' => 1.3521,
        'fromLng' => 103.8198,
        'toLat' => 31.2653,
        'toLng' => 32.3019,
        'expected' => 'Via Strait of Malacca, Indian Ocean, Suez approach'
    ],
    [
        'name' => 'Singapore → Mumbai',
        'fromLat' => 1.3521,
        'fromLng' => 103.8198,
        'toLat' => 18.9398,
        'toLng' => 72.8355,
        'expected' => 'Arc avoiding land masses'
    ]
];

$allPassed = true;

foreach ($testCases as $index => $test) {
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "Test " . ($index + 1) . ": {$test['name']}\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    
    echo "Route: ({$test['fromLat']}, {$test['fromLng']}) → ({$test['toLat']}, {$test['toLng']})\n";
    echo "Expected: {$test['expected']}\n\n";
    
    try {
        $startTime = microtime(true);
        
        $route = $helper->generateMaritimeRoute(
            $test['fromLat'],
            $test['fromLng'],
            $test['toLat'],
            $test['toLng'],
            120 // points
        );
        
        $endTime = microtime(true);
        $executionTime = round(($endTime - $startTime) * 1000, 2);
        
        // Validate response structure
        if (!isset($route['type']) || $route['type'] !== 'Feature') {
            echo "✗ FAIL: Invalid GeoJSON structure\n";
            $allPassed = false;
            continue;
        }
        
        if (!isset($route['geometry']['type']) || $route['geometry']['type'] !== 'LineString') {
            echo "✗ FAIL: Invalid geometry type\n";
            $allPassed = false;
            continue;
        }
        
        $coordinates = $route['geometry']['coordinates'];
        $pointCount = count($coordinates);
        $adjustedCount = $route['properties']['adjusted_points'] ?? 0;
        $distance = $route['properties']['distance_nm'] ?? 0;
        $warn = $route['properties']['warn'] ?? null;
        
        echo "✓ Route generated successfully\n";
        echo "  • Total points: $pointCount\n";
        echo "  • Points adjusted: $adjustedCount\n";
        echo "  • Distance: {$distance} NM\n";
        echo "  • Execution time: {$executionTime}ms\n";
        
        if ($warn) {
            echo "  ⚠ Warning: $warn\n";
        }
        
        // Validate coordinate format [lng, lat]
        $allValid = true;
        foreach ($coordinates as $i => $coord) {
            if (!is_array($coord) || count($coord) !== 2) {
                echo "✗ FAIL: Invalid coordinate at index $i\n";
                $allValid = false;
                break;
            }
            
            $lng = $coord[0];
            $lat = $coord[1];
            
            if ($lng < -180 || $lng > 180 || $lat < -90 || $lat > 90) {
                echo "✗ FAIL: Coordinate out of bounds at index $i: [$lng, $lat]\n";
                $allValid = false;
                break;
            }
        }
        
        if (!$allValid) {
            $allPassed = false;
            continue;
        }
        
        // Check for land intersections (if land polygons loaded)
        if (!$warn) {
            echo "\n  Verifying ocean-only path...\n";
            $landIntersections = 0;
            
            // Sample every 10th point for performance
            for ($i = 0; $i < $pointCount; $i += 10) {
                $coord = $coordinates[$i];
                $lng = $coord[0];
                $lat = $coord[1];
                
                // Use reflection to access private method for testing
                $reflection = new ReflectionClass($helper);
                $isOnLandMethod = $reflection->getMethod('isPointOnLand');
                $isOnLandMethod->setAccessible(true);
                
                if ($isOnLandMethod->invoke($helper, $lat, $lng)) {
                    $landIntersections++;
                }
            }
            
            if ($landIntersections > 0) {
                echo "  ⚠ Warning: Found $landIntersections potential land intersections in sampled points\n";
            } else {
                echo "  ✓ No land intersections detected in sampled points\n";
            }
        }
        
        // Show first and last coordinates
        echo "\n  First coordinate: [" . $coordinates[0][0] . ", " . $coordinates[0][1] . "]\n";
        echo "  Last coordinate: [" . $coordinates[$pointCount - 1][0] . ", " . $coordinates[$pointCount - 1][1] . "]\n";
        
        echo "\n✓ Test PASSED\n\n";
        
    } catch (\Exception $e) {
        echo "✗ FAIL: Exception occurred\n";
        echo "  Error: " . $e->getMessage() . "\n";
        echo "  File: " . $e->getFile() . ":" . $e->getLine() . "\n";
        $allPassed = false;
    }
}

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
if ($allPassed) {
    echo "✓ All tests PASSED\n";
} else {
    echo "✗ Some tests FAILED\n";
}
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

exit($allPassed ? 0 : 1);

