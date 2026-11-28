<?php

use App\Http\Controllers\Api\CargoTraceApiController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [CargoTraceApiController::class, 'register'])->middleware('throttle:10,1');
Route::post('/login', [CargoTraceApiController::class, 'login'])->middleware('throttle:5,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [CargoTraceApiController::class, 'logout']);
    Route::get('/user', [CargoTraceApiController::class, 'user']);

    Route::get('/shipments', [CargoTraceApiController::class, 'shipments']);
    Route::post('/shipments', [CargoTraceApiController::class, 'storeShipment']);
    Route::get('/shipments/{shipment}', [CargoTraceApiController::class, 'showShipment']);
    Route::put('/shipments/{shipment}', [CargoTraceApiController::class, 'updateShipment']);
    Route::patch('/shipments/{shipment}', [CargoTraceApiController::class, 'updateShipment']);
    Route::delete('/shipments/{shipment}', [CargoTraceApiController::class, 'deleteShipment']);
    Route::get('/shipments/{shipment}/tracking', [CargoTraceApiController::class, 'tracking']);
    Route::post('/shipments/{shipment}/tracking', [CargoTraceApiController::class, 'addTracking']);
    Route::get('/shipments/{shipment}/exceptions', [CargoTraceApiController::class, 'exceptions']);
    Route::post('/shipments/{shipment}/exceptions', [CargoTraceApiController::class, 'storeException']);
    Route::get('/shipments/{shipment}/eta', [CargoTraceApiController::class, 'eta']);

    Route::get('/carriers', [CargoTraceApiController::class, 'carriers']);
    Route::post('/carriers', [CargoTraceApiController::class, 'storeCarrier']);
    Route::get('/locations', [CargoTraceApiController::class, 'locations']);
    Route::post('/locations', [CargoTraceApiController::class, 'storeLocation']);
    Route::patch('/exceptions/{exception}', [CargoTraceApiController::class, 'updateException']);
});
