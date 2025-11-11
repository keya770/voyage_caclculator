/**
 * Frontend Integration Example for Sea Route Generation
 * 
 * This example shows how to integrate the sea route API endpoint
 * with Leaflet.js for route visualization
 */

// Function to fetch and display maritime route on Leaflet map
async function fetchAndDisplaySeaRoute(map, fromLat, fromLng, toLat, toLng, options = {}) {
    const {
        points = 120,
        routeColor = '#10b981',
        routeWeight = 4,
        routeOpacity = 0.85,
        showWaypoints = false
    } = options;

    try {
        // Build API URL
        const apiUrl = `/api/sea-route?fromLat=${fromLat}&fromLng=${fromLng}&toLat=${toLat}&toLng=${toLng}&points=${points}`;
        
        console.log('Fetching maritime route from:', apiUrl);
        
        // Fetch route from API
        const response = await fetch(apiUrl);
        
        if (!response.ok) {
            const error = await response.json();
            throw new Error(error.message || 'Failed to fetch route');
        }
        
        const routeData = await response.json();
        
        // Validate GeoJSON structure
        if (!routeData.geometry || routeData.geometry.type !== 'LineString') {
            throw new Error('Invalid route data format');
        }
        
        // Extract coordinates (already in [lng, lat] format for Leaflet)
        const coordinates = routeData.geometry.coordinates;
        
        // Convert to Leaflet LatLng array
        const latLngs = coordinates.map(coord => [coord[1], coord[0]]); // [lng, lat] -> [lat, lng]
        
        // Create polyline
        const routeLine = L.polyline(latLngs, {
            color: routeColor,
            weight: routeWeight,
            opacity: routeOpacity,
            smoothFactor: 1.0
        });
        
        // Add to map
        routeLine.addTo(map);
        
        // Fit map bounds to route
        map.fitBounds(routeLine.getBounds(), { padding: [50, 50] });
        
        // Add waypoint markers if requested
        if (showWaypoints) {
            coordinates.forEach((coord, index) => {
                if (index % 10 === 0) { // Show every 10th waypoint
                    L.circleMarker([coord[1], coord[0]], {
                        radius: 3,
                        fillColor: '#38bdf8',
                        color: '#fff',
                        weight: 1,
                        opacity: 0.7,
                        fillOpacity: 0.5
                    }).bindTooltip(`Waypoint ${index}`, {
                        permanent: false
                    }).addTo(map);
                }
            });
        }
        
        // Show route info
        const properties = routeData.properties;
        const info = `
            <div style="padding: 10px; background: white; border-radius: 5px; box-shadow: 0 2px 10px rgba(0,0,0,0.2);">
                <h3 style="margin: 0 0 10px 0; font-size: 16px;">Route Information</h3>
                <p style="margin: 5px 0;"><strong>Distance:</strong> ${properties.distance_nm} NM</p>
                <p style="margin: 5px 0;"><strong>Points:</strong> ${properties.points}</p>
                <p style="margin: 5px 0;"><strong>Adjusted Points:</strong> ${properties.adjusted_points}</p>
                ${properties.warn ? `<p style="margin: 5px 0; color: orange;"><strong>Warning:</strong> ${properties.warn}</p>` : ''}
            </div>
        `;
        
        // Create info popup
        const infoPopup = L.popup()
            .setLatLng([fromLat, fromLng])
            .setContent(info)
            .openOn(map);
        
        // Return route data for further processing
        return {
            routeLine,
            routeData,
            coordinates,
            latLngs,
            properties
        };
        
    } catch (error) {
        console.error('Error fetching sea route:', error);
        
        // Show error message
        L.popup()
            .setLatLng([fromLat, fromLng])
            .setContent(`
                <div style="padding: 10px; background: #fee; border-radius: 5px;">
                    <strong>Error:</strong> ${error.message}
                </div>
            `)
            .openOn(map);
        
        throw error;
    }
}

// Example usage in freight-rate-form.php
function updateRouteMapWithAPI(polLat, polLng, podLat, podLng) {
    if (!routeMap) {
        console.error('Route map not initialized');
        return;
    }
    
    // Clear existing route
    if (routeLayer) {
        routeMap.removeLayer(routeLayer);
    }
    
    // Clear existing markers (except port markers)
    routeMap.eachLayer(function(layer) {
        if (layer instanceof L.Polyline || 
            (layer instanceof L.Marker && layer.options && layer.options.icon && 
             layer.options.icon.options && layer.options.icon.options.className === 'custom-div-icon')) {
            routeMap.removeLayer(layer);
        }
    });
    
    // Add port markers
    const polMarker = L.marker([polLat, polLng], {
        icon: L.divIcon({
            className: 'custom-div-icon',
            html: '<div style="background-color: #38a169; border-radius: 50%; width: 25px; height: 25px; border: 3px solid white; box-shadow: 0 0 10px rgba(0,0,0,0.3);"></div>'
        })
    }).addTo(routeMap)
        .bindPopup('<b>Port of Loading</b>');
    
    const podMarker = L.marker([podLat, podLng], {
        icon: L.divIcon({
            className: 'custom-div-icon',
            html: '<div style="background-color: #e53e3e; border-radius: 50%; width: 25px; height: 25px; border: 3px solid white; box-shadow: 0 0 10px rgba(0,0,0,0.3);"></div>'
        })
    }).addTo(routeMap)
        .bindPopup('<b>Port of Discharge</b>');
    
    // Fetch maritime route from API
    fetchAndDisplaySeaRoute(routeMap, polLat, polLng, podLat, podLng, {
        points: 120,
        routeColor: '#10b981',
        routeWeight: 4,
        routeOpacity: 0.85,
        showWaypoints: false
    }).then(result => {
        // Store route layer for cleanup
        routeLayer = L.layerGroup([polMarker, podMarker, result.routeLine]);
        
        // Update form fields with route info
        if (result.properties) {
            const distance = result.properties.distance_nm;
            const speed = parseFloat(document.getElementById('speed').value) || 12;
            const transitTimeHours = distance / speed;
            const days = Math.floor(transitTimeHours / 24);
            const hours = Math.round(transitTimeHours % 24);
            const transitTimeDisplay = days > 0 ? `${days}d ${hours}h` : `${hours}h`;
            
            // Update distance field
            const distanceInput = document.getElementById('distance');
            if (distanceInput) {
                distanceInput.value = Math.round(distance).toLocaleString() + ' NM';
            }
            
            // Update transit time field
            const transitTimeInput = document.getElementById('transitTime');
            if (transitTimeInput) {
                transitTimeInput.value = transitTimeDisplay;
            }
            
            // Show warning if land mask missing
            if (result.properties.warn === 'land-mask-missing') {
                console.warn('Land polygons not loaded - route may cross land');
            }
            
            console.log(`Route generated: ${result.properties.points} points, ${result.properties.adjusted_points} adjusted`);
        }
    }).catch(error => {
        console.error('Failed to fetch maritime route:', error);
        
        // Fallback to great circle route
        console.log('Falling back to great circle route...');
        const waypoints = generateGreatCircleWaypoints(polLat, polLng, podLat, podLng, 30);
        const routeLine = L.polyline(waypoints, {
            color: '#38bdf8',
            weight: 4,
            opacity: 0.85
        }).addTo(routeMap);
        
        routeLayer = L.layerGroup([polMarker, podMarker, routeLine]);
        const bounds = L.latLngBounds(waypoints);
        routeMap.fitBounds(bounds, { padding: [50, 50] });
    });
}

// Export for use in other scripts
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { fetchAndDisplaySeaRoute };
}

