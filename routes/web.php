<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserInformationController;
use App\Http\Controllers\Api\LocationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ===============================
// Public
// ===============================
Route::get('/', function () {
    return view('welcome');
});

// ===============================
// SPA shell under /app
// ===============================
Route::view('/app', 'spa');
Route::view('/app/{any}', 'spa')->where('any', '.*');

Auth::routes();

// ===============================
// Admin Routes
// ===============================
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', \App\Http\Middleware\Admin::class])
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // ✅ Users Management
        Route::get('/users', [AdminController::class, 'getUsers'])->name('users.index');
    });

// ===============================
// User Routes
// ===============================
Route::middleware(['auth'])->group(function () {
    // Redirect depending on role
    Route::get('/dashboard', function () {
        return (Auth::user()->role === 'admin')
            ? redirect()->route('admin.dashboard')
            : redirect()->route('user.dashboard');
    })->name('dashboard');

    // User dashboard
    Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');

    // Profile
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // User Information
    Route::get('/user/information/edit', [UserInformationController::class, 'edit'])->name('user.information.edit');
    Route::post('/user/information/update', [UserInformationController::class, 'update'])->name('user.information.update');

    Route::get('/user/register-info', [UserInformationController::class, 'create'])->name('user.register_info.create');
    Route::post('/user/register-info', [UserInformationController::class, 'store'])->name('user.register_info.store');
});

// ===============================
// Location Routes (instead of api.php)
// ===============================
Route::get('/ping', function () {
    return response()->json(['status' => 'Web route API is working!']);
});

Route::get('/provinces', [LocationController::class, 'provinces']);
Route::get('/districts/{province_id}', [LocationController::class, 'districts']);
Route::get('/sectors/{district_id}', [LocationController::class, 'sectors']);
