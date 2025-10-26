<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Car;
use App\Http\Controllers\Admin\VehicleController;
use Illuminate\Http\Request;

class TestDirectDelete extends Command
{
    protected $signature = 'test:direct-delete {vehicle_id}';
    protected $description = 'Test direct delete for a specific vehicle';

    public function handle()
    {
        $vehicleId = $this->argument('vehicle_id');
        
        $this->info("Testing direct delete for vehicle ID: {$vehicleId}");
        
        $vehicle = Car::find($vehicleId);
        if (!$vehicle) {
            $this->error("Vehicle with ID {$vehicleId} not found");
            return 1;
        }
        
        $this->line("Vehicle found: {$vehicle->brand} {$vehicle->model}");
        
        // Check if vehicle has active bookings
        $activeBookings = $vehicle->bookings()->whereIn('status', ['pending', 'confirmed', 'ongoing'])->count();
        $this->line("Active bookings: {$activeBookings}");
        
        if ($activeBookings > 0) {
            $this->error("Cannot delete - has active bookings");
            return 1;
        }
        
        // Test controller method directly
        try {
            $controller = new VehicleController();
            $request = new Request();
            
            // Simulate the destroy method
            $this->line("Attempting to delete vehicle...");
            
            // Delete image if exists
            if ($vehicle->image && \Storage::disk('public')->exists($vehicle->image)) {
                \Storage::disk('public')->delete($vehicle->image);
                $this->line("Image deleted from storage");
            }
            
            // Delete from database
            $vehicle->delete();
            $this->info("Vehicle successfully deleted!");
            
        } catch (\Exception $e) {
            $this->error("Error deleting vehicle: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
}
