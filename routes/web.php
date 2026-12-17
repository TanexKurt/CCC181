<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SensorDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/iot-dashboard', [SensorDashboardController::class, 'index'])->name('iot.dashboard');
Route::post('/iot-dashboard/devices', [SensorDashboardController::class, 'registerDevice'])->name('iot.devices.store');
Route::post('/iot-dashboard/devices/{deviceId}/pump', [SensorDashboardController::class, 'updatePump'])->name('iot.devices.pump');

Route::middleware('auth')->group(function () {
    // Breeze Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Product index & buying - available to all authenticated users
    Route::get('/product', [ProductController::class, 'index'])->name('product.index');
    Route::post('/product/{product}/buy', [ProductController::class, 'buy'])->name('product.buy');

    // Admin-only product management & stock adjustment
    Route::middleware('is_admin')->group(function () {
        Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
        Route::post('/product', [ProductController::class, 'store'])->name('product.store');
        Route::get('/product/{product}/edit', [ProductController::class, 'edit'])->name('product.edit');
        Route::put('/product/{product}', [ProductController::class, 'update'])->name('product.update');
        Route::delete('/product/{product}', [ProductController::class, 'destroy'])->name('product.destroy');
        Route::patch('/product/{product}/stock', [ProductController::class, 'adjustStock'])->name('product.adjustStock');
    });
});

require __DIR__.'/auth.php';