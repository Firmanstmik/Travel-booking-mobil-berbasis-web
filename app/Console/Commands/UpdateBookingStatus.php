<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking;
use Carbon\Carbon;

class UpdateBookingStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'booking:update-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update booking status from berlangsung (in_progress) to selesai (completed) when time is up';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for expired bookings...');
        
        // Get all bookings with status 'in_progress' (Berlangsung)
        $ongoingBookings = Booking::where('status', 'in_progress')->get();
        
        $updatedCount = 0;
        
        foreach ($ongoingBookings as $booking) {
            $pickupDatetime = $booking->pickup_datetime;
            $estimatedReturn = $booking->estimated_return_datetime;
            
            // If estimated return time has passed, mark as completed
            if ($estimatedReturn && now()->isAfter($estimatedReturn)) {
                $booking->update(['status' => 'completed']);
                $updatedCount++;
                
                $this->info("Updated booking ID {$booking->id} ({$booking->customer_name}) to completed");
            }
        }
        
        if ($updatedCount > 0) {
            $this->info("Successfully updated {$updatedCount} booking(s) to completed status.");
        } else {
            $this->info("No bookings needed to be updated.");
        }
        
        return 0;
    }
}
