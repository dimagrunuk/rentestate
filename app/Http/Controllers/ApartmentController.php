<?php

namespace App\Http\Controllers;

use App\Models\Apartment;
use Illuminate\Http\Request;

class ApartmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Apartment::query();

        // Пошук за назвою, адресою або описом
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                    ->orWhere('location', 'like', '%' . $request->search . '%') // ← ТЕПЕР location
                    ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }
        // Фільтр по місту
        if ($request->has('city') && $request->city) {
            $query->where('city', $request->city);
        }

        // Фільтр по максимальній ціні
        if ($request->has('max_price') && $request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        // Фільтр по мінімальній кількості кімнат
        if ($request->has('min_rooms') && $request->min_rooms) {
            $query->where('rooms', '>=', $request->min_rooms);
        }

        // Фільтр по Wi-Fi
        if ($request->has('has_wifi') && $request->has_wifi) {
            $query->where('has_wifi', true);
        }

        // Фільтр по парковці
        if ($request->has('has_parking') && $request->has_parking) {
            $query->where('has_parking', true);
        }

        // Фільтр по кухні
        if ($request->has('has_kitchen') && $request->has_kitchen) {
            $query->where('has_kitchen', true);
        }

        // Сортування
        $sort = $request->get('sort', 'created_at');
        $order = $request->get('order', 'desc');
        $query->orderBy($sort, $order);

        $apartments = $query->paginate(12);

        return view('apartments.index', compact('apartments'));
    }

    public function show($id)
    {
        $apartment = Apartment::findOrFail($id);
        return view('apartments.show', compact('apartment'));
    }
}
