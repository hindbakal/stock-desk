<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');
Route::resource('products', ProductController::class);
Route::post('products/{product}/movements', [StockMovementController::class, 'store'])->name('products.movements.store');
Route::resource('suppliers', SupplierController::class)->except('show');
Route::get('export/products.csv', [ExportController::class, 'products'])->name('export.products');
Route::post('locale/{locale}', LocaleController::class)->name('locale')->whereIn('locale', ['en', 'fr']);
