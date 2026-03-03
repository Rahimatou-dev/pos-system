<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\POSController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// Public route
Route::get('/', function () {
    return redirect()->route('login');
});

// Protected routes (require authentication)
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard - All authenticated users
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // POS System - All authenticated users (Admin & Cashier)
    Route::get('/pos', [POSController::class, 'index'])->name('pos.index');
    Route::post('/pos/search', [POSController::class, 'searchProducts'])->name('pos.search');
    Route::post('/pos/checkout', [POSController::class, 'checkout'])->name('pos.checkout');
    Route::get('/pos/receipt/{id}', [POSController::class, 'receipt'])->name('pos.receipt');
    
    // Sales History - All authenticated users
    Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
    Route::get('/sales/{id}', [SaleController::class, 'show'])->name('sales.show');
    

        // Admin-only routes
Route::middleware(['admin'])->group(function () {
    
    // Categories Management - Admin only
    Route::resource('categories', CategoryController::class);
    
    // Products Management - Admin only
    Route::resource('products', ProductController::class);
    
    // User Management - Admin only
    Route::resource('users', UserController::class);
    
    // Reports - Admin only
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export-sales', [ReportController::class, 'exportSales'])->name('reports.export.sales');
    Route::get('/reports/export-inventory', [ReportController::class, 'exportInventory'])->name('reports.export.inventory');
});

});

require __DIR__.'/auth.php';