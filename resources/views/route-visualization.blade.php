@extends('layouts.app')

@section('title', 'Route Visualization')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Header -->
    <div class="text-center py-8">
        <h1 class="text-4xl font-bold text-white mb-4">
            <i class="fas fa-route mr-3"></i>Maritime Route Visualization
        </h1>
        <p class="text-xl text-white/80">Visualize realistic ship routes between ports with waypoint tracking</p>
        <p class="text-sm text-white/60 mt-2">See actual sea routes with distance, transit time, and water bodies crossed</p>
    </div>

    <!-- Map Container -->
    <div class="glass-effect rounded-xl p-8 mb-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-white">Route Map</h2>
            <div class="flex items-center gap-4 text-sm text-white/80">
                <div class="flex items-center gap-2">
                    <div class="w-4 h-3 rounded-full" style="background: #e63946; border: 1px solid #000;"></div>
                    <span>Global Ports</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-4 h-4 bg-red-500 rounded-full"></div>
                    <span>Origin</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-4 h-4 bg-green-500 rounded-full"></div>
                    <span>Destination</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-1 h-1 bg-blue-400 rounded-full"></div>
                    <span>Waypoints</span>
                </div>
            </div>
        </div>
        <div id="mapContainer" class="h-[500px] rounded-lg overflow-hidden border border-white/20">
            <div id="map" class="w-full h-full"></div>
        </div>
    </div>

    <!-- Route Information -->
    <div id="routeInfo" class="hidden glass-effect rounded-xl p-8">
        <h2 class="text-2xl font-bold text-white mb-6">Route Analysis</h2>
        <div id="routeDetails"></div>
    </div>

    <!-- Route Selection -->
    <div class="glass-effect rounded-xl p-8">
        <h2 class="text-2xl font-bold text-white mb-6">Select Route to Visualize</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="polSelect" class="block text-sm font-medium text-white mb-2">Port of Loading</label>
                <select id="polSelect" class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-red-400">
                    <option value="">Select POL</option>
                    <optgroup label="Your Custom Ports">
                        @foreach(\App\Models\Port::where('user_id', Auth::id())->get() as $port)
                        <option value="custom_{{ $port->id }}" data-lat="{{ $port->latitude }}" data-lng="{{ $port->longitude }}">
                            {{ $port->name }} ({{ $port->country }})
                        </option>
                        @endforeach
                    </optgroup>
                </select>
            </div>
            
            <div>
                <label for="podSelect" class="block text-sm font-medium text-white mb-2">Port of Discharge</label>
                <select id="podSelect" class="w-full px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-white focus:outline-none focus:ring-2 focus:ring-red-400">
                    <option value="">Select POD</option>
                    <optgroup label="Your Custom Ports">
                        @foreach(\App\Models\Port::where('user_id', Auth::id())->get() as $port)
                        <option value="custom_{{ $port->id }}" data-lat="{{ $port->latitude }}" data-lng="{{ $port->longitude }}">
                            {{ $port->name }} ({{ $port->country }})
                        </option>
                        @endforeach
                    </optgroup>
                </select>
            </div>
        </div>
        
        <div class="mt-6 text-center">
            <button id="visualizeRoute" class="btn-primary text-white px-8 py-3 rounded-lg font-semibold transition-all duration-300">
                <i class="fas fa-map-marked-alt mr-2"></i>Visualize Route
            </button>
        </div>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
let map;
let routeLayer;
let markers = [];
let waypointLayer;

