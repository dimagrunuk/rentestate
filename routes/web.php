<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ApartmentController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ChatController;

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

    //
    Route::get('/chats', [ChatController::class, 'index'])->name('chats.index');
    Route::get('/chat/{user}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{user}/send', [ChatController::class, 'sendMessage'])->name('chat.send');
    Route::get('/chat/{user}/new-messages', [ChatController::class, 'getNewMessages'])->name('chat.new-messages');
    Route::get('/chat/search-users', [ChatController::class, 'searchUsers'])->name('chat.search-users');
});

// Панель
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Auth маршрути (логін/реєстрація)
require __DIR__.'/auth.php';
