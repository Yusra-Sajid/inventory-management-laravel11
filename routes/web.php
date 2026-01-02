<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('suppliers', SupplierController::class);

Route::resource('products', ProductController::class);

Route::resource('purchase-orders', PurchaseOrderController::class);

Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
