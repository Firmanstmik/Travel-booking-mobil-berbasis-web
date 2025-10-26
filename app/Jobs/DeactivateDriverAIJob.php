<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use App\Models\Driver;
use App\Events\AIDriverStatusChanged;

class DeactivateDriverAIJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $driver;

    /**
     * Create a new job instance.
     */
    public function __construct(Driver $driver)
    {
        $this->driver = $driver;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            Log::info('Starting AI Deactivation Job', [
                'driver_id' => $this->driver->id,
                'driver_name' => $this->driver->name,
                'driver_phone' => $this->driver->phone
            ]);

            // Update driver status to inactive
            $this->driver->update([
                'ai_status' => 'inactive',
                'ai_deactivated_at' => now(),
                'ai_error_message' => null
            ]);

            // Clear AI status cache
            $this->clearAIDriverStatusCache($this->driver);

            // Broadcast status change
            broadcast(new AIDriverStatusChanged($this->driver, 'inactive'));

            Log::info('AI Driver Deactivation Completed Successfully', [
                'driver_id' => $this->driver->id,
                'driver_name' => $this->driver->name,
                'ai_status' => 'inactive'
            ]);

        } catch (\Exception $e) {
            Log::error('AI Driver Deactivation Job Failed', [
                'driver_id' => $this->driver->id,
                'driver_name' => $this->driver->name,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Update driver status to error
            $this->driver->update([
                'ai_status' => 'error',
                'ai_error_message' => $e->getMessage(),
                'ai_last_activity' => now()
            ]);

            // Broadcast status change
            broadcast(new AIDriverStatusChanged($this->driver, 'error'));

            // Re-throw exception to mark job as failed
            throw $e;
        }
    }

    /**
     * Clear AI driver status cache
     */
    private function clearAIDriverStatusCache(Driver $driver)
    {
        $cacheKey = "ai_driver_status_{$driver->id}";
        Cache::forget($cacheKey);

        // Also clear any related cache keys
        Cache::forget("ai_driver_work_schedule_{$driver->id}");
        Cache::forget("ai_driver_last_activity_{$driver->id}");
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('DeactivateDriverAIJob Failed', [
            'driver_id' => $this->driver->id,
            'driver_name' => $this->driver->name,
            'error' => $exception->getMessage()
        ]);

        // Update driver status to error
        $this->driver->update([
            'ai_status' => 'error',
            'ai_error_message' => $exception->getMessage(),
            'ai_last_activity' => now()
        ]);

        // Broadcast status change
        broadcast(new AIDriverStatusChanged($this->driver, 'error'));
    }
}
