<?php

use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\PaymentController;
use Illuminate\Support\Facades\Route;

// Customer Public Routes
Route::prefix('v1')->group(function () {
    Route::get('/menus', [CustomerController::class, 'getMenus']);
    Route::get('/menus/{id}', [CustomerController::class, 'getMenu']);
    Route::get('/table-info', [CustomerController::class, 'getTableInfo']); // New endpoint
    Route::post('/orders', [CustomerController::class, 'createOrder']);
    Route::get('/orders/{orderCode}/status', [CustomerController::class, 'getOrderStatus']);
    Route::get('/orders/{orderCode}/details', [CustomerController::class, 'getOrderDetails']);
    
    // Payment Routes
    Route::post('/payments/callback', [PaymentController::class, 'callback'])
        ->middleware('verify.midtrans.signature');
});

Route::get('/reports', [App\Http\Controllers\Api\ReportController::class, 'getReport']);