<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\PurchaseController;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Protected Routes
Route::middleware('auth')->group(function () {
    // Product Routes
    Route::resource('products', ProductController::class);
    Route::get('products/bulk/create', [ProductController::class, 'bulkCreate'])->name('products.bulk-create');
    Route::post('products/bulk/store', [ProductController::class, 'bulkStore'])->name('products.bulk-store');
    
    // Sales Routes
    Route::resource('sales', SaleController::class)->only(['index', 'store', 'edit', 'update', 'destroy']);
    
    // Purchases Routes
    Route::resource('purchases', PurchaseController::class);
    
    // Other routes
    Route::get('/reports', function () {
        return view('reports.index');
    })->name('reports.index');
    
    Route::get('/settings', function () {
        return view('settings.index');
    })->name('settings.index');
});

// Redirect root to products page if authenticated, otherwise to login
Route::get('/', function () {
    return auth()->check() ? redirect('/products') : redirect('/login');
});