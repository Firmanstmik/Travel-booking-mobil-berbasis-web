<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Car;

class CheckVehicleData extends Command
{
    protected $signature = 'check:vehicle-data';
    protected $description = 'Check vehicle data including type and booking status';

    public function handle()
    {
        $this->info('Checking vehicle data...');
        
        $vehicles = Car::with('bookings')->get();
        
        foreach ($vehicles as $vehicle) {
            $this->line("ID: {$vehicle->id} | Brand: {$vehicle->brand} | Model: {$vehicle->model}");
            $this->line("Type: " . ($vehicle->type ?? 'NULL'));
            $this->line("Status: " . ($vehicle->status ?? 'NULL'));
            $this->line("Is Available: " . ($vehicle->is_available ? 'YES' : 'NO'));
            
            // Check active bookings
            $activeBookings = $vehicle->bookings()->whereIn('status', ['pending', 'confirmed', 'ongoing'])->count();
            $this->line("Active Bookings: {$activeBookings}");
            
            if ($activeBookings > 0) {
                $this->line("Status: 🟢 AKTIF (Sedang digunakan)");
            } else {
                $this->line("Status: ⚪ TIDAK AKTIF (Bisa dihapus)");
            }
            
            $this->line('---');
        }
        
        return 0;
    }
}
