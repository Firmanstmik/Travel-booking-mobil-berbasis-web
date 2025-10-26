<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Driver;
use App\Models\User;

class CheckDriverData extends Command
{
    protected $signature = 'check:driver-data';
    protected $description = 'Check driver data';

    public function handle()
    {
        $this->info("Checking driver data...");
        
        // Check all drivers
        $drivers = Driver::all();
        $this->info("Total drivers: " . $drivers->count());
        
        foreach ($drivers as $driver) {
            $this->info("Driver ID: {$driver->id}");
            $this->info("Name: {$driver->name}");
            $this->info("Email: {$driver->email}");
            $this->info("User ID: " . ($driver->user_id ?? 'NULL'));
            $this->info("User exists: " . ($driver->user ? 'YES' : 'NO'));
            $this->info("---");
        }
        
        // Check users
        $users = User::all();
        $this->info("Total users: " . $users->count());
        
        foreach ($users as $user) {
            $this->info("User ID: {$user->id}");
            $this->info("Name: {$user->name}");
            $this->info("Email: {$user->email}");
            $this->info("Role: " . ($user->role ?? 'NULL'));
            $this->info("---");
        }
    }
}