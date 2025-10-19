<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Apartment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('apartment')->where('user_id', Auth::id())->get();
        return view('bookings.index', compact('bookings'));
    }

    public function store(Request $request)
    {
        \Log::info('Booking attempt', $request->all());

        try {
            // Проста валідація
            $request->validate([
                'apartment_id' => 'required|exists:apartments,id',
                'start_date' => 'required|date|after:today',
                'end_date' => 'required|date|after:start_date',
            ]);

            // Знаходимо квартиру
            $apartment = Apartment::findOrFail($request->apartment_id);

            // Проста перевірка - чи немає будь-яких бронювань на ці дати
            $existingBooking = Booking::where('apartment_id', $apartment->id)
                ->where(function($query) use ($request) {
                    $query->whereBetween('start_date', [$request->start_date, $request->end_date])
                        ->orWhereBetween('end_date', [$request->start_date, $request->end_date]);
                })
                ->exists();

            \Log::info('Existing booking check: ' . ($existingBooking ? 'true' : 'false'));

            if ($existingBooking) {
                \Log::info('Booking conflict detected');
                return back()->with('error', 'На жаль, квартира вже заброньована на ці дати. Спробуйте інші дати.');
            }

            // РОЗРАХУНОК ЦІНИ - ДОДАВ ЦЕЙ БЛОК
            $start = \Carbon\Carbon::parse($request->start_date);
            $end = \Carbon\Carbon::parse($request->end_date);
            $nights = $start->diffInDays($end);
            $totalPrice = $nights * $apartment->price;

            \Log::info("Price calculation: {$nights} nights × {$apartment->price} = {$totalPrice}");

            // Створення бронювання
            $booking = Booking::create([
                'user_id' => Auth::id(),
                'apartment_id' => $apartment->id,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'total_price' => $totalPrice, // Тепер змінна визначена
                'status' => 'confirmed',
            ]);

            \Log::info('Booking created: ' . $booking->id);

            return redirect()->route('bookings.show', $booking->id)
                ->with('success', 'Бронювання успішно створено! Очікуйте підтвердження.');

        } catch (\Exception $e) {
            \Log::error('Booking error: ' . $e->getMessage());
            return back()->with('error', 'Сталася помилка: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $booking = Booking::with(['apartment.images', 'user'])->findOrFail($id);
        return view('bookings.show', compact('booking'));
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);

        // Перевірка чи користувач може видаляти це бронювання
        if ($booking->user_id !== Auth::id()) {
            return back()->with('error', 'Ви не можете видалити це бронювання.');
        }

        // Перевірка чи не минула дата заїзду
        if (now()->greaterThan($booking->start_date)) {
            return back()->with('error', 'Не можна видалити минуле бронювання.');
        }

        $booking->delete();

        return redirect()->route('bookings.index')
            ->with('success', 'Бронювання успішно видалено!');
    }
}
