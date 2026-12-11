<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssetCategoryController;
use App\Http\Controllers\LocationController;

// Halaman utama
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('assets.index')
        : redirect()->route('login');
});

// Login dan Register
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

});

// Halaman yang harus login
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Data Aset
    Route::resource('assets', AssetController::class);

    // Kategori Aset
    Route::resource('categories', AssetCategoryController::class);

    // Lokasi Penyimpanan
Route::resource('locations', LocationController::class);

});
