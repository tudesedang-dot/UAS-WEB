<?php

use App\Http\Controllers\CarController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminCarController;

use App\Http\Controllers\LoginController;

Route::get('/', [CarController::class, 'index'])->name('cars.index');
Route::get('/cars/{id}', [CarController::class, 'show'])->name('cars.show');

// Auth Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin Routes (Protected)
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/cars/create', [AdminCarController::class, 'create'])->name('admin.cars.create');
    Route::post('/admin/cars', [AdminCarController::class, 'store'])->name('admin.cars.store');
});