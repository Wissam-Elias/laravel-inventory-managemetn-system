<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/products', function () {
        return view('products.index');
    })->name('products.index');
    
    Route::get('/sales', function () {
        return view('sales.index');
    })->name('sales.index');
    
    Route::get('/reports', function () {
        return view('reports.index');
    })->name('reports.index');
    
    Route::get('/settings', function () {
        return view('settings.index');
    })->name('settings.index');
});

Route::get('/', function () {
    return auth()->check() ? redirect('/products') : redirect('/login');
});