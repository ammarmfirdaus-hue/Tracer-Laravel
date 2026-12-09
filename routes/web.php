<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:public-web')->group(function () {
    Route::get('/', [LandingController::class, 'index'])->name('landing');
    Route::get('/auth/login', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/auth/admin', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::get('/auth/register', [AuthController::class, 'showRegister'])->name('register');
});

Route::middleware('throttle:auth-strict')->group(function () {
    Route::post('/auth/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/auth/admin', [AuthController::class, 'adminLogin'])->name('admin.login.submit');
    Route::post('/auth/register', [AuthController::class, 'register'])->name('register.submit');
    Route::post('/auth/logout', [AuthController::class, 'logout'])->name('logout');
});

// Placeholder dashboard routes until Phase 4 & 5
Route::middleware(['auth', 'role:alumni', 'throttle:alumni-actions'])->group(function () {
    Route::get('/alumni', fn () => response('Alumni Dashboard', 200))->name('alumni.dashboard');
});

Route::middleware(['auth', 'role:admin,kepsek', 'throttle:admin-crud'])->group(function () {
    Route::get('/admin', fn () => response('Admin Dashboard', 200))->name('admin.dashboard');
});
