<?php

use App\Http\Controllers\Api\OrderApiController;
use Illuminate\Support\Facades\Route;

Route::post('/orders', [OrderApiController::class, 'store']);
Route::get('/customers/orders', [OrderApiController::class, 'customerHistory']);
Route::get('/products/low-stock', [OrderApiController::class, 'lowStock']);
