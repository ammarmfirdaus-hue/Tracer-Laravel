<?php

use App\Http\Controllers\Admin\AngkatanController as AdminAngkatanController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\JurusanController as AdminJurusanController;
use App\Http\Controllers\Admin\PerusahaanController as AdminPerusahaanController;
use App\Http\Controllers\Admin\TempatMagangController as AdminTempatMagangController;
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
    Route::get('/admin', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // Angkatan
    Route::get('/angkatan', [AdminAngkatanController::class, 'index'])->name('admin.angkatan.index');
    Route::get('/angkatan/create', [AdminAngkatanController::class, 'create'])->name('admin.angkatan.create');
    Route::post('/angkatan/store', [AdminAngkatanController::class, 'store'])->name('admin.angkatan.store');
    Route::get('/angkatan/edit/{id}', [AdminAngkatanController::class, 'edit'])->name('admin.angkatan.edit');
    Route::post('/angkatan/update/{id}', [AdminAngkatanController::class, 'update'])->name('admin.angkatan.update');
    Route::delete('/angkatan/delete/{id}', [AdminAngkatanController::class, 'destroy'])->name('admin.angkatan.destroy');

    // Jurusan
    Route::get('/jurusan', [AdminJurusanController::class, 'index'])->name('admin.jurusan.index');
    Route::get('/jurusan/create', [AdminJurusanController::class, 'create'])->name('admin.jurusan.create');
    Route::post('/jurusan/store', [AdminJurusanController::class, 'store'])->name('admin.jurusan.store');
    Route::get('/jurusan/edit/{id}', [AdminJurusanController::class, 'edit'])->name('admin.jurusan.edit');
    Route::post('/jurusan/update/{id}', [AdminJurusanController::class, 'update'])->name('admin.jurusan.update');
    Route::delete('/jurusan/delete/{id}', [AdminJurusanController::class, 'destroy'])->name('admin.jurusan.destroy');

    // Tempat Magang LN
    Route::get('/tempatmagang', [AdminTempatMagangController::class, 'index'])->name('admin.magang.index');
    Route::get('/tempatmagang/create', [AdminTempatMagangController::class, 'create'])->name('admin.magang.create');
    Route::post('/tempatmagang/store', [AdminTempatMagangController::class, 'store'])->name('admin.magang.store');
    Route::get('/tempatmagang/edit/{id}', [AdminTempatMagangController::class, 'edit'])->name('admin.magang.edit');
    Route::post('/tempatmagang/update/{id}', [AdminTempatMagangController::class, 'update'])->name('admin.magang.update');
    Route::delete('/tempatmagang/delete/{id}', [AdminTempatMagangController::class, 'destroy'])->name('admin.magang.destroy');

    // Perusahaan
    Route::get('/admin_perusahaan', [AdminPerusahaanController::class, 'index'])->name('admin.perusahaan.index');
    Route::get('/admin_perusahaan/create', [AdminPerusahaanController::class, 'create'])->name('admin.perusahaan.create');
    Route::post('/admin_perusahaan/store', [AdminPerusahaanController::class, 'store'])->name('admin.perusahaan.store');
    Route::get('/admin_perusahaan/edit/{id}', [AdminPerusahaanController::class, 'edit'])->name('admin.perusahaan.edit');
    Route::post('/admin_perusahaan/update/{id}', [AdminPerusahaanController::class, 'update'])->name('admin.perusahaan.update');
    Route::delete('/admin_perusahaan/delete/{id}', [AdminPerusahaanController::class, 'destroy'])->name('admin.perusahaan.destroy');
    Route::get('/admin_perusahaan/import', [AdminPerusahaanController::class, 'importView'])->name('admin.perusahaan.import');

    // Placeholders until Phase 6
    Route::get('/admin_alumni', fn () => response('Alumni List', 200))->name('admin.alumni.index');
    Route::get('/admin_kuesioner', fn () => response('Kuesioner List', 200))->name('admin.kuesioner.index');
    Route::get('/admin/laporan', fn () => response('Laporan', 200))->name('admin.laporan');
});

Route::middleware(['auth', 'role:admin,kepsek', 'throttle:admin-heavy'])->group(function () {
    Route::get('/admin_perusahaan/template', [AdminPerusahaanController::class, 'downloadTemplate'])->name('admin.perusahaan.template');
    Route::get('/admin_perusahaan/template-csv', [AdminPerusahaanController::class, 'downloadTemplateCsv'])->name('admin.perusahaan.template.csv');
    Route::post('/admin_perusahaan/import', [AdminPerusahaanController::class, 'importExcel'])->name('admin.perusahaan.import.submit');
});
