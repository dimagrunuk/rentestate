<?php

namespace Database\Seeders;

use App\Models\Apartment;
use App\Models\ApartmentImage;
use Illuminate\Database\Seeder;

class ApartmentImageSeeder extends Seeder
{
    public function run(): void
    {
        // Спочатку очистимо старі фото
        ApartmentImage::truncate();

        $apartments = Apartment::all();

        // Рандомні фото квартир з Unsplash
        $images = [
            'https://picsum.photos/500/300?random=1',
            'https://picsum.photos/500/300?random=2',
            'https://picsum.photos/500/300?random=3',
            'https://picsum.photos/500/300?random=4',
            'https://picsum.photos/500/300?random=5',
            'https://picsum.photos/500/300?random=6',
        ];

        foreach ($apartments as $apartment) {
            // Додаємо 2-4 випадкових фото для кожної квартири
            $imageCount = rand(2, 4);
            $selectedImages = array_rand($images, $imageCount);

            if (!is_array($selectedImages)) {
                $selectedImages = [$selectedImages];
            }

            foreach ($selectedImages as $imageIndex) {
                ApartmentImage::create([
                    'apartment_id' => $apartment->id,
                    'image_path' => $images[$imageIndex],
                ]);
            }
        }
    }
}
