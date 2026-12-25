<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;

// Admin Authentication Routes
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login']);
Route::match(['get', 'post'], '/admin/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/admin/auth/status', [AuthController::class, 'status']);

// Admin Protected Dashboard & Management APIs
Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/stats', [AdminController::class, 'stats']);

    // Products Management
    Route::get('/admin/api/products', [AdminController::class, 'products']);
    Route::post('/admin/api/products', [AdminController::class, 'productStore']);
    Route::post('/admin/api/products/{id}', [AdminController::class, 'productUpdate']);
    Route::post('/admin/api/products/{id}/toggle-stock', [AdminController::class, 'productToggleStock']);
    Route::delete('/admin/api/products/{id}', [AdminController::class, 'productDelete']);

    // Categories Management
    Route::get('/admin/api/categories', [AdminController::class, 'categories']);
    Route::post('/admin/api/categories', [AdminController::class, 'categoryStore']);
    Route::delete('/admin/api/categories/{id}', [AdminController::class, 'categoryDelete']);

    // Hero Slides Management
    Route::get('/admin/api/slides', [AdminController::class, 'slides']);
    Route::post('/admin/api/slides', [AdminController::class, 'slideStore']);
    Route::post('/admin/api/slides/{id}/toggle', [AdminController::class, 'slideToggle']);
    Route::delete('/admin/api/slides/{id}', [AdminController::class, 'slideDelete']);

    // Inquiries Management
    Route::get('/admin/api/inquiries', [AdminController::class, 'inquiries']);
    Route::post('/admin/api/inquiries/{id}/status', [AdminController::class, 'inquiryUpdateStatus']);
    Route::delete('/admin/api/inquiries/{id}', [AdminController::class, 'inquiryDelete']);

    // Settings
    Route::get('/admin/api/settings', [AdminController::class, 'settings']);
    Route::post('/admin/api/settings', [AdminController::class, 'settingsUpdate']);
});

// Fallback to static frontend or redirect to home
Route::fallback(function () {
    return response()->file(public_path('index.html'));
});
