<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Driver;

class DebugDriverDetail extends Command
{
    protected $signature = 'debug:driver-detail {driver_id}';
    protected $description = 'Debug driver detail page';

    public function handle()
    {
        $driverId = $this->argument('driver_id');
        
        try {
            $this->info("Debugging driver ID: {$driverId}");
            
            // Test driver exists
            $driver = Driver::find($driverId);
            if (!$driver) {
                $this->error("Driver with ID {$driverId} not found");
                return;
            }
            
            $this->info("Driver found: {$driver->name}");
            
            // Test relationships
            $this->info("Testing relationships...");
            
            // Test assignedCars
            try {
                $assignedCars = $driver->assignedCars;
                $this->info("Assigned cars count: " . $assignedCars->count());
            } catch (\Exception $e) {
                $this->error("Error loading assignedCars: " . $e->getMessage());
            }
            
            // Test bookings
            try {
                $bookings = $driver->bookings;
                $this->info("Bookings count: " . $bookings->count());
                
                // Test bookings.user
                foreach ($bookings->take(3) as $booking) {
                    try {
                        $user = $booking->user;
                        $this->info("Booking {$booking->id} user: " . ($user ? $user->name : 'N/A'));
                    } catch (\Exception $e) {
                        $this->error("Error loading booking {$booking->id} user: " . $e->getMessage());
                    }
                }
            } catch (\Exception $e) {
                $this->error("Error loading bookings: " . $e->getMessage());
            }
            
            // Test ratings
            try {
                $ratings = $driver->ratings;
                $this->info("Ratings count: " . $ratings->count());
            } catch (\Exception $e) {
                $this->error("Error loading ratings: " . $e->getMessage());
            }
            
            // Test user
            try {
                $user = $driver->user;
                $this->info("User: " . ($user ? $user->name : 'N/A'));
            } catch (\Exception $e) {
                $this->error("Error loading user: " . $e->getMessage());
            }
            
            $this->info("Debug completed successfully!");
            
        } catch (\Exception $e) {
            $this->error("Error: " . $e->getMessage());
            $this->error("File: " . $e->getFile());
            $this->error("Line: " . $e->getLine());
        }
    }
}