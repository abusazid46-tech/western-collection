<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

// Public E-Commerce REST API with Real-time Sync Support
Route::get('/store-data', [ApiController::class, 'getStoreData']);
Route::get('/sync/version', [ApiController::class, 'syncCheck']);
Route::get('/products', [ApiController::class, 'getProducts']);
Route::post('/inquiry', [ApiController::class, 'submitInquiry']);
