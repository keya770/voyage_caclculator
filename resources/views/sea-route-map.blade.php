<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sea Route Map - Manual Routes</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        #map { 
            height: 600px; 
            width: 100%; 
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .route-card {
            transition: all 0.3s ease;
        }
        .route-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen py-8">
        <div class="container mx-auto px-4">
            <!-- Header -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">🌊 Sea Route Visualization</h1>
                <p class="text-gray-600">View predefined maritime routes between major ports</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Route Selection Panel -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-4">Select Route</h2>
                        
                        <div class="space-y-3" id="routeList">
                            <!-- Routes will be loaded here dynamically -->
                        </div>

                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <h3 class="text-sm font-semibold text-gray-700 mb-2">Route Info</h3>
                            <div id="routeInfo" class="text-sm text-gray-600">
                                <p>Select a route to view details</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Map Container -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow-md p-6">
                        <div id="map"></div>
                        <div id="mapLegend" class="mt-4 flex flex-wrap gap-4 text-sm text-gray-600">
                            <div class="flex items-center gap-2">
                                <div class="w-4 h-4 bg-blue-500 border-2 border-blue-700"></div>
                                <span>Sea Route</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-4 h-4 bg-green-500 rounded-full"></div>
                                <span>Origin Port</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="w-4 h-4 bg-red-500 rounded-full"></div>
                                <span>Destination Port</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Initialize map
        var map = L.map('map').setView([10, 90], 4);

        // Add base layer (OpenStreetMap)
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 18
        }).addTo(map);

        // Predefined sea routes (manually prepared coordinates)
        // Format: [lat, lng] for Leaflet
        const seaRoutes = {
            'colombo-hongkong': {
                name: 'Colombo → Hong Kong',
                from: 'Colombo, Sri Lanka',
                to: 'Hong Kong',
                coordinates: [
                    [6.9271, 79.8612],   // Colombo
                    [8.0, 85.0],         // Bay of Bengal
                    [10.0, 95.0],        // Andaman Sea
                    [10.5, 100.0],       // Near Thailand coast
                    [14.0, 110.0],       // South China Sea
                    [22.3964, 114.1095]  // Hong Kong
                ],
                distance: '~2,100 NM',
                transitTime: '~7-8 days'
            },
            'singapore-dubai': {
                name: 'Singapore → Dubai',
                from: 'Singapore',
                to: 'Dubai, UAE',
                coordinates: [
                    [1.3521, 103.8198],  // Singapore
                    [2.0, 104.0],        // Strait of Malacca
                    [5.0, 100.0],        // Andaman Sea
                    [8.0, 95.0],         // Bay of Bengal
                    [12.0, 80.0],       // Indian Ocean
                    [18.0, 70.0],       // Arabian Sea
                    [25.2048, 55.27]    // Dubai
                ],
                distance: '~3,200 NM',
                transitTime: '~10-12 days'
            },
            'tokyo-losangeles': {
                name: 'Tokyo → Los Angeles',
                from: 'Tokyo, Japan',
                to: 'Los Angeles, USA',
                coordinates: [
                    [35.6762, 139.6503], // Tokyo
                    [35.0, 145.0],       // Pacific Ocean
                    [32.0, 160.0],       // Mid-Pacific
                    [30.0, 175.0],       // Pacific Ocean
                    [28.0, -170.0],     // Pacific Ocean
                    [32.0, -140.0],     // Pacific Ocean
                    [34.0522, -118.2437] // Los Angeles
                ],
                distance: '~4,800 NM',
                transitTime: '~14-16 days'
            },
            'rotterdam-shanghai': {
                name: 'Rotterdam → Shanghai',
                from: 'Rotterdam, Netherlands',
                to: 'Shanghai, China',
                coordinates: [
                    [51.9225, 4.4792],   // Rotterdam
                    [52.0, 5.0],         // North Sea
                    [50.0, 10.0],        // English Channel
                    [45.0, 20.0],        // Mediterranean
                    [35.0, 30.0],        // Eastern Mediterranean
                    [30.0, 35.0],        // Red Sea
                    [15.0, 50.0],        // Arabian Sea
                    [10.0, 80.0],        // Indian Ocean
                    [5.0, 100.0],        // Strait of Malacca
                    [31.2304, 121.4737]  // Shanghai
                ],
                distance: '~11,000 NM',
                transitTime: '~30-35 days'
            },
            'newyork-hamburg': {
                name: 'New York → Hamburg',
                from: 'New York, USA',
                to: 'Hamburg, Germany',
                coordinates: [
                    [40.7128, -74.0060], // New York
                    [41.0, -73.0],      // Atlantic Ocean
                    [42.0, -60.0],      // Mid-Atlantic
                    [45.0, -40.0],      // North Atlantic
                    [50.0, -20.0],     // North Atlantic
                    [53.5506, 9.9930]   // Hamburg
                ],
                distance: '~3,400 NM',
                transitTime: '~10-12 days'
            }
        };

        // Current route layer
        let currentRouteLayer = null;
        let currentMarkers = [];

        // Function to display route
        function displayRoute(routeId) {
            const route = seaRoutes[routeId];
            if (!route) return;

            // Remove previous route
            if (currentRouteLayer) {
                map.removeLayer(currentRouteLayer);
            }
            currentMarkers.forEach(marker => map.removeLayer(marker));
            currentMarkers = [];

            // Add polyline (sea route)
            const routeLine = L.polyline(route.coordinates, {
                color: '#3b82f6',
                weight: 4,
                opacity: 0.8,
                dashArray: '10, 6'
            }).addTo(map);
            currentRouteLayer = routeLine;

            // Add origin marker (green)
            const originMarker = L.marker(route.coordinates[0], {
                icon: L.divIcon({
                    className: 'custom-marker',
                    html: '<div style="background-color: #10b981; width: 20px; height: 20px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3);"></div>',
                    iconSize: [20, 20],
                    iconAnchor: [10, 10]
                })
            }).addTo(map).bindPopup(`<b>Origin:</b> ${route.from}`);
            currentMarkers.push(originMarker);

            // Add destination marker (red)
            const destMarker = L.marker(route.coordinates[route.coordinates.length - 1], {
                icon: L.divIcon({
                    className: 'custom-marker',
                    html: '<div style="background-color: #ef4444; width: 20px; height: 20px; border-radius: 50%; border: 3px solid white; box-shadow: 0 2px 4px rgba(0,0,0,0.3);"></div>',
                    iconSize: [20, 20],
                    iconAnchor: [10, 10]
                })
            }).addTo(map).bindPopup(`<b>Destination:</b> ${route.to}`);
            currentMarkers.push(destMarker);

            // Fit map to route bounds
            map.fitBounds(routeLine.getBounds(), { padding: [50, 50] });

            // Update route info
            document.getElementById('routeInfo').innerHTML = `
                <div class="space-y-2">
                    <p><strong>Route:</strong> ${route.name}</p>
                    <p><strong>From:</strong> ${route.from}</p>
                    <p><strong>To:</strong> ${route.to}</p>
                    <p><strong>Distance:</strong> ${route.distance}</p>
                    <p><strong>Transit Time:</strong> ${route.transitTime}</p>
                    <p><strong>Waypoints:</strong> ${route.coordinates.length}</p>
                </div>
            `;

            // Update active route button
            document.querySelectorAll('.route-btn').forEach(btn => {
                btn.classList.remove('bg-blue-600', 'text-white');
                btn.classList.add('bg-gray-100', 'text-gray-700');
            });
            event.target.classList.remove('bg-gray-100', 'text-gray-700');
            event.target.classList.add('bg-blue-600', 'text-white');
        }

        // Load route list
        function loadRouteList() {
            const routeList = document.getElementById('routeList');
            routeList.innerHTML = '';

            Object.keys(seaRoutes).forEach(routeId => {
                const route = seaRoutes[routeId];
                const btn = document.createElement('button');
                btn.className = 'route-btn w-full text-left px-4 py-3 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors route-card';
                btn.innerHTML = `
                    <div class="font-semibold">${route.name}</div>
                    <div class="text-xs text-gray-500 mt-1">${route.distance} • ${route.transitTime}</div>
                `;
                btn.onclick = () => displayRoute(routeId);
                routeList.appendChild(btn);
            });
        }

        // Initialize
        loadRouteList();

        // Display first route by default
        if (Object.keys(seaRoutes).length > 0) {
            displayRoute(Object.keys(seaRoutes)[0]);
        }
    </script>
</body>
</html>

