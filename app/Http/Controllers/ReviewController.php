<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Apartment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        \Log::info('Review store called', $request->all());

        try {
            // Валідація
            $request->validate([
                'apartment_id' => 'required|exists:apartments,id',
                'rating' => 'required|integer|min:1|max:5',
                'comment' => 'required|string|min:10|max:1000',
            ]);

            // Перевірка чи користувач бронював цю квартиру
            $hasBooking = \App\Models\Booking::where('user_id', Auth::id())
                ->where('apartment_id', $request->apartment_id)
                ->where('status', 'confirmed')
                ->exists();

            if (!$hasBooking) {
                return back()->with('error', 'Ви можете залишати відгуки тільки після бронювання квартири.');
            }

            // Перевірка чи вже залишав відгук
            $existingReview = Review::where('user_id', Auth::id())
                ->where('apartment_id', $request->apartment_id)
                ->exists();

            if ($existingReview) {
                return back()->with('error', 'Ви вже залишили відгук для цієї квартири.');
            }

            // Створення відгуку
            Review::create([
                'user_id' => Auth::id(),
                'apartment_id' => $request->apartment_id,
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]);

            \Log::info('Review created successfully');

            return back()->with('success', 'Ваш відгук успішно додано!');

        } catch (\Exception $e) {
            \Log::error('Review error: ' . $e->getMessage());
            return back()->with('error', 'Сталася помилка: ' . $e->getMessage());
        }
    }
}
