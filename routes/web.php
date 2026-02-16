<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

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
});

// Resource Mahasiswa
// Route::resource('students', MahasiswaController::class)->middleware('auth');

// middleware admin/user

Route::middleware('auth')->group(function () {

    // --- GRUP ADMIN ---
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
        Route::view('/soal', 'admin.soal')->name('soal');
        Route::view('/maba', 'admin.maba')->name('maba');
    });

    // --- GRUP USERS ---
Route::prefix('users')->name('users.')->group(function () {
    Route::view('/isidata', 'users.isidata')->name('isidata');
    Route::view('/ujian', 'users.ujian')->name('ujian');
            Route::post('/isidata', [MahasiswaController::class, 'storeFrom'])->name('isidata.store');
            Route::get('/mahasiswa', [MahasiswaController::class, 'stepper'])->name('mahasiswa');
    // Route::controller('users', 'UserController');
    });

});
