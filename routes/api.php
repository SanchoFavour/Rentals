<?php

use App\Http\Controllers\api\CityController;
use App\Http\Controllers\API\CountryController;
use App\Http\Controllers\API\RegionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

//public routes
Route::apiResource('countries', CountryController::class)
     ->only(['index', 'show']);
Route::apiResource('regions', RegionController::class)
        ->only(['index', 'show']);
Route::apiResource('cities', CityController::class)
        ->only(['index', 'show']);

//protected routes
Route::apiResource('countries', CountryController::class)
     ->only(['store', 'update', 'destroy'])
     ->middleware('auth:sanctum');
// Route::apiResource('regions', RegionController::class)
//      ->only(['index', 'show'])
//      ->middleware('auth:sanctum');
// Route::apiResource('cities', CityController::class)
//      ->only(['index', 'show'])
//      ->middleware('auth:sanctum');
