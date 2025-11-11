<?php

/**
 * Diagnostic Script for Sea Route Generator
 * 
 * Usage: php scripts/diagnose-sea-route.php
 * 
 * Checks if all components are working correctly for sea route generation
 */

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "╔═══════════════════════════════════════════════════════════════╗\n";
echo "║      Sea Route Generator - Diagnostic Check                   ║\n";
echo "╚═══════════════════════════════════════════════════════════════╝\n\n";

$allGood = true;

// Check 1: GeoPHP library
echo "1. Checking GeoPHP library...\n";
if (class_exists('geoPHP')) {
    echo "   ✓ GeoPHP library found\n\n";
} else {
    echo "   ✗ GeoPHP library NOT found\n";
    echo "   → Install with: composer require phayes/geophp\n\n";
    $allGood = false;
}

// Check 2: League\Geotools library
echo "2. Checking League\Geotools library...\n";
if (class_exists('League\Geotools\Geotools')) {
    echo "   ✓ League\Geotools library found\n\n";
} else {
    echo "   ✗ League\Geotools library NOT found\n";
    echo "   → Install with: composer require league/geotools\n\n";
    $allGood = false;
}

// Check 3: Land polygons file
echo "3. Checking land polygons file...\n";
$landPolygonPath = storage_path('app/geo/land_polygons.geojson');
if (file_exists($landPolygonPath)) {
    $fileSize = filesize($landPolygonPath);
    $fileSizeMB = round($fileSize / 1024 / 1024, 2);
    echo "   ✓ Land polygons file found\n";
    echo "   → File size: {$fileSizeMB} MB\n";
    
    // Validate GeoJSON
    $geojson = json_decode(file_get_contents($landPolygonPath), true);
    if ($geojson && isset($geojson['features'])) {
        $featureCount = count($geojson['features']);
        echo "   → Features: {$featureCount} countries\n";
        echo "   → Format: Valid GeoJSON\n\n";
    } else {
        echo "   ⚠ Warning: GeoJSON format may be invalid\n\n";
        $allGood = false;
    }
} else {
    echo "   ✗ Land polygons file NOT found\n";
    echo "   → Path: {$landPolygonPath}\n";
    echo "   → Download with: php scripts/download-land-polygons.php\n\n";
    $allGood = false;
}

// Check 4: Test GeoPHP loading
if (class_exists('geoPHP') && file_exists($landPolygonPath)) {
    echo "4. Testing GeoPHP land polygon loading...\n";
    try {
        $geojson = file_get_contents($landPolygonPath);
        $landPolygons = \geoPHP::load($geojson, 'geojson');
        
        if ($landPolygons) {
            echo "   ✓ Land polygons loaded successfully\n";
            echo "   → Type: " . get_class($landPolygons) . "\n\n";
        } else {
            echo "   ✗ Failed to load land polygons\n\n";
            $allGood = false;
        }
    } catch (\Exception $e) {
        echo "   ✗ Error loading land polygons: " . $e->getMessage() . "\n\n";
        $allGood = false;
    }
} else {
    echo "4. Skipping GeoPHP test (prerequisites not met)\n\n";
}

// Check 5: Test route generation
if ($allGood) {
    echo "5. Testing route generation...\n";
    try {
        $route = \App\Helpers\SeaRouteHelper::getRoute(
            35.6762,   // Tokyo
            139.6503,
            25.276987, // Jebel Ali
            55.296249,
            50 // Reduced points for faster test
        );
        
        echo "   ✓ Route generated successfully\n";
        echo "   → Points: " . count($route) . "\n";
        echo "   → First point: [" . $route[0][0] . ", " . $route[0][1] . "]\n";
        echo "   → Last point: [" . $route[count($route)-1][0] . ", " . $route[count($route)-1][1] . "]\n\n";
        
        // Test a known land point (should be adjusted)
        echo "6. Testing land point adjustment...\n";
        $reflection = new ReflectionClass('App\Helpers\SeaRouteHelper');
        $method = $reflection->getMethod('adjustIfLand');
        $method->setAccessible(true);
        
        // Test point in middle of India (should be adjusted)
        $testLat = 20.5937; // India
        $testLng = 78.9629;
        $adjusted = $method->invokeArgs(null, [$testLat, $testLng]);
        
        if ($adjusted[0] != $testLat || $adjusted[1] != $testLng) {
            echo "   ✓ Land point adjusted successfully\n";
            echo "   → Original: [{$testLat}, {$testLng}]\n";
            echo "   → Adjusted: [{$adjusted[0]}, {$adjusted[1]}]\n\n";
        } else {
            echo "   ⚠ Warning: Land point not adjusted\n";
            echo "   → Point may be on water or adjustment failed\n\n";
        }
        
    } catch (\Exception $e) {
        echo "   ✗ Error generating route: " . $e->getMessage() . "\n";
        echo "   → File: " . $e->getFile() . ":" . $e->getLine() . "\n\n";
        $allGood = false;
    }
} else {
    echo "5. Skipping route generation test (prerequisites not met)\n\n";
}

// Summary
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
if ($allGood) {
    echo "✓ All checks PASSED - Sea route generator is ready!\n";
    echo "\nTest the endpoint:\n";
    echo "http://localhost:8000/sea-route?fromLat=35.6762&fromLng=139.6503&toLat=25.276987&toLng=55.296249\n";
} else {
    echo "✗ Some checks FAILED - Please fix the issues above\n";
    echo "\nCommon fixes:\n";
    echo "1. composer require phayes/geophp league/geotools\n";
    echo "2. php scripts/download-land-polygons.php\n";
    echo "3. php artisan cache:clear\n";
}
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

exit($allGood ? 0 : 1);

