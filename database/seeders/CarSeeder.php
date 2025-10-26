<?php

namespace Database\Seeders;

use App\Models\Car;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data mobil sesuai dengan yang ada di JavaScript
        $cars = [
            [
                'brand' => 'Toyota',
                'model' => 'Camry',
                'type' => 'sedan',
                'status' => 'Tersedia',
                'rating' => 4.8,
                'seats' => 5,
                'price_per_hour' => 150000,
                'slug' => 'toyota-camry',
                'description' => 'Toyota Camry merupakan sedan premium dengan kenyamanan tinggi dan performa yang handal. Cocok untuk perjalanan bisnis dan keluarga.',
                'year' => 2022,
                'fuel_type' => 'petrol',
                'transmission' => 'automatic',
                'features' => ['AC', 'Power Steering', 'Electric Windows', 'Central Lock', 'Audio System', 'Airbags', 'ABS'],
                'is_available' => true,
                'whatsapp_number' => '6281236893055'
            ],
            [
                'brand' => 'Honda',
                'model' => 'CR-V',
                'type' => 'suv',
                'status' => 'Tersedia',
                'rating' => 4.7,
                'seats' => 7,
                'price_per_hour' => 200000,
                'slug' => 'honda-crv',
                'image' => 'public/front/assets/media/cars/tesla2.png',
                'description' => 'Honda CR-V adalah SUV keluarga yang nyaman dengan ruang kabin luas dan fitur keselamatan terdepan.',
                'year' => 2023,
                'fuel_type' => 'petrol',
                'transmission' => 'cvt',
                'features' => ['AC', 'Power Steering', 'Electric Windows', 'Central Lock', 'Audio System', 'Reverse Camera', 'Airbags', 'ABS', 'Cruise Control'],
                'is_available' => true,
                'whatsapp_number' => '6281236893055'
            ],
            [
                'brand' => 'Toyota',
                'model' => 'Alphard',
                'type' => 'mpv',
                'status' => 'Tersedia',
                'rating' => 4.9,
                'seats' => 8,
                'price_per_hour' => 350000,
                'slug' => 'toyota-alphard',
                'description' => 'Toyota Alphard adalah MPV premium dengan interior mewah dan kenyamanan kelas atas. Ideal untuk perjalanan VIP.',
                'year' => 2023,
                'fuel_type' => 'petrol',
                'transmission' => 'automatic',
                'features' => ['AC', 'Power Steering', 'Electric Windows', 'Central Lock', 'Premium Audio System', 'Leather Seats', 'Sunroof', 'Reverse Camera', 'Airbags', 'ABS', 'GPS Navigation'],
                'is_available' => true,
                'whatsapp_number' => '6281236893055'
            ],
            [
                'brand' => 'Mercedes',
                'model' => 'E-Class',
                'type' => 'luxury',
                'status' => 'Tersedia',
                'rating' => 4.9,
                'seats' => 5,
                'price_per_hour' => 500000,
                'slug' => 'mercedes-e-class',
                'description' => 'Mercedes E-Class menawarkan kemewahan dan performa premium dengan teknologi terdepan dan kenyamanan maksimal.',
                'year' => 2023,
                'fuel_type' => 'petrol',
                'transmission' => 'automatic',
                'features' => ['AC', 'Power Steering', 'Electric Windows', 'Central Lock', 'Premium Audio System', 'Leather Seats', 'Heated Seats', 'Sunroof', 'Reverse Camera', 'Airbags', 'ABS', 'GPS Navigation', 'Cruise Control', 'Keyless Entry'],
                'is_available' => true,
                'whatsapp_number' => '6281236893055'
            ],
            [
                'brand' => 'BMW',
                'model' => 'X5',
                'type' => 'luxury',
                'status' => 'Tersedia',
                'rating' => 4.8,
                'seats' => 7,
                'price_per_hour' => 450000,
                'slug' => 'bmw-x5',
                'description' => 'BMW X5 adalah SUV luxury dengan performa tinggi dan teknologi canggih. Memberikan pengalaman berkendara yang luar biasa.',
                'year' => 2022,
                'fuel_type' => 'petrol',
                'transmission' => 'automatic',
                'features' => ['AC', 'Power Steering', 'Electric Windows', 'Central Lock', 'Premium Audio System', 'Leather Seats', 'Heated Seats', 'Sunroof', 'Reverse Camera', 'Airbags', 'ABS', 'GPS Navigation', 'Cruise Control', 'Parking Sensors'],
                'is_available' => true,
                'whatsapp_number' => '6281236893055'
            ],
            [
                'brand' => 'Mitsubishi',
                'model' => 'Xpander',
                'type' => 'mpv',
                'status' => 'Tersedia',
                'rating' => 4.6,
                'seats' => 7,
                'price_per_hour' => 120000,
                'slug' => 'mitsubishi-xpander',
                'description' => 'Mitsubishi Xpander adalah MPV kompak yang cocok untuk keluarga dengan desain modern dan efisiensi bahan bakar yang baik.',
                'year' => 2022,
                'fuel_type' => 'petrol',
                'transmission' => 'manual',
                'features' => ['AC', 'Power Steering', 'Electric Windows', 'Central Lock', 'Audio System', 'USB Port', 'Airbags', 'ABS'],
                'is_available' => true,
                'whatsapp_number' => '6281236893055'
            ]
        ];

        foreach ($cars as $carData) {
            Car::create($carData);
        }

        // Tambah beberapa mobil dummy menggunakan factory
        Car::factory()
            ->count(10)
            ->available()
            ->create();

        // Buat beberapa mobil luxury tambahan
        Car::factory()
            ->count(3)
            ->luxury()
            ->available()
            ->create();

        // Buat beberapa mobil yang tidak tersedia
        Car::factory()
            ->count(5)
            ->unavailable()
            ->create();
    }
}