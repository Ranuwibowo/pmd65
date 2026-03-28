<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\SoalController;
use App\Http\Controllers\admin\PendaftarController;
use App\Http\Controllers\user\MahasiswaController;
use App\Http\Controllers\user\UjianController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\AuthController;




Route::get('/', function () {
    return view('welcome');
});

// Registration (public)
Route::controller(RegistrationController::class)->group(function () {
    Route::get('register', 'ShowFrom')->name('register');
    Route::post('register', 'procesFrom')->name('register.process');
});

// Auth
Route::controller(AuthController::class)->group(function () {
    Route::get('login', 'showLoginForm')->name('login');
    Route::post('login', 'login')->name('login.process');
    Route::get('logout', 'logout')->name('logout');
    Route::post('login_ujian', 'login_ujian')->name('users.ujian.auth');

});


Route::prefix('users')->name('users.')->group(function () {
    Route::view('/login_ujian', 'users.login-ujian')->name('ujian.login');
});
// middleware admin/user

Route::middleware('auth')->group(function () {

    // --- GRUP ADMIN ---
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        // RESOURCE
        Route::resource('soal', SoalController::class);
        Route::resource('pendaftar', PendaftarController::class);
    });

    // --- GRUP USERS ---
Route::prefix('users')->name('users.')->group(function () {
    Route::view('/isidata', 'users.isidata')->name('isidata');

    // AUTH UJIAN
    Route::middleware('ujian.auth')->group(function () {
            Route::get('/ujian', [UjianController::class, 'index'])->name('ujian');
            Route::post('/ujian/start', [UjianController::class, 'start'])->name('ujian.start');
            Route::post('/ujian/submit', [UjianController::class, 'submit'])->name('ujian.submit');
        });
        Route::post('/isidata', [MahasiswaController::class, 'storeFrom'])->name('isidata.store');
            Route::get('/mahasiswa', [MahasiswaController::class, 'stepper'])->name('mahasiswa');
    // Route::controller('users', 'UserController');
    });

});
