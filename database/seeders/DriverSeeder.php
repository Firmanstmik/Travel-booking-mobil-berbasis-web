<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Driver;
use App\Models\Car;
use Illuminate\Support\Facades\Hash;

class DriverSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create driver users
        $drivers = [
            [
                'name' => 'John Driver',
                'email' => 'driver@travel.com',
                'password' => Hash::make('driver123'),
                'role' => 'driver',
                'driver_data' => [
                    'phone' => '081234567890',
                    'address' => 'Jl. Driver No. 1, Jakarta',
                    'license_number' => 'SIM-A-123456',
                    'license_expiry' => '2025-12-31',
                    'bio' => 'Professional driver with 5 years experience',
                    'languages' => ['Indonesian', 'English'],
                    'specialties' => ['City Driving', 'Long Distance'],
                    'status' => 'active',
                    'rating' => 4.8
                ]
            ],
            [
                'name' => 'Sarah Driver',
                'email' => 'sarah@travel.com',
                'password' => Hash::make('driver123'),
                'role' => 'driver',
                'driver_data' => [
                    'phone' => '081234567891',
                    'address' => 'Jl. Driver No. 2, Jakarta',
                    'license_number' => 'SIM-A-123457',
                    'license_expiry' => '2025-12-31',
                    'bio' => 'Experienced female driver specializing in family trips',
                    'languages' => ['Indonesian', 'English', 'Mandarin'],
                    'specialties' => ['Family Trips', 'Airport Transfer'],
                    'status' => 'active',
                    'rating' => 4.9
                ]
            ],
            [
                'name' => 'Ahmad Driver',
                'email' => 'ahmad@travel.com',
                'password' => Hash::make('driver123'),
                'role' => 'driver',
                'driver_data' => [
                    'phone' => '081234567892',
                    'address' => 'Jl. Driver No. 3, Jakarta',
                    'license_number' => 'SIM-A-123458',
                    'license_expiry' => '2025-12-31',
                    'bio' => 'Professional driver with excellent customer service',
                    'languages' => ['Indonesian', 'Arabic'],
                    'specialties' => ['City Driving', 'Business Trips'],
                    'status' => 'active',
                    'rating' => 4.7
                ]
            ]
        ];

        foreach ($drivers as $driverInfo) {
            // Check if user already exists
            $user = User::where('email', $driverInfo['email'])->first();
            
            if (!$user) {
                // Create user
                $user = User::create([
                    'name' => $driverInfo['name'],
                    'email' => $driverInfo['email'],
                    'password' => $driverInfo['password'],
                    'role' => $driverInfo['role'],
                    'email_verified_at' => now(),
                ]);
            }

            // Check if driver profile already exists
            $driver = Driver::where('user_id', $user->id)->first();
            
            if (!$driver) {
                // Create driver profile
                $driver = Driver::create([
                    'user_id' => $user->id,
                    'name' => $driverInfo['name'],
                    'email' => $driverInfo['email'],
                    'phone' => $driverInfo['driver_data']['phone'],
                    'address' => $driverInfo['driver_data']['address'],
                    'license_number' => $driverInfo['driver_data']['license_number'],
                    'license_expiry' => $driverInfo['driver_data']['license_expiry'],
                    'bio' => $driverInfo['driver_data']['bio'],
                    'languages' => json_encode($driverInfo['driver_data']['languages']),
                    'specialties' => json_encode($driverInfo['driver_data']['specialties']),
                    'status' => $driverInfo['driver_data']['status'],
                    'rating' => $driverInfo['driver_data']['rating'],
                ]);
            }

            // Assign some cars to drivers if not already assigned
            $cars = Car::whereNull('driver_id')->take(2)->get();
            foreach ($cars as $car) {
                $car->update(['driver_id' => $driver->id]);
            }
        }

        // Create admin user if not exists
        $adminUser = User::where('email', 'admin@travel.com')->first();
        if (!$adminUser) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@travel.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);
        }

        $this->command->info('Driver users and admin user created successfully!');
        $this->command->info('Driver credentials: driver@travel.com / driver123');
        $this->command->info('Admin credentials: admin@travel.com / admin123');
    }
}
