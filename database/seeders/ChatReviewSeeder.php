<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Chat;
use App\Models\Review;
use App\Models\Booking;
use App\Models\Car;
use App\Models\User;
use App\Models\Driver;
use Illuminate\Support\Facades\DB;

class ChatReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing data
        Chat::truncate();
        Review::truncate();

        // Get existing data
        $bookings = Booking::with(['car', 'user', 'driver'])->get();
        $cars = Car::all();
        $users = User::where('role', 'user')->get();
        $drivers = Driver::all();

        if ($bookings->isEmpty() || $cars->isEmpty()) {
            $this->command->info('No bookings or cars found. Please run other seeders first.');
            return;
        }

        // Create chat messages
        foreach ($bookings as $booking) {
            if ($booking->driver) {
                // Admin to Driver messages
                Chat::create([
                    'booking_id' => $booking->id,
                    'sender_id' => 1, // Admin user
                    'sender_type' => 'admin',
                    'receiver_id' => $booking->driver_id,
                    'receiver_type' => 'driver',
                    'message' => 'Halo driver, booking #' . $booking->id . ' sudah dikonfirmasi. Silakan siapkan kendaraan.',
                    'message_type' => 'text',
                    'is_read' => false,
                    'created_at' => now()->subHours(2),
                ]);

                // Driver to Admin messages
                Chat::create([
                    'booking_id' => $booking->id,
                    'sender_id' => $booking->driver_id,
                    'sender_type' => 'driver',
                    'receiver_id' => 1, // Admin user
                    'receiver_type' => 'admin',
                    'message' => 'Baik admin, kendaraan sudah siap. Saya akan menjemput customer di ' . $booking->pickup_location,
                    'message_type' => 'text',
                    'is_read' => true,
                    'created_at' => now()->subHours(1),
                ]);

                // Admin to Driver follow-up
                Chat::create([
                    'booking_id' => $booking->id,
                    'sender_id' => 1, // Admin user
                    'sender_type' => 'admin',
                    'receiver_id' => $booking->driver_id,
                    'receiver_type' => 'driver',
                    'message' => 'Terima kasih driver. Pastikan customer puas dengan pelayanan.',
                    'message_type' => 'text',
                    'is_read' => false,
                    'created_at' => now()->subMinutes(30),
                ]);
            }
        }

        // Create reviews
        foreach ($bookings as $booking) {
            if ($booking->car && $users->isNotEmpty()) {
                $user = $users->random();
                
                Review::create([
                    'car_id' => $booking->car_id,
                    'user_id' => $user->id,
                    'username' => $user->name ?? 'Customer',
                    'rating' => rand(3, 5), // Random rating 3-5
                    'review_date' => now()->subDays(rand(1, 30))->format('Y-m-d'),
                    'review_text' => 'Pelayanan sangat memuaskan. Kendaraan bersih dan driver ramah. Recommended!',
                    'status' => 1, // approved
                    'created_at' => now()->subDays(rand(1, 30)),
                ]);
            }
        }

        // Create some pending reviews
        foreach ($cars->take(2) as $car) {
            if ($users->isNotEmpty()) {
                $user = $users->random();
                
                Review::create([
                    'car_id' => $car->id,
                    'user_id' => $user->id,
                    'username' => $user->name ?? 'Customer',
                    'rating' => rand(1, 5),
                    'review_date' => now()->subDays(rand(1, 7))->format('Y-m-d'),
                    'review_text' => 'Pengalaman rental yang biasa saja. Ada beberapa hal yang perlu diperbaiki.',
                    'status' => 0, // pending
                    'created_at' => now()->subDays(rand(1, 7)),
                ]);
            }
        }

        $this->command->info('Chat and Review data seeded successfully!');
        $this->command->info('Chat messages created: ' . Chat::count());
        $this->command->info('Reviews created: ' . Review::count());
    }
}
