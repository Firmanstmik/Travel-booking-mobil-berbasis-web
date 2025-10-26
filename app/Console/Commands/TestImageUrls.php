<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Car;

class TestImageUrls extends Command
{
    protected $signature = 'test:image-urls';
    protected $description = 'Generate test URLs for vehicle images';

    public function handle()
    {
        $this->info('Generating test URLs for vehicle images...');
        
        $vehicles = Car::all();
        
        foreach ($vehicles as $vehicle) {
            $this->line("Vehicle: {$vehicle->brand} {$vehicle->model}");
            
            if ($vehicle->image) {
                $imageUrl = asset('storage/' . $vehicle->image);
                $this->line("Image URL: {$imageUrl}");
                $this->line("Direct URL: http://127.0.0.1:8000/storage/{$vehicle->image}");
            }
            
            $this->line('---');
        }
        
        $this->info('Test URLs generated!');
        $this->line('You can test these URLs directly in your browser.');
        
        return 0;
    }
}