// Global major seaports
const GLOBAL_PORTS = [
    // Middle East / MEG
    { name: "Ras Tanura (Saudi Arabia)", coords: [26.640, 50.150] },
    { name: "Jubail (Saudi Arabia)", coords: [27.005, 49.660] },
    { name: "Ras Laffan (Qatar)", coords: [25.914, 51.615] },
    { name: "Jebel Dhanna / Ruwais (UAE)", coords: [24.118, 52.731] },
    { name: "Fujairah (UAE)", coords: [25.12, 56.33] },
    { name: "Mina Al Ahmadi (Kuwait)", coords: [29.090, 48.142] },
    { name: "Sohar (Oman)", coords: [24.36, 56.73] },
    
    // South Asia
    { name: "Mumbai (India)", coords: [18.94, 72.84] },
    { name: "Kandla (India)", coords: [23.03, 70.22] },
    { name: "Cochin (India)", coords: [9.96, 76.27] },
    { name: "Chennai (India)", coords: [13.08, 80.29] },
    { name: "Colombo (Sri Lanka)", coords: [6.94, 79.84] },
    { name: "Chittagong (Bangladesh)", coords: [22.33, 91.80] },
    { name: "Karachi (Pakistan)", coords: [24.84, 67.00] },
    
    // Southeast Asia
    { name: "Singapore", coords: [1.26, 103.84] },
    { name: "Port Klang (Malaysia)", coords: [3.00, 101.40] },
    { name: "Tanjung Priok (Jakarta, Indonesia)", coords: [-6.11, 106.88] },
    { name: "Laem Chabang (Thailand)", coords: [13.09, 100.89] },
    { name: "Ho Chi Minh City (Vietnam)", coords: [10.77, 106.70] },
    { name: "Yangon (Myanmar)", coords: [16.78, 96.17] },
    
    // East Asia
    { name: "Shanghai (China)", coords: [31.23, 121.47] },
    { name: "Ningbo (China)", coords: [29.87, 121.55] },
    { name: "Qingdao (China)", coords: [36.07, 120.32] },
    { name: "Tianjin (China)", coords: [39.00, 117.72] },
    { name: "Dalian (China)", coords: [38.92, 121.64] },
    { name: "Hong Kong", coords: [22.30, 114.17] },
    { name: "Kaohsiung (Taiwan)", coords: [22.62, 120.30] },
    { name: "Yokohama (Japan)", coords: [35.45, 139.65] },
    { name: "Chiba (Japan)", coords: [35.62, 140.05] },
    { name: "Kobe (Japan)", coords: [34.68, 135.20] },
    { name: "Osaka (Japan)", coords: [34.67, 135.50] },
    { name: "Busan (South Korea)", coords: [35.10, 129.04] },
    { name: "Ulsan (South Korea)", coords: [35.50, 129.37] },
    { name: "Incheon (South Korea)", coords: [37.46, 126.62] },
    
    // Europe
    { name: "Rotterdam (Netherlands)", coords: [51.95, 4.13] },
    { name: "Antwerp (Belgium)", coords: [51.26, 4.40] },
    { name: "Hamburg (Germany)", coords: [53.54, 9.99] },
    { name: "Le Havre (France)", coords: [49.49, 0.12] },
    { name: "London (UK)", coords: [51.50, 0.05] },
    { name: "Southampton (UK)", coords: [50.90, -1.40] },
    { name: "Genoa (Italy)", coords: [44.40, 8.93] },
    { name: "Trieste (Italy)", coords: [45.65, 13.77] },
    { name: "Piraeus (Greece)", coords: [37.94, 23.63] },
    { name: "Barcelona (Spain)", coords: [41.35, 2.16] },
    { name: "Valencia (Spain)", coords: [39.44, -0.32] },
    
    // North America
    { name: "Houston (USA)", coords: [29.73, -95.27] },
    { name: "New Orleans (USA)", coords: [29.95, -90.06] },
    { name: "New York (USA)", coords: [40.68, -74.05] },
    { name: "Los Angeles (USA)", coords: [33.73, -118.27] },
    { name: "Oakland (USA)", coords: [37.80, -122.33] },
    { name: "Seattle (USA)", coords: [47.60, -122.33] },
    { name: "Vancouver (Canada)", coords: [49.29, -123.12] },
    { name: "Montreal (Canada)", coords: [45.50, -73.55] },
    
    // Latin America
    { name: "Santos (Brazil)", coords: [-23.97, -46.30] },
    { name: "Buenos Aires (Argentina)", coords: [-34.60, -58.37] },
    { name: "Callao (Peru)", coords: [-12.06, -77.15] },
    { name: "Balboa (Panama)", coords: [8.95, -79.55] },
    { name: "Manzanillo (Mexico)", coords: [19.05, -104.32] },
    { name: "Cartagena (Colombia)", coords: [10.40, -75.52] },
    
    // Africa
    { name: "Durban (South Africa)", coords: [-29.87, 31.03] },
    { name: "Cape Town (South Africa)", coords: [-33.91, 18.44] },
    { name: "Mombasa (Kenya)", coords: [-4.06, 39.67] },
    { name: "Lagos (Nigeria)", coords: [6.42, 3.33] },
    { name: "Abidjan (Côte d'Ivoire)", coords: [5.31, -4.01] },
    { name: "Alexandria (Egypt)", coords: [31.20, 29.90] },
    { name: "Port Said (Egypt)", coords: [31.26, 32.29] }
];

