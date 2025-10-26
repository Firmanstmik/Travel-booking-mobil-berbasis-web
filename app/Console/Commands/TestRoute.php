<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Car;
use Illuminate\Support\Facades\Route;

class TestRoute extends Command
{
    protected $signature = 'test:route {vehicle_id}';
    protected $description = 'Test route for a specific vehicle';

    public function handle()
    {
        $vehicleId = $this->argument('vehicle_id');
        
        $this->info("Testing route for vehicle ID: {$vehicleId}");
        
        $vehicle = Car::find($vehicleId);
        if (!$vehicle) {
            $this->error("Vehicle with ID {$vehicleId} not found");
            return 1;
        }
        
        $this->line("Vehicle found: {$vehicle->brand} {$vehicle->model}");
        
        // Test route generation
        try {
            $route = route('admin.vehicles.destroy', $vehicle);
            $this->line("Route generated: {$route}");
            
            // Test URL generation
            $url = url("/admin/vehicles/{$vehicleId}");
            $this->line("URL generated: {$url}");
            
        } catch (\Exception $e) {
            $this->error("Error generating route: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
}
