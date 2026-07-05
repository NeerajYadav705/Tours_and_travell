<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\TourController;

Route::prefix('admin')->name('admin.')->group(function () {
    
    // Guest Routes (Login)
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });
    
    // Authenticated Routes
    Route::middleware(['admin.auth'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        
        // Tour Management Routes
        Route::get('/tours', [TourController::class, 'index'])->name('tours.index');
        Route::get('/tours/create', [TourController::class, 'create'])->name('tours.create');
        Route::post('/tours', [TourController::class, 'store'])->name('tours.store');
        Route::get('/tours/{id}/edit', [TourController::class, 'edit'])->name('tours.edit');
        Route::put('/tours/{id}', [TourController::class, 'update'])->name('tours.update');
        Route::delete('/tours/{id}', [TourController::class, 'destroy'])->name('tours.destroy');
    });
});