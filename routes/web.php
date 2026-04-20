<?php

use Illuminate\Support\Facades\Route;

// admin
use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\SoalController;
use App\Http\Controllers\admin\PendaftarController;

// Auth
use App\Http\Controllers\Auth\MabaAuthController;
use App\Http\Controllers\Auth\AuthController;

// Users
use App\Http\Controllers\user\MahasiswaController;
use App\Http\Controllers\user\UjianController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\RegistrationController;


Route::get('/', function () {
    return view('auth.login');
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

Route::get('/maba/login', [MabaAuthController::class, 'showLoginForm'])->name('maba.login');
Route::get('/maba/login-page', [MabaAuthController::class, 'OshowLoginForm'])->name('O-maba.login');
Route::post('/maba/login', [MabaAuthController::class, 'login'])->name('maba.login.process');

// middleware admin/user

Route::middleware('auth')->group(function () {
    Route::get('/maba', [MabaAuthController::class, 'dashboard'])->name('maba.home');


    // --- GRUP ADMIN ---
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        // RESOURCE
        Route::resource('soal', SoalController::class);
        Route::resource('pendaftar', PendaftarController::class);
        Route::get('/verifications', [AdminController::class, 'verifications'])->name('verifications.index');
        Route::get('/verifications/{id}', [AdminController::class, 'showVerification'])->name('verifications.show');
        Route::post('/verifications/{id}/approve', [AdminController::class, 'approveVerification'])->name('verifications.approve');
        Route::post('/verifications/{id}/reject', [AdminController::class, 'rejectVerification'])->name('verifications.reject');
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

        Route::get('/registration', [PendaftaranController::class, 'stepper'])->name('registration.stepper');
        Route::get('/registration/personal-data', [PendaftaranController::class, 'createPersonalData'])->name('registration.personal-data');
        Route::post('/registration/personal-data', [PendaftaranController::class, 'storePersonalData'])->name('registration.personal-data.store');
        Route::get('/registration/result', [PendaftaranController::class, 'showResult'])->name('registration.result');
        Route::get('/registration/verification', [PendaftaranController::class, 'showVerification'])->name('registration.verification');
        Route::post('/registration/verification', [PendaftaranController::class, 'storeVerification'])->name('registration.verification.store');

        Route::post('/isidata', [MahasiswaController::class, 'storeFrom'])->name('isidata.store');
        Route::get('/mahasiswa', [PendaftaranController::class, 'stepper'])->name('mahasiswa');
    });

});
