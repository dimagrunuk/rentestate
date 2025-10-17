<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Apartment extends Model
{
    protected $fillable = [
        'title', 'description', 'location', 'price', 'available_from'
    ];

    // Зв'язок з фотографіями
    public function images(): HasMany
    {
        return $this->hasMany(ApartmentImage::class);
    }

    // Зв'язок з бронюваннями
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    // Зв'язок з відгуками
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
