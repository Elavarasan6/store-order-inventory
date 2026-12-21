<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return app(OrderController::class)->home();
})->name('dashboard');

Route::get('/dashboard', [OrderController::class, 'home'])->name('dashboard');
Route::get('/billing', [OrderController::class, 'dashboard'])->name('billing');

Route::resource('products', ProductController::class);

Route::get('customers/lookup', [CustomerController::class, 'lookup'])->name('customers.lookup');
Route::resource('customers', CustomerController::class);

Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
Route::post('orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
