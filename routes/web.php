<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('register', [RegistrationController::class, 'ShowFrom'])
    ->name('register');

Route::post('register', [RegistrationController::class, 'procesFrom'])
    ->name('register.process');

Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.process');
Route::get('logout', [AuthController::class, 'logout'])->name('logout');

Route::resource('students', MahasiswaController::class)->middleware('auth');

Route::get('dashboard', function () {
    return view('components.dashboard');
})->middleware('auth')->name('dashboard'); 
Route::get('user', function () {
    return view('user');
})->middleware('auth');

Route::get('admin/soal', function () {
    return view('admin.soal');
})->middleware('auth')->name('admin.soal');