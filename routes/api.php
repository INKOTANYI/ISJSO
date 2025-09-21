<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LocationController;

// Quick test route
Route::get('/ping', function () {
    return response()->json(['status' => 'API is working!']);
});

// Dynamic location routes
Route::get('/provinces', [LocationController::class, 'provinces']);
Route::get('/districts/{province_id}', [LocationController::class, 'districts']);
Route::get('/sectors/{district_id}', [LocationController::class, 'sectors']);