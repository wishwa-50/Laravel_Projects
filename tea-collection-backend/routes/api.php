<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CityController;
use App\Http\Controllers\Api\V1\CollectionsController;
use App\Http\Controllers\Api\V1\DistrictController;
use App\Http\Controllers\Api\V1\FactoryController;
use App\Http\Controllers\Api\V1\FarmerCollectionController;
use App\Http\Controllers\Api\V1\FarmerController;
use App\Http\Controllers\Api\V1\ProvinceController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\VehicleSessionController;
use App\Http\Controllers\Api\V1\VillageController;
use App\Http\Controllers\Api\V1\WarehouseController;
use App\Http\Controllers\Api\V1\WarehouseUnLoadingController;
use App\Http\Middleware\SwitchTenantDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(SwitchTenantDatabase::class)->group(function () {
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('user', function (Request $request) {
            return $request->user();
        });
        Route::apiResource('users', UserController::class)->except(['destroy']);
        Route::apiResource('farmers', FarmerController::class)->except(['destroy']);
        Route::apiResource('provinces', ProvinceController::class)->except(['destroy']);
        Route::apiResource('districts', DistrictController::class)->except(['destroy']);
        Route::apiResource('cities', CityController::class)->except(['destroy']);
        Route::get('/districts/{district}/cities/{city?}/villages', [VillageController::class, 'getVillagesByCity']);
        Route::apiResource('villages', VillageController::class)->except(['destroy']);
        Route::apiResource('warehouses', WarehouseController::class)->except(['destroy']);
        Route::apiResource('factories', FactoryController::class)->except(['destroy']);
        Route::apiResource('farmer-collections', FarmerCollectionController::class)->except(['destroy']);
        Route::apiResource('vehicle-sessions', VehicleSessionController::class)->except(['destroy']);
        Route::apiResource('warehouse-unloadings', WarehouseUnLoadingController::class)->except(['destroy']);
        Route::get('/collections/{session_id}', [CollectionsController::class, 'getCollectionsBySession']);
        Route::get('/farmer/collections', [CollectionsController::class, 'getCollectionsBySingleFarmer']);
        Route::get('/warehouse/unloadings', [WarehouseUnLoadingController::class, 'getUnloadingByWarehouse']);
        Route::get('/warehouse/unloading-by-vehicle-session/{vehicle_session_id}', [WarehouseUnLoadingController::class, 'getUnloadingByVehicleSession']);
    });
});
Route::post('/send-email', [\App\Http\Controllers\EmailController::class, 'send']);
