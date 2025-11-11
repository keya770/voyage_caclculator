# Maritime Route Generation - Complete Setup Guide

## ✅ Step-by-Step Installation

### Step 1: Install Composer Dependencies

```bash
composer require phayes/geophp league/geotools
```

**Expected Output:**
```
Package operations: 2 installs, 0 updates, 0 removals
  - Installing phayes/geophp (1.4.x)
  - Installing league/geotools (1.0.x)
```

### Step 2: Download Land Polygons GeoJSON

**Option A: Using PHP Script (Recommended)**
```bash
php scripts/download-land-polygons.php
```

**Option B: Using cURL (Linux/Mac)**
```bash
mkdir -p storage/app/geo
curl -o storage/app/geo/land_polygons.geojson https://datahub.io/core/geo-countries/r/countries.geojson
```

**Option C: Using PowerShell (Windows)**
```powershell
New-Item -ItemType Directory -Force -Path storage\app\geo
Invoke-WebRequest -Uri "https://datahub.io/core/geo-countries/r/countries.geojson" -OutFile "storage\app\geo\land_polygons.geojson"
```

**Option D: Using Batch Script (Windows)**
```batch
scripts\download-land-polygons.bat
```

**Expected Result:**
- File: `storage/app/geo/land_polygons.geojson`
- Size: ~50-60 MB
- Contains: GeoJSON FeatureCollection with country polygons

### Step 3: Clear Cache

```bash
php artisan cache:clear
```

### Step 4: Verify Installation

**Test Route Generation:**
```bash
php artisan tinker
```

Then run:
```php
$helper = new App\Helpers\SeaRouteHelper();
$route = $helper->generateMaritimeRoute(1.3521, 103.8198, 25.2048, 55.27, 120);
echo "Points: " . count($route['geometry']['coordinates']) . "\n";
echo "Adjusted: " . $route['properties']['adjusted_points'] . "\n";
echo "Distance: " . $route['properties']['distance_nm'] . " NM\n";
```

**Expected Output:**
```
Points: 121
Adjusted: [number of adjusted points]
Distance: [distance in nautical miles]
```

## 🧪 Testing the API Endpoint

### Test 1: Singapore → Jebel Ali (Basic Test)

```bash
curl "http://localhost:8000/api/sea-route?fromLat=1.3521&fromLng=103.8198&toLat=25.2048&toLng=55.27&points=120"
```

**Expected Response:**
```json
{
    "type": "Feature",
    "geometry": {
        "type": "LineString",
        "coordinates": [[103.8198, 1.3521], ...]
    },
    "properties": {
        "from": {"lat": 1.3521, "lng": 103.8198},
        "to": {"lat": 25.2048, "lng": 55.27},
        "points": 121,
        "adjusted_points": [number],
        "distance_nm": [distance],
        "color": "#10b981"
    }
}
```

### Test 2: Singapore → Port Said

```bash
curl "http://localhost:8000/api/sea-route?fromLat=1.3521&fromLng=103.8198&toLat=31.2653&toLng=32.3019&points=120"
```

### Test 3: Singapore → Mumbai

```bash
curl "http://localhost:8000/api/sea-route?fromLat=1.3521&fromLng=103.8198&toLat=18.9398&toLng=72.8355&points=120"
```

## 🔧 Troubleshooting

### Issue: "Class 'geoPHP' not found"

**Solution:**
```bash
composer require phayes/geophp
composer dump-autoload
```

### Issue: "Land polygon file not found"

**Solution:**
1. Check file exists: `ls storage/app/geo/land_polygons.geojson`
2. Re-download: `php scripts/download-land-polygons.php`
3. Check permissions: `chmod 644 storage/app/geo/land_polygons.geojson`

### Issue: Routes still cross land

**Possible Causes:**
1. Land polygons not loaded (check logs)
2. Increase `points` parameter (try 200)
3. Increase `radius` in `nudgeIfOnLand` method (try 0.3 or 0.4)

### Issue: Slow route generation

**Solutions:**
1. Reduce `points` parameter (try 60-80)
2. Use Redis cache: `CACHE_DRIVER=redis` in `.env`
3. Use simplified land polygons (smaller file)

### Issue: Memory limit exceeded

**Solution:**
Increase PHP memory limit in `php.ini`:
```ini
memory_limit = 512M
```

Or in `.htaccess`:
```apache
php_value memory_limit 512M
```

## 📊 Performance Tips

1. **Reduce Point Count**: Lower `points` parameter for faster generation
2. **Use Cache**: Land polygons are cached for 24 hours
3. **Redis Cache**: Use Redis for better performance
4. **Simplified Polygons**: Use smaller GeoJSON files if needed

## ✅ Verification Checklist

- [ ] `composer require phayes/geophp league/geotools` executed successfully
- [ ] `storage/app/geo/land_polygons.geojson` file exists (~50MB)
- [ ] `php artisan cache:clear` executed
- [ ] API endpoint `/api/sea-route` responds with GeoJSON
- [ ] Routes avoid land (check `adjusted_points` > 0)
- [ ] Frontend map displays green sea routes

## 🎯 Quick Test Command

```bash
# Test complete workflow
php scripts/download-land-polygons.php && \
php artisan cache:clear && \
curl "http://localhost:8000/api/sea-route?fromLat=1.3521&fromLng=103.8198&toLat=25.2048&toLng=55.27" | jq '.properties'
```

**Expected Output:**
```json
{
  "from": {"lat": 1.3521, "lng": 103.8198},
  "to": {"lat": 25.2048, "lng": 55.27},
  "points": 121,
  "adjusted_points": [number],
  "distance_nm": [distance],
  "color": "#10b981"
}
```

## 🚀 Ready to Use!

Once all steps are completed, your maritime route generation system is ready. Routes will automatically avoid land and follow sea-only paths.

For any issues, check `storage/logs/laravel.log` for detailed error messages.

