<?php

use App\Http\Controllers\Alumni\DashboardController as AlumniDashboardController;
use App\Http\Controllers\Alumni\KuesionerController as AlumniKuesionerController;
use App\Http\Controllers\Alumni\ProfileController as AlumniProfileController;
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

Route::middleware(['auth', 'role:alumni', 'throttle:alumni-actions'])->group(function () {
    Route::get('/alumni', [AlumniDashboardController::class, 'index'])->name('alumni.dashboard');
    Route::get('/profile/detail', [AlumniProfileController::class, 'detail'])->name('alumni.profile.detail');
    Route::get('/profile/edit', [AlumniProfileController::class, 'edit'])->name('alumni.profile.edit');
    Route::post('/profile/update', [AlumniProfileController::class, 'update'])->name('alumni.profile.update');

    Route::get('/kuesioner', [AlumniKuesionerController::class, 'index'])->name('alumni.kuesioner');
    Route::post('/kuesioner/simpan', [AlumniKuesionerController::class, 'store'])->name('alumni.kuesioner.store');
    Route::get('/kuesioner/edit/{id_kuesioner}', [AlumniKuesionerController::class, 'edit'])->name('alumni.kuesioner.edit');
    Route::post('/kuesioner/update/{id_kuesioner}', [AlumniKuesionerController::class, 'update'])->name('alumni.kuesioner.update');
});

Route::middleware(['auth', 'role:admin,kepsek', 'throttle:admin-crud'])->group(function () {
    Route::get('/admin', fn () => response('Admin Dashboard', 200))->name('admin.dashboard');
});
