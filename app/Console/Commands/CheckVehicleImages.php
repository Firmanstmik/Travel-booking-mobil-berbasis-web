<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Car;
use Illuminate\Support\Facades\Storage;

class CheckVehicleImages extends Command
{
    protected $signature = 'check:vehicle-images';
    protected $description = 'Check vehicle images in database and storage';

    public function handle()
    {
        $this->info('Checking vehicle images...');
        
        $vehicles = Car::all();
        
        foreach ($vehicles as $vehicle) {
            $this->line("ID: {$vehicle->id} | Brand: {$vehicle->brand} | Model: {$vehicle->model}");
            $this->line("Image field: " . ($vehicle->image ?? 'NULL'));
            
            if ($vehicle->image) {
                $imagePath = 'storage/' . $vehicle->image;
                $exists = Storage::disk('public')->exists($vehicle->image);
                $this->line("Image exists: " . ($exists ? 'YES' : 'NO'));
                $this->line("Full path: " . $imagePath);
            }
            
            $this->line('---');
        }
        
        return 0;
    }
}
