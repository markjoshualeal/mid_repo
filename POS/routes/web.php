<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Products
Route::resource('products', ProductController::class);

// Orders
Route::resource('orders', OrderController::class)->only(['index','create','store','show','destroy']);
Route::get('/cancelled-orders', [OrderController::class, 'cancelled'])->name('orders.cancelled');
Route::patch('/orders/{order}/restore', [OrderController::class, 'restore'])->name('orders.restore');

// Reports
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
