<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Car;
use Illuminate\Support\Facades\Storage;

class TestImageAccess extends Command
{
    protected $signature = 'test:image-access';
    protected $description = 'Test image access and generate URLs';

    public function handle()
    {
        $this->info('Testing image access...');
        
        $vehicles = Car::all();
        
        foreach ($vehicles as $vehicle) {
            $this->line("Vehicle: {$vehicle->brand} {$vehicle->model}");
            $this->line("Image field: " . ($vehicle->image ?? 'NULL'));
            
            if ($vehicle->image) {
                // Test storage exists
                $storageExists = Storage::disk('public')->exists($vehicle->image);
                $this->line("Storage exists: " . ($storageExists ? 'YES' : 'NO'));
                
                // Test public file exists
                $publicPath = public_path('storage/' . $vehicle->image);
                $publicExists = file_exists($publicPath);
                $this->line("Public file exists: " . ($publicExists ? 'YES' : 'NO'));
                
                // Generate asset URL
                $assetUrl = asset('storage/' . $vehicle->image);
                $this->line("Asset URL: {$assetUrl}");
                
                // Test if file is readable
                if ($publicExists) {
                    $readable = is_readable($publicPath);
                    $this->line("File readable: " . ($readable ? 'YES' : 'NO'));
                    
                    $fileSize = filesize($publicPath);
                    $this->line("File size: {$fileSize} bytes");
                }
            }
            
            $this->line('---');
        }
        
        return 0;
    }
}
