<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Apartment extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'location',
        'price',
        'available_from',
        'rooms',
        'bathrooms',
        'area',
        'has_wifi',
        'has_parking',
        'has_kitchen',
        'city'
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