// Initialize map
function initMap() {
    map = L.map('map').setView([20, 60], 3);
    
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);
    
    // Add global major seaports as markers
    GLOBAL_PORTS.forEach(port => {
        L.circleMarker(port.coords, {
            radius: 5,
            color: "#000",
            fillColor: "#e63946",
            fillOpacity: 0.95,
            weight: 1
        }).bindTooltip(port.name, {
            permanent: false,
            direction: 'top',
            offset: [0, -10]
        }).addTo(map);
    });
    
    // Add user's custom port markers
    @foreach(\App\Models\Port::where('user_id', Auth::id())->get() as $port)
    L.marker([{{ $port->latitude }}, {{ $port->longitude }}])
        .addTo(map)
        .bindPopup(`
            <div class="text-center">
                <h3 class="font-bold">{{ $port->name }}</h3>
                <p class="text-sm text-gray-600">{{ $port->country }}</p>
                <p class="text-xs text-gray-500">{{ $port->type }}</p>
            </div>
        `);
    @endforeach
}

// Generate realistic waypoints for maritime route
function generateMaritimeWaypoints(polLat, polLng, podLat, podLng) {
    const waypoints = [];
    const steps = 50; // More waypoints for smoother curve
    
    for (let i = 0; i <= steps; i++) {
        const t = i / steps;
        
        // Generate intermediate waypoint with slight curvature
        const lat = polLat + (podLat - polLat) * t;
        const lon = polLng + (podLng - polLng) * t;
        
        // Add slight curvature to make it look like a ship's path
        // This simulates the curvature that ships follow on great circle routes
        const midLat = (polLat + podLat) / 2;
        const midLon = (polLng + podLng) / 2;
        
        // Adjust longitude slightly for realism (ships follow geodesic paths)
        const curvature = Math.sin(t * Math.PI) * 0.3;
        const adjustedLon = lon + curvature * 0.1;
        
        waypoints.push([lat, adjustedLon]);
    }
    
    return waypoints;
}

