<?php
/**
 * Sea Route Data Storage
 * 
 * This file contains manually prepared sea route coordinates.
 * Coordinates are in [lat, lng] format for Leaflet.js
 * 
 * Usage: Include this file and access $seaRoutes array
 */

return [
    'colombo-hongkong' => [
        'name' => 'Colombo → Hong Kong',
        'from' => 'Colombo, Sri Lanka',
        'to' => 'Hong Kong',
        'coordinates' => [
            [6.9271, 79.8612],   // Colombo
            [8.0, 85.0],         // Bay of Bengal
            [10.0, 95.0],        // Andaman Sea
            [10.5, 100.0],       // Near Thailand coast
            [14.0, 110.0],       // South China Sea
            [22.3964, 114.1095]  // Hong Kong
        ],
        'distance' => '~2,100 NM',
        'transit_time' => '7-8 days',
        'waypoints' => 6
    ],

    'singapore-dubai' => [
        'name' => 'Singapore → Dubai',
        'from' => 'Singapore',
        'to' => 'Dubai, UAE',
        'coordinates' => [
            [1.3521, 103.8198],  // Singapore
            [2.0, 104.0],        // Strait of Malacca
            [5.0, 100.0],        // Andaman Sea
            [8.0, 95.0],         // Bay of Bengal
            [12.0, 80.0],       // Indian Ocean
            [18.0, 70.0],       // Arabian Sea
            [25.2048, 55.27]    // Dubai
        ],
        'distance' => '~3,200 NM',
        'transit_time' => '10-12 days',
        'waypoints' => 7
    ],

    'tokyo-losangeles' => [
        'name' => 'Tokyo → Los Angeles',
        'from' => 'Tokyo, Japan',
        'to' => 'Los Angeles, USA',
        'coordinates' => [
            [35.6762, 139.6503], // Tokyo
            [35.0, 145.0],       // Pacific Ocean
            [32.0, 160.0],       // Mid-Pacific
            [30.0, 175.0],       // Pacific Ocean
            [28.0, -170.0],     // Pacific Ocean
            [32.0, -140.0],     // Pacific Ocean
            [34.0522, -118.2437] // Los Angeles
        ],
        'distance' => '~4,800 NM',
        'transit_time' => '14-16 days',
        'waypoints' => 7
    ],

    'rotterdam-shanghai' => [
        'name' => 'Rotterdam → Shanghai',
        'from' => 'Rotterdam, Netherlands',
        'to' => 'Shanghai, China',
        'coordinates' => [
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
        'distance' => '~11,000 NM',
        'transit_time' => '30-35 days',
        'waypoints' => 10
    ],

    'newyork-hamburg' => [
        'name' => 'New York → Hamburg',
        'from' => 'New York, USA',
        'to' => 'Hamburg, Germany',
        'coordinates' => [
            [40.7128, -74.0060], // New York
            [41.0, -73.0],      // Atlantic Ocean
            [42.0, -60.0],      // Mid-Atlantic
            [45.0, -40.0],      // North Atlantic
            [50.0, -20.0],     // North Atlantic
            [53.5506, 9.9930]   // Hamburg
        ],
        'distance' => '~3,400 NM',
        'transit_time' => '10-12 days',
        'waypoints' => 6
    ],

    'hongkong-singapore' => [
        'name' => 'Hong Kong → Singapore',
        'from' => 'Hong Kong',
        'to' => 'Singapore',
        'coordinates' => [
            [22.3964, 114.1095], // Hong Kong
            [20.0, 112.0],      // South China Sea
            [15.0, 108.0],      // South China Sea
            [10.0, 105.0],      // Gulf of Thailand
            [5.0, 103.0],       // Strait of Malacca
            [1.3521, 103.8198]  // Singapore
        ],
        'distance' => '~1,400 NM',
        'transit_time' => '4-5 days',
        'waypoints' => 6
    ],

    'mumbai-dubai' => [
        'name' => 'Mumbai → Dubai',
        'from' => 'Mumbai, India',
        'to' => 'Dubai, UAE',
        'coordinates' => [
            [18.9398, 72.8355], // Mumbai
            [19.0, 72.0],       // Arabian Sea
            [20.0, 68.0],       // Arabian Sea
            [22.0, 64.0],       // Arabian Sea
            [24.0, 58.0],       // Gulf of Oman
            [25.2048, 55.27]    // Dubai
        ],
        'distance' => '~1,200 NM',
        'transit_time' => '3-4 days',
        'waypoints' => 6
    ]
];

