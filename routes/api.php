<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SeaRouteController;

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

// Sea Route Generation Endpoint
// Example: GET /api/sea-route?lat1=31.2304&lon1=121.4737&lat2=1.3521&lon2=103.8198
Route::get('/sea-route', [SeaRouteController::class, 'getRoute'])
    ->name('api.sea-route');

