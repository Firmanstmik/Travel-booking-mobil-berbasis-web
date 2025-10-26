<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Car;
use App\Models\Driver;
use App\Models\Booking;

class TestVehicleDriverRelations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:vehicle-driver-relations';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test relationships between vehicles and drivers';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing Vehicle-Driver Relationships...');
        $this->newLine();

        // Test 1: Check vehicles with drivers
        $this->info('1. Vehicles with assigned drivers:');
        $vehiclesWithDrivers = Car::with('driver')->whereNotNull('driver_id')->get();
        
        if ($vehiclesWithDrivers->count() > 0) {
            foreach ($vehiclesWithDrivers as $vehicle) {
                $this->line("   - Vehicle ID {$vehicle->id}: {$vehicle->brand} {$vehicle->model} → Driver: {$vehicle->driver->name}");
            }
        } else {
            $this->warn('   No vehicles have assigned drivers');
        }
        $this->newLine();

        // Test 2: Check drivers with assigned vehicles
        $this->info('2. Drivers with assigned vehicles:');
        $driversWithVehicles = Driver::with('assignedCars')->get();
        
        foreach ($driversWithVehicles as $driver) {
            $vehicleCount = $driver->assignedCars->count();
            if ($vehicleCount > 0) {
                $this->line("   - Driver {$driver->name} has {$vehicleCount} assigned vehicle(s)");
                foreach ($driver->assignedCars as $vehicle) {
                    $this->line("     * {$vehicle->brand} {$vehicle->model} (ID: {$vehicle->id})");
                }
            } else {
                $this->line("   - Driver {$driver->name} has no assigned vehicles");
            }
        }
        $this->newLine();

        // Test 3: Check bookings with vehicles and drivers
        $this->info('3. Bookings with vehicle and driver relationships:');
        $bookings = Booking::with(['car', 'driver'])->get();
        
        if ($bookings->count() > 0) {
            foreach ($bookings as $booking) {
                $vehicleInfo = $booking->car ? "{$booking->car->brand} {$booking->car->model}" : 'No vehicle';
                $driverInfo = $booking->driver ? $booking->driver->name : 'No driver';
                $this->line("   - Booking ID {$booking->id}: Vehicle: {$vehicleInfo}, Driver: {$driverInfo}");
            }
        } else {
            $this->warn('   No bookings found');
        }
        $this->newLine();

        // Test 4: Check data consistency
        $this->info('4. Data consistency check:');
        
        // Check for orphaned vehicle-driver assignments
        $orphanedVehicles = Car::whereNotNull('driver_id')
            ->whereNotIn('driver_id', Driver::pluck('id'))
            ->get();
        
        if ($orphanedVehicles->count() > 0) {
            $this->error("   Found {$orphanedVehicles->count()} vehicles with invalid driver_id");
            foreach ($orphanedVehicles as $vehicle) {
                $this->line("     - Vehicle ID {$vehicle->id} has invalid driver_id: {$vehicle->driver_id}");
            }
        } else {
            $this->info('   ✓ All vehicle-driver assignments are valid');
        }

        // Check for vehicles without drivers
        $vehiclesWithoutDrivers = Car::whereNull('driver_id')->get();
        $this->line("   - {$vehiclesWithoutDrivers->count()} vehicles without assigned drivers");

        // Check for drivers without vehicles
        $driversWithoutVehicles = Driver::whereDoesntHave('assignedCars')->get();
        $this->line("   - {$driversWithoutVehicles->count()} drivers without assigned vehicles");

        $this->newLine();
        $this->info('Vehicle-Driver relationship test completed!');
    }
}