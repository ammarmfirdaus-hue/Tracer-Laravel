<?php

use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:public-web')->group(function () {
    Route::get('/', [LandingController::class, 'index'])->name('landing');
});

// Placeholder named routes used by landing until Phase 3-5 controllers are wired
Route::get('/auth/login', fn () => redirect('/'))->name('login');
Route::get('/auth/admin', fn () => redirect('/'))->name('admin.login');
Route::post('/auth/logout', fn () => redirect('/'))->name('logout');
Route::get('/alumni', fn () => redirect('/'))->name('alumni.dashboard');
Route::get('/admin', fn () => redirect('/'))->name('admin.dashboard');
