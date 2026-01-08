<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Driver;
use App\Models\Car;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Rating;
use App\Models\Chat;
use Illuminate\Support\Facades\Hash;

class DemoAccountsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User (if not exists)
        $admin = User::updateOrCreate(
            ['email' => 'admin@travel.com'],
            [
                'name' => 'Admin Travel',
                'password' => 'admin123',
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Create Driver User (if not exists)
        $driverUser = User::updateOrCreate(
            ['email' => 'driver@travel.com'],
            [
                'name' => 'Driver John',
                'password' => 'driver123',
                'role' => 'driver',
                'email_verified_at' => now(),
            ]
        );

        // Create Driver Profile (if not exists)
        $driver = Driver::updateOrCreate(
            ['email' => 'driver@travel.com'],
            [
                'name' => 'John Driver',
                'phone' => '+6281234567890',
                'license_number' => 'SIM123456789',
                'license_expiry' => now()->addYears(2),
                'address' => 'Jl. Driver No. 123, Jakarta',
                'status' => 'available',
                'rating' => 4.5,
                'bio' => 'Professional driver with 5 years experience',
                'languages' => ['Indonesian', 'English'],
                'specialties' => ['City Tours', 'Airport Transfer'],
                'is_active' => true,
                'user_id' => $driverUser->id,
            ]
        );

        // Create Demo Cars
        $cars = [
            [
                'brand' => 'Toyota',
                'model' => 'Avanza',
                'type' => 'mpv',
                'status' => 'Tersedia',
                'rating' => 4.2,
                'seats' => 7,
                'price_per_hour' => 150000,
                'slug' => 'toyota-avanza',
                'description' => 'Comfortable MPV for family trips',
                'year' => 2022,
                'fuel_type' => 'petrol',
                'transmission' => 'manual',
                'features' => ['AC', 'Power Steering', 'USB Charger'],
                'is_available' => true,
                'driver_id' => $driver->id,
            ],
            [
                'brand' => 'Honda',
                'model' => 'Civic',
                'type' => 'sedan',
                'status' => 'Tersedia',
                'rating' => 4.5,
                'seats' => 5,
                'price_per_hour' => 200000,
                'slug' => 'honda-civic',
                'description' => 'Luxury sedan for business trips',
                'year' => 2023,
                'fuel_type' => 'petrol',
                'transmission' => 'automatic',
                'features' => ['AC', 'Power Steering', 'Bluetooth', 'GPS'],
                'is_available' => true,
                'driver_id' => $driver->id,
            ],
            [
                'brand' => 'Suzuki',
                'model' => 'Ertiga',
                'type' => 'mpv',
                'status' => 'Tersedia',
                'rating' => 4.0,
                'seats' => 7,
                'price_per_hour' => 120000,
                'slug' => 'suzuki-ertiga',
                'description' => 'Economical MPV for group travel',
                'year' => 2021,
                'fuel_type' => 'petrol',
                'transmission' => 'manual',
                'features' => ['AC', 'Power Steering'],
                'is_available' => true,
                'driver_id' => $driver->id,
            ],
        ];

        foreach ($cars as $carData) {
            Car::firstOrCreate(
                ['slug' => $carData['slug']],
                $carData
            );
        }

        // Create Demo Customers
        $customers = [
            [
                'name' => 'Customer One',
                'email' => 'customer1@example.com',
                'password' => Hash::make('password'),
                'role' => 'user',
                'email_verified_at' => now(),
            ],
            [
                'name' => 'Customer Two',
                'email' => 'customer2@example.com',
                'password' => Hash::make('password'),
                'role' => 'user',
                'email_verified_at' => now(),
            ],
        ];

        $customerUsers = [];
        foreach ($customers as $customerData) {
            $customerUsers[] = User::firstOrCreate(
                ['email' => $customerData['email']],
                $customerData
            );
        }

        // Create Demo Bookings
        $bookings = [
            [
                'car_id' => 1,
                'driver_id' => $driver->id,
                'customer_name' => 'Customer One',
                'customer_phone' => '+6281111111111',
                'customer_email' => 'customer1@example.com',
                'pickup_location' => 'Jakarta Airport',
                'destination_location' => 'Hotel Grand Indonesia',
                'pickup_date' => now()->addDays(1),
                'pickup_time' => '10:00',
                'duration_hours' => 2,
                'notes' => 'Please be on time',
                'payment_method' => 'transfer',
                'total_price' => 300000,
                'status' => 'confirmed',
                'order_id' => 'ORD001',
                'payment_status' => 'success',
                'paid_at' => now(),
            ],
            [
                'car_id' => 2,
                'driver_id' => $driver->id,
                'customer_name' => 'Customer Two',
                'customer_phone' => '+6282222222222',
                'customer_email' => 'customer2@example.com',
                'pickup_location' => 'Hotel Plaza Indonesia',
                'destination_location' => 'Mall Kelapa Gading',
                'pickup_date' => now()->addDays(2),
                'pickup_time' => '14:00',
                'duration_hours' => 4,
                'notes' => 'Shopping trip',
                'payment_method' => 'qris',
                'total_price' => 800000,
                'status' => 'pending',
                'order_id' => 'ORD002',
                'payment_status' => 'pending',
            ],
            [
                'car_id' => 3,
                'driver_id' => $driver->id,
                'customer_name' => 'Customer One',
                'customer_phone' => '+6281111111111',
                'customer_email' => 'customer1@example.com',
                'pickup_location' => 'Bandung Station',
                'destination_location' => 'Lembang',
                'pickup_date' => now()->subDays(1),
                'pickup_time' => '09:00',
                'duration_hours' => 6,
                'notes' => 'Day trip to Lembang',
                'payment_method' => 'transfer',
                'total_price' => 720000,
                'status' => 'completed',
                'order_id' => 'ORD003',
                'payment_status' => 'success',
                'paid_at' => now()->subDays(1),
            ],
        ];

        $bookingIds = [];
        foreach ($bookings as $bookingData) {
            $booking = Booking::firstOrCreate(
                ['order_id' => $bookingData['order_id']],
                $bookingData
            );
            $bookingIds[] = $booking->id;
        }

        // Create Demo Payments
        $payments = [
            [
                'booking_id' => 1,
                'amount' => 300000,
                'payment_method' => 'bank',
                'payment_status' => 'success',
            ],
            [
                'booking_id' => 2,
                'amount' => 800000,
                'payment_method' => 'gopay',
                'payment_status' => 'pending',
            ],
            [
                'booking_id' => 3,
                'amount' => 720000,
                'payment_method' => 'bank',
                'payment_status' => 'success',
            ],
        ];

        foreach ($payments as $paymentData) {
            Payment::firstOrCreate(
                ['booking_id' => $paymentData['booking_id']],
                $paymentData
            );
        }

        // Create Demo Ratings
        $ratings = [
            [
                'booking_id' => 1,
                'user_id' => $customerUsers[0]->id,
                'driver_id' => $driver->id,
                'car_id' => 1,
                'rating' => 5,
                'feedback' => 'Excellent service! Driver was very professional and punctual.',
                'is_public' => true,
            ],
            [
                'booking_id' => 3,
                'user_id' => $customerUsers[0]->id,
                'driver_id' => $driver->id,
                'car_id' => 3,
                'rating' => 4,
                'feedback' => 'Good trip, comfortable car and friendly driver.',
                'is_public' => true,
            ],
        ];

        foreach ($ratings as $ratingData) {
            Rating::firstOrCreate(
                ['booking_id' => $ratingData['booking_id']],
                $ratingData
            );
        }

        // Create Demo Chats
        $chats = [
            [
                'booking_id' => 1,
                'sender_id' => $customerUsers[0]->id,
                'sender_type' => 'user',
                'receiver_id' => $driverUser->id,
                'receiver_type' => 'driver',
                'message' => 'Hello, I will be arriving at 10:00 AM. Please wait at the arrival gate.',
                'message_type' => 'text',
                'is_read' => true,
            ],
            [
                'booking_id' => 1,
                'sender_id' => $driverUser->id,
                'sender_type' => 'driver',
                'receiver_id' => $customerUsers[0]->id,
                'receiver_type' => 'user',
                'message' => 'Sure! I will be there on time. I will be wearing a blue shirt.',
                'message_type' => 'text',
                'is_read' => true,
            ],
            [
                'booking_id' => 2,
                'sender_id' => $customerUsers[1]->id,
                'sender_type' => 'user',
                'receiver_id' => $driverUser->id,
                'receiver_type' => 'driver',
                'message' => 'Hi, can we change the pickup time to 2:30 PM?',
                'message_type' => 'text',
                'is_read' => false,
            ],
        ];

        foreach ($chats as $chatData) {
            Chat::firstOrCreate(
                [
                    'booking_id' => $chatData['booking_id'],
                    'sender_id' => $chatData['sender_id'],
                    'sender_type' => $chatData['sender_type']
                ],
                $chatData
            );
        }

        $this->command->info('Demo accounts created successfully!');
        $this->command->info('Admin: admin@travel.com / admin123');
        $this->command->info('Driver: driver@travel.com / driver123');
        $this->command->info('Customers: customer1@example.com / password, customer2@example.com / password');
    }
}