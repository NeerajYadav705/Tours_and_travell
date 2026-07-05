<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Front\HomeController;
use App\Http\Controllers\Front\AboutController;
use App\Http\Controllers\Front\DestinationController;
use App\Http\Controllers\Front\TourController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');

// Destination Routes
Route::get('/destination', [DestinationController::class, 'index'])->name('destination');
Route::get('/destination/{slug}', [DestinationController::class, 'details'])->name('destination.details');

// Tour Routes
Route::get('/tours', [TourController::class, 'index'])->name('tours');
Route::get('/tour/{slug}', [TourController::class, 'details'])->name('tour.details');