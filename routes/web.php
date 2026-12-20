<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PetaController;
use App\Http\Controllers\SekolahController;
use App\Http\Controllers\ProfilSekolahController;
use Illuminate\Support\Facades\Route;

// HALAMAN PUBLIK
Route::controller(PetaController::class)->group(function () {

    // Peta utama
    Route::get('/', 'index')->name('peta.index');

    // Data GeoJSON sekolah
    Route::get('/data/sekolah', 'geojson')->name('peta.data');

    // Pencarian sekolah
    Route::get('/pencarian', 'cari')->name('peta.cari');

    // Klaster sekolah
    Route::get('/klaster', 'klaster')->name('peta.klaster');

    // Peta panas
    Route::get('/peta-panas', 'panas')->name('peta.panas');

    // Wilayah sekolah
    Route::get('/wilayah', 'wilayah')->name('peta.wilayah');

    // Rute sekolah
    Route::get('/rute', 'rute')->name('peta.rute');

    // Cek lokasi dan alamat
    Route::get('/cek-alamat', 'alamat')->name('peta.alamat');
});

// HALAMAN TAMU
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1');
});

// PENGGUNA YANG SUDAH LOGIN
Route::middleware('auth')->group(function () {

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // DASHBOARD
    Route::get('/dashboard', DashboardController::class)
        ->name('dashboard');

    // KHUSUS ADMIN
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {
            Route::resource('users', UserController::class)
                ->except(['show']);
        });

    // KHUSUS DINAS PENDIDIKAN
    Route::middleware('role:dinas')
        ->prefix('dinas')
        ->name('dinas.')
        ->group(function () {
            Route::resource('sekolah', SekolahController::class)
                ->only(['index', 'create', 'store', 'destroy']);
        });

    // DINAS DAN SEKOLAH
    Route::middleware('role:dinas,sekolah')->group(function () {

        // EDIT DATA SEKOLAH
        Route::get(
            'sekolah/{sekolah}/edit',
            [SekolahController::class, 'edit']
        )->name('sekolah.edit');

        Route::put(
            'sekolah/{sekolah}',
            [SekolahController::class, 'update']
        )->name('sekolah.update');

        // PROFIL SEKOLAH
        Route::get(
            'sekolah/{sekolah}/profil',
            [ProfilSekolahController::class, 'edit']
        )->name('admin.sekolah.profil.edit');

        Route::put(
            'sekolah/{sekolah}/profil',
            [ProfilSekolahController::class, 'update']
        )->name('admin.sekolah.profil.update');
    });
});