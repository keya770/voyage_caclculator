# Maritime Route Generation System - Implementation Guide

## Overview

This system generates maritime-only routes between two ports using great-circle interpolation and land polygon avoidance. Routes are returned as GeoJSON LineStrings ready for Leaflet.js visualization.

## Table of Contents

1. [Installation](#installation)
2. [Configuration](#configuration)
3. [API Endpoint](#api-endpoint)
4. [Usage Examples](#usage-examples)
5. [Testing](#testing)
6. [Performance & Caching](#performance--caching)
7. [Troubleshooting](#troubleshooting)

---

## Installation

### Step 1: Install Composer Dependencies

```bash
composer require brick/geo league/geotools
```

**Note:** The `brick/geo` library is optional but recommended for better geometry operations. The system works without it using built-in ray-casting algorithms.

### Step 2: Download Land Polygons

```bash
php scripts/download-land-polygons.php
```

This will:
- Create `storage/app/geo/` directory
- Download countries GeoJSON from DataHub (~50MB)
- Validate the GeoJSON structure
- Cache the polygons for 24 hours

**Alternative:** Manual download
1. Visit: https://datahub.io/core/geo-countries
2. Download `countries.geojson`
3. Save to: `storage/app/geo/land_polygons.geojson`

### Step 3: Clear Cache

```bash
php artisan cache:clear
```

---

## Configuration

### File Structure

```
app/
├── Helpers/
│   └── SeaRouteHelper.php          # Core route generation logic
├── Http/
│   └── Controllers/
│       └── SeaRouteController.php  # API endpoint controller
routes/
└── web.php                         # Route registration (already configured)
storage/
└── app/
    └── geo/
        └── land_polygons.geojson   # Land polygon data (download required)
```

### Environment Variables

No environment variables required. The system uses Laravel's default cache configuration.

### Cache Configuration

Land polygons are cached for 24 hours by default. To change:

Edit `app/Helpers/SeaRouteHelper.php`, line 301:
```php
Cache::put(self::CACHE_KEY_LAND_POLYGONS, $this->landPolygons, now()->addHours(24));
```

---

## API Endpoint

### Endpoint

```
GET /api/sea-route
```

### Query Parameters

| Parameter | Type | Required | Default | Description |
|-----------|------|----------|---------|-------------|
| `fromLat` | float | Yes | - | Starting latitude (-90 to 90) |
| `fromLng` | float | Yes | - | Starting longitude (-180 to 180) |
| `toLat` | float | Yes | - | Ending latitude (-90 to 90) |
| `toLng` | float | Yes | - | Ending longitude (-180 to 180) |
| `points` | int | No | 120 | Number of interpolated waypoints (10-500) |

### Response Format

**Success (200 OK):**
```json
{
    "type": "Feature",
    "geometry": {
        "type": "LineString",
        "coordinates": [
            [103.8198, 1.3521],
            [103.85, 1.38],
            ...
        ]
    },
    "properties": {
        "from": {
            "lat": 1.3521,
            "lng": 103.8198
        },
        "to": {
            "lat": 25.2048,
            "lng": 55.27
        },
        "points": 121,
        "adjusted_points": 5,
        "distance_nm": 3245.67,
        "warn": "land-mask-missing" // Only if land polygons not loaded
    }
}
```

**Error (422 Validation Error):**
```json
{
    "error": "Validation failed",
    "messages": {
        "fromLat": ["Starting latitude is required"],
        ...
    }
}
```

**Error (500 Server Error):**
```json
{
    "error": "Failed to generate route",
    "message": "Error details..."
}
```

### Coordinate Order

⚠️ **Important:** All coordinates are returned in GeoJSON format `[lng, lat]` (longitude first).

For Leaflet.js, convert to `[lat, lng]`:
```javascript
const latLngs = coordinates.map(coord => [coord[1], coord[0]]);
```

---

## Usage Examples

### JavaScript/Frontend (Leaflet.js)

```javascript
// Fetch maritime route
async function getSeaRoute(fromLat, fromLng, toLat, toLng) {
    const url = `/api/sea-route?fromLat=${fromLat}&fromLng=${fromLng}&toLat=${toLat}&toLng=${toLng}&points=120`;
    
    const response = await fetch(url);
    const routeData = await response.json();
    
    // Convert GeoJSON [lng, lat] to Leaflet [lat, lng]
    const latLngs = routeData.geometry.coordinates.map(coord => [coord[1], coord[0]]);
    
    // Create polyline
    const routeLine = L.polyline(latLngs, {
        color: '#10b981',
        weight: 4,
        opacity: 0.85
    }).addTo(map);
    
    map.fitBounds(routeLine.getBounds());
    
    return routeData;
}
```

### PHP (Laravel)

```php
use App\Helpers\SeaRouteHelper;

$helper = new SeaRouteHelper();

$route = $helper->generateMaritimeRoute(
    1.3521,   // fromLat
    103.8198, // fromLng
    25.2048,  // toLat
    55.27,    // toLng
    120       // points
);

// Access route data
$coordinates = $route['geometry']['coordinates']; // [lng, lat] pairs
$distance = $route['properties']['distance_nm'];
$adjustedPoints = $route['properties']['adjusted_points'];
```

### cURL

```bash
curl "http://localhost:8000/api/sea-route?fromLat=1.3521&fromLng=103.8198&toLat=25.2048&toLng=55.27&points=120"
```

---

## Testing

### Automated Test Suite

```bash
php tests/SeaRouteTest.php
```

This will test:
1. Singapore → Jebel Ali
2. Singapore → Port Said
3. Singapore → Mumbai

For each test, it validates:
- GeoJSON structure
- Coordinate format and bounds
- Land intersection detection
- Execution time

### Manual Testing with Artisan Tinker

```bash
php artisan tinker
```

```php
$helper = new App\Helpers\SeaRouteHelper();

// Test route
$route = $helper->generateMaritimeRoute(1.3521, 103.8198, 25.2048, 55.27);

// Check results
echo "Distance: " . $route['properties']['distance_nm'] . " NM\n";
echo "Points: " . $route['properties']['points'] . "\n";
echo "Adjusted: " . $route['properties']['adjusted_points'] . "\n";
echo "Coordinates: " . count($route['geometry']['coordinates']) . "\n";
```

### cURL Tests

See `tests/curl-tests.md` for detailed cURL test commands.

---

## Performance & Caching

### Land Polygon Caching

Land polygons are automatically cached in Laravel's cache system for 24 hours:
- Cache key: `sea_route_land_polygons`
- Cache duration: 24 hours
- Cache driver: Uses Laravel's default cache driver

### Performance Optimization

1. **Reduce Polygon Complexity**
   - Use simplified GeoJSON files (smaller file size)
   - The system automatically uses only exterior rings (ignores holes)

2. **Reduce Point Count**
   - Lower `points` parameter (minimum 10, default 120)
   - Fewer points = faster generation but less smooth routes

3. **Cache Configuration**
   - Use Redis or Memcached for better cache performance
   - Set `CACHE_DRIVER=redis` in `.env`

4. **Load Only Once**
   - Land polygons are loaded once per request
   - Subsequent route generations in same request reuse loaded polygons

### Memory Usage

- Land polygons: ~50-200MB depending on GeoJSON file
- Per route: ~1-5MB (depends on point count)
- Peak memory: ~250MB for typical requests

---

## Troubleshooting

### Issue: "Land polygons not loaded"

**Symptoms:**
- Response includes `"warn": "land-mask-missing"`
- Routes may cross land masses

**Solutions:**
1. Check file exists: `ls storage/app/geo/land_polygons.geojson`
2. Re-download: `php scripts/download-land-polygons.php`
3. Check file permissions: `chmod 644 storage/app/geo/land_polygons.geojson`
4. Clear cache: `php artisan cache:clear`

### Issue: Routes still cross land

**Symptoms:**
- `adjusted_points` is 0 but route visibly crosses land

**Solutions:**
1. Increase `points` parameter (more waypoints = better detection)
2. Check land polygon file quality (may need more detailed polygons)
3. Verify polygon coordinates are in correct format

### Issue: Slow route generation

**Symptoms:**
- Requests take >5 seconds

**Solutions:**
1. Reduce `points` parameter (try 50-60 instead of 120)
2. Use simplified land polygons (smaller file)
3. Enable Redis cache: `CACHE_DRIVER=redis`
4. Check server resources

### Issue: Invalid coordinates

**Symptoms:**
- Coordinates outside [-180, 180] or [-90, 90]

**Solutions:**
1. Verify input coordinates are valid
2. Check coordinate order (API expects lat/lng, returns lng/lat)
3. Review great circle calculation

### Issue: Package not found

**Symptoms:**
- `Class 'Brick\Geo\Point' not found`

**Solutions:**
1. Install package: `composer require brick/geo`
2. Or remove dependency check (system works without it)
3. Run: `composer dump-autoload`

---

## Algorithm Details

### Great Circle Interpolation

Uses spherical interpolation (spherical linear interpolation) for accurate maritime routes:

```php
// Angular distance calculation
$d = acos(
    sin($lat1Rad) * sin($lat2Rad) +
    cos($lat1Rad) * cos($lat2Rad) * cos($lon2Rad - $lon1Rad)
);

// Interpolate along great circle
for ($i = 0; $i <= $numPoints; $i++) {
    $f = $i / $numPoints;
    // ... spherical interpolation math
}
```

### Land Detection

Uses ray-casting algorithm (point-in-polygon):

```php
// Ray casting from point to infinity
$inside = false;
for ($i = 0; $i < count($polygon); $i++) {
    // Check intersection with polygon edges
    if (intersects) {
        $inside = !$inside;
    }
}
```

### Point Adjustment

Deterministic radial search algorithm:

1. Start with 5km offset
2. Try 8 directions (N, NE, E, SE, S, SW, W, NW)
3. Increase offset if no ocean found (5km, 10km, 15km, ...)
4. Maximum 20 attempts (up to 100km offset)
5. Returns first valid ocean point found

**Deterministic:** Same input always produces same output (no randomness).

---

## Alternative Approaches

### If `brick/geo` Not Available

The system automatically falls back to built-in ray-casting algorithm. No changes needed.

### If `league/geotools` Not Available

Great circle calculation uses built-in PHP math functions. No external library required.

### Simplified Land Polygons

For faster performance, use simplified GeoJSON:
- Natural Earth simplified: ~10MB
- DataHub countries: ~50MB
- Full detailed world: ~200MB

---

## Safety & Fallbacks

### Land Mask Missing

If land polygons file is missing or invalid:
- System returns great circle route without land avoidance
- Response includes `"warn": "land-mask-missing"`
- Frontend can detect and show warning to user

### Adjustment Failure

If point cannot be adjusted to ocean:
- Original point is used (may be on land)
- Warning logged: `Could not adjust point to ocean`
- Route continues with potentially invalid points

### Edge Cases Handled

- Points very close together (< 0.0001 radians)
- Longitude wrapping (-180/180)
- Invalid input coordinates
- Empty or corrupted GeoJSON files

---

## Summary Checklist

✅ **Completed Steps:**

1. ✅ Created `SeaRouteHelper.php` with great circle interpolation
2. ✅ Implemented land polygon detection using ray-casting
3. ✅ Added point adjustment algorithm (deterministic radial search)
4. ✅ Created `SeaRouteController.php` with validation
5. ✅ Registered API route in `routes/web.php`
6. ✅ Updated `composer.json` with dependencies
7. ✅ Created download script for land polygons
8. ✅ Created automated test suite
9. ✅ Created frontend integration example
10. ✅ Created cURL test commands
11. ✅ Added comprehensive documentation

**Manual Steps Required:**

1. Run: `composer install` (to install brick/geo and league/geotools)
2. Run: `php scripts/download-land-polygons.php` (download land polygons)
3. Run: `php artisan cache:clear` (clear cache)
4. Test: `php tests/SeaRouteTest.php` (verify everything works)

**Optional Steps:**

1. Configure Redis cache for better performance
2. Use simplified land polygons if file size is concern
3. Adjust cache duration in `SeaRouteHelper.php` if needed

---

## Support

For issues or questions:
1. Check logs: `storage/logs/laravel.log`
2. Enable debug mode: `APP_DEBUG=true` in `.env`
3. Review test output: `php tests/SeaRouteTest.php`

---

**Implementation Date:** 2024
**Laravel Version:** 10.x
**PHP Version:** 8.1+

