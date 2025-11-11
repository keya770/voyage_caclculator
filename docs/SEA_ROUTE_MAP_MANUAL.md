# 🌊 Sea Route Map - Manual Routes Documentation

## Overview

This is a **separate, standalone** sea route visualization system that uses **manually prepared coordinates** instead of API-based route generation. It's completely independent from the freight rate form and API-based sea route system.

## Files Created

### 1. **View File** - `resources/views/sea-route-map.blade.php`
   - Laravel Blade template for the sea route map page
   - Uses Leaflet.js for map visualization
   - Displays predefined routes with interactive selection

### 2. **Standalone PHP File** - `views/sea-route-map.php`
   - Standalone PHP file (no Laravel required)
   - Can be accessed directly: `http://localhost/voyage_caclculator/views/sea-route-map.php`
   - Same functionality as Blade version

### 3. **Data File** - `data/sea-routes.php`
   - Contains all manually prepared sea route coordinates
   - Format: `[lat, lng]` for Leaflet.js
   - Easy to add/edit routes

### 4. **Controller** - `app/Http/Controllers/SeaRouteMapController.php`
   - Laravel controller for route management
   - Provides API endpoints for routes

### 5. **Routes** - Added to `routes/web.php`
   - `/sea-route-map` - Main page
   - `/api/sea-routes` - Get all routes
   - `/api/sea-routes/{routeId}` - Get specific route

## Access URLs

### Laravel Route (Recommended)
```
http://localhost/voyage_caclculator/sea-route-map
```

### Standalone PHP File
```
http://localhost/voyage_caclculator/views/sea-route-map.php
```

## How to Add New Routes

### Option 1: Edit Data File
Edit `data/sea-routes.php`:

```php
'your-route-id' => [
    'name' => 'Port A → Port B',
    'from' => 'Port A, Country',
    'to' => 'Port B, Country',
    'coordinates' => [
        [lat1, lng1],  // Origin
        [lat2, lng2],  // Waypoint 1
        [lat3, lng3],  // Waypoint 2
        [lat4, lng4]   // Destination
    ],
    'distance' => '~X,XXX NM',
    'transit_time' => 'X-Y days',
    'waypoints' => 4
],
```

### Option 2: Add to JavaScript (Standalone)
Edit `views/sea-route-map.php` and add to `seaRoutes` object:

```javascript
'your-route-id': {
    name: 'Port A → Port B',
    from: 'Port A, Country',
    to: 'Port B, Country',
    coordinates: [
        [lat1, lng1],
        [lat2, lng2],
        [lat3, lng3],
        [lat4, lng4]
    ],
    distance: '~X,XXX NM',
    transitTime: 'X-Y days'
}
```

## How to Prepare Coordinates

### Method 1: Manual Research
1. Use marine route maps (MarineTraffic, OpenSeaMap)
2. Identify waypoints that keep route in ocean
3. Get coordinates for each waypoint
4. Format as `[latitude, longitude]`

### Method 2: Use Existing Routes
1. Look at commercial shipping routes
2. Use port-to-port direct routes
3. Add waypoints to avoid land masses

### Method 3: Great Circle + Manual Adjustment
1. Calculate great circle route between ports
2. Identify points that cross land
3. Manually adjust those points to ocean areas

## Coordinate Format

**Important:** Coordinates must be in `[latitude, longitude]` format for Leaflet.js

- ✅ Correct: `[6.9271, 79.8612]` (lat, lng)
- ❌ Wrong: `[79.8612, 6.9271]` (lng, lat)

## Features

### ✅ Interactive Map
- Click route buttons to view different routes
- Automatic map bounds fitting
- Custom markers for origin/destination

### ✅ Route Information
- Displays route name, ports, distance, transit time
- Shows number of waypoints
- Updates dynamically when route changes

### ✅ Visual Elements
- **Blue dashed line** = Sea route
- **Green marker** = Origin port
- **Red marker** = Destination port

## Predefined Routes

Currently includes 7 routes:

1. **Colombo → Hong Kong** (~2,100 NM, 7-8 days)
2. **Singapore → Dubai** (~3,200 NM, 10-12 days)
3. **Tokyo → Los Angeles** (~4,800 NM, 14-16 days)
4. **Rotterdam → Shanghai** (~11,000 NM, 30-35 days)
5. **New York → Hamburg** (~3,400 NM, 10-12 days)
6. **Hong Kong → Singapore** (~1,400 NM, 4-5 days)
7. **Mumbai → Dubai** (~1,200 NM, 3-4 days)

## Database Integration (Optional)

If you want to store routes in database:

### Migration
```php
Schema::create('sea_routes', function (Blueprint $table) {
    $table->id();
    $table->string('route_id')->unique();
    $table->string('name');
    $table->string('from_port');
    $table->string('to_port');
    $table->json('coordinates');
    $table->string('distance');
    $table->string('transit_time');
    $table->integer('waypoints');
    $table->timestamps();
});
```

### Controller Update
```php
public function index()
{
    $routes = SeaRoute::all()->keyBy('route_id');
    return view('sea-route-map', ['seaRoutes' => $routes]);
}
```

## Advantages of Manual Routes

1. ✅ **No API dependencies** - Works offline
2. ✅ **Fast loading** - No API calls needed
3. ✅ **Full control** - You decide exact route paths
4. ✅ **Cost-free** - No API usage costs
5. ✅ **Reliable** - Always available, no external service failures

## Disadvantages

1. ❌ **Manual work** - Need to prepare coordinates yourself
2. ❌ **Limited routes** - Only predefined routes available
3. ❌ **Static** - Routes don't adapt to conditions
4. ❌ **Maintenance** - Need to update routes manually

## Best Practices

1. **Research Routes:** Use actual shipping lane data
2. **Verify Coordinates:** Ensure waypoints are in ocean
3. **Add Enough Waypoints:** More waypoints = smoother route
4. **Test Routes:** Visualize on map before adding
5. **Document Sources:** Note where route data came from

## Troubleshooting

### Map not showing
- Check Leaflet.js CDN is loading
- Verify map container has height set

### Routes not displaying
- Check coordinate format: `[lat, lng]` not `[lng, lat]`
- Verify coordinates are valid numbers

### Routes cross land
- Adjust waypoints manually
- Use marine route maps to find ocean paths
- Add more waypoints to avoid land masses

## Related Files

- `views/freight-rate-form.php` - API-based route system (different)
- `app/Helpers/SeaRouteHelper.php` - Automated route generation
- `app/Http/Controllers/SeaRouteController.php` - API route controller

## Summary

This is a **separate, manual route system** designed for:
- Predefined routes between major ports
- No external API dependencies
- Fast, reliable visualization
- Easy route management

Perfect for showcasing common shipping routes or when you want full control over route paths!

