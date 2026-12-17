<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\IotDeviceController;
use App\Http\Controllers\Api\SensorReadingController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/iot/readings', [SensorReadingController::class, 'store']);
Route::get('/iot/readings', [SensorReadingController::class, 'index']);
Route::get('/iot/readings/latest', [SensorReadingController::class, 'latest']);

// Extension Activities C, E, F: Multiple Devices, Secure Actuator Commands & Device Health
Route::get('/iot/devices', [IotDeviceController::class, 'index']);
Route::post('/iot/devices', [IotDeviceController::class, 'store']);
Route::get('/iot/devices/{deviceId}/command', [IotDeviceController::class, 'getCommand']);
Route::post('/iot/devices/{deviceId}/command', [IotDeviceController::class, 'updateCommand']);


// Extension Activities C, E, F: Multiple Devices, Secure Actuator Commands & Device Health
Route::get('/iot/devices', [IotDeviceController::class, 'index']);
Route::post('/iot/devices', [IotDeviceController::class, 'store']);
Route::get('/iot/devices/{deviceId}/command', [IotDeviceController::class, 'getCommand']);
Route::post('/iot/devices/{deviceId}/command', [IotDeviceController::class, 'updateCommand']);