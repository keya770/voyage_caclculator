<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FreightRateController;
use App\Http\Controllers\PortController;
use App\Http\Controllers\VesselClassController;
use App\Http\Controllers\WaterBodyController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\SeaRouteController;
use App\Http\Controllers\SeaRouteMapController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Public routes
Route::get('/', function () {
    return view('welcome');
});

// Sea Route Generation (Public endpoint)
Route::get('/sea-route', [SeaRouteController::class, 'route']);

// Sea Route Map (Manual Routes) - Public
Route::get('/sea-route-map', [SeaRouteMapController::class, 'index'])->name('sea-route-map');
Route::get('/api/sea-routes', [SeaRouteMapController::class, 'getAllRoutes'])->name('api.sea-routes');
Route::get('/api/sea-routes/{routeId}', [SeaRouteMapController::class, 'getRoute'])->name('api.sea-route');

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Profile routes
    Route::get('/profile', [AuthController::class, 'showProfile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');
    Route::put('/change-password', [AuthController::class, 'changePassword'])->name('password.change');
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/analytics', [DashboardController::class, 'analytics'])->name('analytics');
    Route::get('/route-visualization', function () {
        return view('route-visualization');
    })->name('route-visualization');
    
    // Freight Rates
    Route::resource('freight-rates', FreightRateController::class);
    Route::post('/freight-rates/quote', [FreightRateController::class, 'getQuote'])->name('freight-rates.quote');
    
    // Ports
    Route::resource('ports', PortController::class);
    
    // Vessel Classes
    Route::resource('vessel-classes', VesselClassController::class);
    
    // Water Bodies
    Route::resource('water-bodies', WaterBodyController::class);
    
    // Quote Request
    Route::get('/quote', [QuoteController::class, 'index'])->name('quote');
    Route::post('/quote', [QuoteController::class, 'getQuote'])->name('quote.get');
    
    // Admin routes
    Route::middleware('admin')->group(function () {
        Route::get('/admin', [AdminController::class, 'index'])->name('admin');
        Route::get('/admin/ports', [AdminController::class, 'ports'])->name('admin.ports');
        Route::get('/admin/vessels', [AdminController::class, 'vessels'])->name('admin.vessels');
        Route::get('/admin/water-bodies', [AdminController::class, 'waterBodies'])->name('admin.water-bodies');
        Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
        Route::get('/admin/statistics', [AdminController::class, 'statistics'])->name('admin.statistics');
    });
});

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::prefix('api')->group(function () {
    // Public API routes
    Route::get('/market-data', function () {
        return app(\App\Services\MarketDataService::class)->getMarketData();
    });
    
    Route::post('/quote', function (\Illuminate\Http\Request $request) {
        return app(\App\Services\MarketDataService::class)->getQuoteForRoute(
            $request->pol,
            $request->pod,
            $request->vessel_class,
            $request->cargo_quantity
        );
    });
    
    // Sea Route Generation Endpoints
    Route::get('/sea-route', [\App\Http\Controllers\SeaRouteController::class, 'getRoute'])
        ->name('api.sea-route');
    Route::get('/sea-route-legacy', [\App\Http\Controllers\SeaRouteController::class, 'generateRoute'])
        ->name('api.sea-route-legacy');
    
    // Route details endpoint
    Route::post('/route-details', function (\Illuminate\Http\Request $request) {
        $polId = $request->pol_id;
        $podId = $request->pod_id;
        
        $pol = \App\Models\Port::find($polId);
        $pod = \App\Models\Port::find($podId);
        
        if (!$pol || !$pod) {
            return response()->json(['error' => 'Ports not found'], 404);
        }
        
        $service = app(\App\Services\MaritimeCalculationService::class);
        $routeDetails = $service->calculateRouteDetails($pol, $pod);
        
        return response()->json([
            'waypoints' => $routeDetails['waypoints'],
            'distance' => $routeDetails['distance'],
            'water_bodies' => $routeDetails['crossed_water_bodies'],
            'transit_time' => $routeDetails['transit_time']
        ]);
    })->middleware('auth');
    
    // Authenticated API routes
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/user', function (\Illuminate\Http\Request $request) {
            return $request->user();
        });
        
        Route::apiResource('freight-rates', \App\Http\Controllers\Api\FreightRateController::class);
        Route::apiResource('ports', \App\Http\Controllers\Api\PortController::class);
        Route::apiResource('vessel-classes', \App\Http\Controllers\Api\VesselClassController::class);
        Route::apiResource('water-bodies', \App\Http\Controllers\Api\WaterBodyController::class);
    });
});
