<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Driver;

class DebugDriverActive extends Command
{
    protected $signature = 'debug:driver-active {driver_id}';
    protected $description = 'Debug driver active status';

    public function handle()
    {
        $driverId = $this->argument('driver_id');
        
        try {
            $this->info("Debugging driver ID: {$driverId}");
            
            $driver = Driver::find($driverId);
            if (!$driver) {
                $this->error("Driver with ID {$driverId} not found");
                return;
            }
            
            $this->info("Driver found: {$driver->name}");
            $this->info("is_active value: " . ($driver->is_active ? 'true' : 'false'));
            $this->info("is_active type: " . gettype($driver->is_active));
            $this->info("is_active raw: " . var_export($driver->is_active, true));
            
            // Test Blade condition
            $this->info("Blade condition test:");
            if ($driver->is_active) {
                $this->info("  - Condition is TRUE");
            } else {
                $this->info("  - Condition is FALSE");
            }
            
            // Test database raw value
            $rawValue = \DB::table('drivers')->where('id', $driverId)->value('is_active');
            $this->info("Raw database value: " . var_export($rawValue, true));
            $this->info("Raw database type: " . gettype($rawValue));
            
        } catch (\Exception $e) {
            $this->error("Error: " . $e->getMessage());
        }
    }
}
