<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\StatusHistoryController;

// public route
Route::post('/login', [AuthController::class, 'login']);

Route::get(
    '/tracking/{code}',
    [OrderController::class, 'tracking']
);


// private route
Route::middleware('auth:api')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    // orders
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    Route::put('/orders/{id}', [OrderController::class, 'update']);
    Route::delete('/orders/{id}', [OrderController::class, 'destroy']);

    Route::get('/orders/{id}/invoice', [OrderController::class, 'invoice']);

    // payment
    Route::post('/payments', [PaymentController::class, 'store']);

});


//admin
Route::middleware(['auth:api', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index']);

    // staff
    Route::get('/staff', [StaffController::class, 'index']);
    Route::post('/staff', [StaffController::class, 'store']);
    Route::put('/staff/{id}', [StaffController::class, 'update']);
    Route::delete('/staff/{id}', [StaffController::class, 'destroy']);
    Route::get('/staff/{id}', [StaffController::class, 'show']);

    Route::get(
    '/status-histories',
    [StatusHistoryController::class, 'index']
);
});