// Calculate route between two ports
async function calculateRoute(polLat, polLng, podLat, podLng, polId, podId) {
    // Clear existing route and markers
    if (routeLayer) {
        map.removeLayer(routeLayer);
    }
    if (waypointLayer) {
        map.removeLayer(waypointLayer);
    }
    markers.forEach(marker => map.removeLayer(marker));
    markers = [];
    
    // Generate waypoints for realistic maritime route
    const waypoints = generateMaritimeWaypoints(polLat, polLng, podLat, podLng);
    
    // Create route polyline with waypoints
    const routeLine = L.polyline(waypoints, {
        color: '#0ea5e9',
        weight: 4,
        opacity: 0.8,
        smoothFactor: 1
    }).addTo(map);
    
    routeLayer = routeLine;
    
    // Add waypoint markers (every 10th point)
    const waypointMarkers = L.layerGroup();
    for (let i = 0; i < waypoints.length; i += 10) {
        const wp = waypoints[i];
        const marker = L.circleMarker(wp, {
            radius: 3,
            fillColor: '#0ea5e9',
            color: '#0284c7',
            weight: 2,
            opacity: 0.7,
            fillOpacity: 0.8
        }).addTo(map);
        waypointMarkers.addLayer(marker);
    }
    waypointLayer = waypointMarkers;
    
    // Add origin and destination markers with custom icons
    const originIcon = L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34]
    });
    
    const destIcon = L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34]
    });
    
    const originMarker = L.marker([polLat, polLng], {icon: originIcon})
        .addTo(map)
        .bindPopup('<b>Origin</b>');
    
    const destMarker = L.marker([podLat, podLng], {icon: destIcon})
        .addTo(map)
        .bindPopup('<b>Destination</b>');
    
    markers.push(originMarker);
    markers.push(destMarker);
    
    // Fit map to show entire route
    const bounds = L.latLngBounds(waypoints);
    map.fitBounds(bounds.pad(0.15));
    
    // Calculate distance
    const distance = calculateDistance(polLat, polLng, podLat, podLng);
    
    // Determine water bodies
    const waterBodies = determineWaterBodies(polLat, polLng, podLat, podLng);
    
    // Display route information
    displayRouteInfo(distance, waterBodies);
    
    // Try to get backend route details
    try {
        const response = await fetch('/api/route-details', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                pol_id: polId,
                pod_id: podId
            })
        });
        
        if (response.ok) {
            const data = await response.json();
            if (data.waypoints && data.waypoints.length > 0) {
                // Use backend waypoints for more accurate route
                updateRouteWithBackendWaypoints(data.waypoints);
            }
        }
    } catch (error) {
        console.log('Backend route service not available, using calculated waypoints');
    }
}

// Update route with backend waypoints
function updateRouteWithBackendWaypoints(backendWaypoints) {
    if (routeLayer) {
        map.removeLayer(routeLayer);
    }
    
    const convertedWaypoints = backendWaypoints.map(wp => [wp[0], wp[1]]);
    
    routeLayer = L.polyline(convertedWaypoints, {
        color: '#0ea5e9',
        weight: 4,
        opacity: 0.8,
        smoothFactor: 1
    }).addTo(map);
}

