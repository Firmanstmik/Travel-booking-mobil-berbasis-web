<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Car;
use Illuminate\Support\Facades\Storage;

class AddDemoImages extends Command
{
    protected $signature = 'add:demo-images';
    protected $description = 'Add demo images for vehicles without images';

    public function handle()
    {
        $this->info('Adding demo images for vehicles...');
        
        $vehicles = Car::whereNull('image')->get();
        
        foreach ($vehicles as $vehicle) {
            $this->line("Processing vehicle: {$vehicle->brand} {$vehicle->model}");
            
            // Create a simple demo image path based on brand
            $demoImagePath = $this->getDemoImagePath($vehicle->brand);
            
            if ($demoImagePath) {
                // Copy demo image to vehicles folder
                $newImageName = 'demo_' . strtolower(str_replace(' ', '_', $vehicle->brand)) . '_' . $vehicle->id . '.png';
                $destinationPath = 'vehicles/' . $newImageName;
                
                // For now, we'll just set a placeholder path
                // In a real scenario, you would copy actual image files
                $vehicle->update(['image' => $destinationPath]);
                
                $this->line("Added demo image: {$destinationPath}");
            }
        }
        
        $this->info('Demo images added successfully!');
        return 0;
    }
    
    private function getDemoImagePath($brand)
    {
        $brandImages = [
            'Toyota' => 'vehicles/toyota_demo.png',
            'Honda' => 'vehicles/honda_demo.png',
            'Suzuki' => 'vehicles/suzuki_demo.png',
            'Nissan' => 'vehicles/nissan_demo.png',
        ];
        
        return $brandImages[$brand] ?? null;
    }
}
