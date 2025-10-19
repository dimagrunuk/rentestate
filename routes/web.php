<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApartmentController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ReviewController;

// Головна сторінка
Route::get('/', [ApartmentController::class, 'index'])->name('apartments.index');

// Квартири — відкриті для всіх
Route::resource('apartments', ApartmentController::class);

// Бронювання — тільки для авторизованих користувачів
Route::middleware('auth')->group(function () {
    Route::resource('bookings', BookingController::class)->only(['store', 'index', 'show', 'destroy']);

    // Відгуки — тільки для авторизованих користувачів
    Route::resource('reviews', ReviewController::class)->only(['store']);

    // Профіль
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Панель
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Auth маршрути (логін/реєстрація)
require __DIR__.'/auth.php';