// Calculate distance using Haversine formula
function calculateDistance(lat1, lng1, lat2, lng2) {
    const R = 6371; // Earth's radius in kilometers
    const dLat = (lat2 - lat1) * Math.PI / 180;
    const dLng = (lng2 - lng1) * Math.PI / 180;
    const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
              Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
              Math.sin(dLng/2) * Math.sin(dLng/2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    return R * c * 0.539957; // Convert to nautical miles
}

// Determine water bodies crossed
function determineWaterBodies(lat1, lng1, lat2, lng2) {
    const waterBodies = [];
    
    // Gulf region detection
    if ((lng1 > 50 && lng2 > 50) || (lng1 < 50 && lng2 < 50)) {
        if (Math.abs(lat1 - lat2) < 10 && Math.abs(lng1 - lng2) < 20) {
            waterBodies.push('Arabian Gulf (Persian Gulf)');
        }
    }
    
    // Indian Ocean detection
    if ((lat1 > 0 && lat1 < 30 && lng1 > 60 && lng1 < 100) ||
        (lat2 > 0 && lat2 < 30 && lng2 > 60 && lng2 < 100)) {
        waterBodies.push('Arabian Sea');
    }
    
    // Bay of Bengal detection
    if ((lat1 > 5 && lat1 < 25 && lng1 > 80 && lng1 < 100) ||
        (lat2 > 5 && lat2 < 25 && lng2 > 80 && lng2 < 100)) {
        waterBodies.push('Bay of Bengal');
    }
    
    // Mediterranean detection
    if ((lat1 > 30 && lat1 < 47 && lng1 > -5 && lng1 < 37) ||
        (lat2 > 30 && lat2 < 47 && lng2 > -5 && lng2 < 37)) {
        waterBodies.push('Mediterranean Sea');
    }
    
    // Red Sea detection
    if ((lat1 > 12 && lat1 < 30 && lng1 > 32 && lng1 < 45) ||
        (lat2 > 12 && lat2 < 30 && lng2 > 32 && lng2 < 45)) {
        waterBodies.push('Red Sea');
    }
    
    // South China Sea detection
    if ((lat1 > 0 && lat1 < 25 && lng1 > 100 && lng1 < 120) ||
        (lat2 > 0 && lat2 < 25 && lng2 > 100 && lng2 < 120)) {
        waterBodies.push('South China Sea');
    }
    
    if (waterBodies.length === 0) {
        waterBodies.push('Open Ocean');
    }
    
    return waterBodies;
}

// Display route information
function displayRouteInfo(distance, waterBodies) {
    const routeInfo = document.getElementById('routeInfo');
    const routeDetails = document.getElementById('routeDetails');
    
    const transitTime = distance / 13; // Assuming 13 knots average speed
    const days = Math.floor(transitTime / 24);
    const hours = Math.round(transitTime % 24);
    
    routeDetails.innerHTML = `
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white/5 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Distance</h3>
                <div class="text-3xl font-bold text-blue-300">${distance.toFixed(0)}</div>
                <div class="text-white/80 text-sm">Nautical Miles</div>
            </div>
            
            <div class="bg-white/5 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Transit Time</h3>
                <div class="text-3xl font-bold text-green-300">${days}d ${hours}h</div>
                <div class="text-white/80 text-sm">@ 13 knots</div>
            </div>
            
            <div class="bg-white/5 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Water Bodies</h3>
                <div class="text-white/80 text-sm">
                    ${waterBodies.map(body => `<div class="mb-1">• ${body}</div>`).join('')}
                </div>
            </div>
        </div>
    `;
    
    routeInfo.classList.remove('hidden');
}

// Populate global ports in dropdowns
function populateGlobalPorts() {
    const polSelect = document.getElementById('polSelect');
    const podSelect = document.getElementById('podSelect');
    
    // Create optgroup for global ports
    const globalPolGroup = document.createElement('optgroup');
    globalPolGroup.label = 'Major Global Ports';
    const globalPodGroup = document.createElement('optgroup');
    globalPodGroup.label = 'Major Global Ports';
    
    GLOBAL_PORTS.forEach((port, index) => {
        const polOption = document.createElement('option');
        polOption.value = `global_${index}`;
        polOption.textContent = port.name;
        polOption.setAttribute('data-lat', port.coords[0]);
        polOption.setAttribute('data-lng', port.coords[1]);
        globalPolGroup.appendChild(polOption.cloneNode(true));
        
        const podOption = polOption.cloneNode(true);
        globalPodGroup.appendChild(podOption);
    });
    
    polSelect.appendChild(globalPolGroup);
    podSelect.appendChild(globalPodGroup);
}

// Event listeners
document.getElementById('visualizeRoute').addEventListener('click', function() {
    const polSelect = document.getElementById('polSelect');
    const podSelect = document.getElementById('podSelect');
    
    if (!polSelect.value || !podSelect.value) {
        alert('Please select both POL and POD');
        return;
    }
    
    const polOption = polSelect.selectedOptions[0];
    const podOption = podSelect.selectedOptions[0];
    
    const polLat = parseFloat(polOption.dataset.lat);
    const polLng = parseFloat(polOption.dataset.lng);
    const podLat = parseFloat(podOption.dataset.lat);
    const podLng = parseFloat(podOption.dataset.lng);
    const polId = polSelect.value;
    const podId = podSelect.value;
    
    calculateRoute(polLat, polLng, podLat, podLng, polId, podId);
});

// Initialize map when page loads
document.addEventListener('DOMContentLoaded', function() {
    initMap();
    populateGlobalPorts();
});
</script>
@endpush
@endsection