<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::get('/', [OrderController::class, 'home'])->name('dashboard');
    Route::get('/dashboard', [OrderController::class, 'home'])->name('portal.dashboard');
    Route::get('/admin/dashboard', [OrderController::class, 'home'])
        ->middleware('role:admin')
        ->name('admin.dashboard');
    Route::get('/counter/dashboard', [OrderController::class, 'counterDashboard'])
        ->middleware('role:counter')
        ->name('counter.dashboard');
    Route::get('/billing', [OrderController::class, 'dashboard'])->name('billing');

    Route::resource('products', ProductController::class);

    Route::get('customers/lookup', [CustomerController::class, 'lookup'])->name('customers.lookup');
    Route::resource('customers', CustomerController::class);

    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/export/csv', [OrderController::class, 'exportCsv'])->name('orders.export');
    Route::get('stock-movements', [OrderController::class, 'stockMovements'])->name('stock-movements.index');
    Route::post('orders', [OrderController::class, 'store'])->name('orders.store');
    Route::post('orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::get('orders/{order}/pdf', [OrderController::class, 'pdf'])->name('orders.pdf');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    Route::get('employees', [EmployeeController::class, 'index'])
        ->middleware('role:admin')
        ->name('employees.index');
    Route::get('employees/create', [EmployeeController::class, 'create'])
        ->middleware('role:admin')
        ->name('employees.create');
    Route::post('employees', [EmployeeController::class, 'store'])
        ->middleware('role:admin')
        ->name('employees.store');
});
