<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Car;

class TestDeleteFunction extends Command
{
    protected $signature = 'test:delete-function';
    protected $description = 'Test delete function for vehicles';

    public function handle()
    {
        $this->info('Testing delete function...');
        
        $vehicles = Car::all();
        
        foreach ($vehicles as $vehicle) {
            $this->line("Vehicle ID: {$vehicle->id} | Brand: {$vehicle->brand} | Model: {$vehicle->model}");
            
            // Check if vehicle has active bookings
            $activeBookings = $vehicle->bookings()->whereIn('status', ['pending', 'confirmed', 'ongoing'])->count();
            $this->line("Active bookings: {$activeBookings}");
            
            if ($activeBookings > 0) {
                $this->line("❌ Cannot delete - has active bookings");
            } else {
                $this->line("✅ Can be deleted - no active bookings");
            }
            
            $this->line('---');
        }
        
        return 0;
    }
}
