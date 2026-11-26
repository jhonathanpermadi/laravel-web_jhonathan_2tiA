<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;


// =====================================
// LOGIN DAN LOGOUT
// =====================================

// Halaman Login
Route::get('/login', [AuthController::class, 'index'])
    ->name('login');

// Proses Login
Route::post('/login', [AuthController::class, 'login'])
    ->name('auth.login');

// Proses Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('check.login')
    ->name('auth.logout');


// =====================================
// HALAMAN HOME
// =====================================

Route::get('/', [HomeController::class, 'index']);

Route::get('/home', [HomeController::class, 'index']);

Route::post('/question/store', [QuestionController::class, 'store'])
    ->name('question.store');


// =====================================
// DASHBOARD PUBLIK
// BISA DIAKSES TANPA LOGIN
// =====================================

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');


// =====================================
// HALAMAN YANG WAJIB LOGIN
// =====================================

Route::middleware(['check.login'])->group(function () {

    // =====================================
    // DASHBOARD ADMIN
    // KHUSUS SUPER ADMIN
    // =====================================

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->middleware('check.role:Super Admin')
        ->name('admin.dashboard');


    // =====================================
    // PENGELOLAAN DATA
    // KHUSUS SUPER ADMIN
    // =====================================

    Route::middleware(['check.role:Super Admin'])->group(function () {

        // Data Mahasiswa
        Route::resource('mahasiswa', MahasiswaController::class);

        // CV Mahasiswa
        Route::get('/mahasiswa/{mahasiswa}/cv', [
            MahasiswaController::class,
            'cv'
        ])->name('mahasiswa.cv');

        // Data Pelanggan
        Route::resource('pelanggan', PelangganController::class);

        // Data User
        Route::resource('user', UserController::class);

    });

});
