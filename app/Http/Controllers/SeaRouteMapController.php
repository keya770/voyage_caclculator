<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SeaRouteMapController extends Controller
{
    /**
     * Display the sea route map page
     */
    public function index()
    {
        // Load sea routes from data file
        $routesFile = base_path('data/sea-routes.php');
        $seaRoutes = file_exists($routesFile) ? require $routesFile : [];

        return view('sea-route-map', [
            'seaRoutes' => $seaRoutes
        ]);
    }

    /**
     * Get route data as JSON
     */
    public function getRoute($routeId)
    {
        $routesFile = base_path('data/sea-routes.php');
        $seaRoutes = file_exists($routesFile) ? require $routesFile : [];

        if (!isset($seaRoutes[$routeId])) {
            return response()->json(['error' => 'Route not found'], 404);
        }

        return response()->json($seaRoutes[$routeId]);
    }

    /**
     * Get all routes as JSON
     */
    public function getAllRoutes()
    {
        $routesFile = base_path('data/sea-routes.php');
        $seaRoutes = file_exists($routesFile) ? require $routesFile : [];

        return response()->json($seaRoutes);
    }
}

