<?php

namespace Database\Seeders;

use App\Models\Apartment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ApartmentSeeder extends Seeder
{
    public function run(): void
    {
        $apartments = [
            [
                'title' => 'Гарна квартира в центрі Києва',
                'description' => 'Комфортна 2-кімнатна квартира з видом на місто',
                'address' => 'вул. Хрещатик, 1, Київ',
                'location' => 'Київ, Україна',
                'price' => 1500,
                'rooms' => 2,
                'bathrooms' => 1,
                'area' => 65,
                'has_wifi' => true,
                'has_parking' => false,
                'has_kitchen' => true,
                'city' => 'Київ'
            ],
            [
                'title' => 'Студія біля метро',
                'description' => 'Сучасна студія з євроремонтом',
                'address' => 'вул. Львівська, 25, Львів',
                'location' => 'Львів, Україна',
                'price' => 1200,
                'rooms' => 1,
                'bathrooms' => 1,
                'area' => 35,
                'has_wifi' => true,
                'has_parking' => true,
                'has_kitchen' => true,
                'city' => 'Львів'
            ],
            [
                'title' => 'Затишна 3-кімнатна квартира',
                'description' => 'Простора квартира для сім ї',
                'address' => 'пр. Перемоги, 10, Київ',
                'location' => 'Київ, Україна',
                'price' => 2200,
                'rooms' => 3,
                'bathrooms' => 2,
                'area' => 85,
                'has_wifi' => true,
                'has_parking' => true,
                'has_kitchen' => true,
                'city' => 'Київ'
            ],
            [
                'title' => 'Економ варіант в центрі',
                'description' => 'Невелика квартира для 1-2 осіб',
                'address' => 'вул. Богдана Хмельницького, 15, Київ',
                'location' => 'Київ, Україна',
                'price' => 800,
                'rooms' => 1,
                'bathrooms' => 1,
                'area' => 28,
                'has_wifi' => true,
                'has_parking' => false,
                'has_kitchen' => true,
                'city' => 'Київ'
            ],
            [
                'title' => 'Люкс апартаменти з басейном',
                'description' => 'Розкішні апартаменти з видом на море',
                'address' => 'вул. Приморська, 5, Одеса',
                'location' => 'Одеса, Україна',
                'price' => 3500,
                'rooms' => 2,
                'bathrooms' => 2,
                'area' => 75,
                'has_wifi' => true,
                'has_parking' => true,
                'has_kitchen' => true,
                'city' => 'Одеса'
            ]
        ];

        foreach ($apartments as $apartmentData) {
            Apartment::create($apartmentData);
        }
    }
}
