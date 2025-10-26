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
use App\Services\WhatsAppAIService;
use App\Events\AIDriverStatusChanged;

class ActivateDriverAIJob implements ShouldQueue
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
    public function handle(WhatsAppAIService $whatsappAIService): void
    {
        try {
            Log::info('Starting AI Activation Job', [
                'driver_id' => $this->driver->id,
                'driver_name' => $this->driver->name,
                'driver_phone' => $this->driver->phone
            ]);

            // Check if WhatsApp API is configured
            $phoneNumberId = env('WHATSAPP_PHONE_NUMBER_ID');
            $accessToken = env('WHATSAPP_ACCESS_TOKEN');
            
            if (empty($phoneNumberId) || empty($accessToken)) {
                throw new \Exception('WhatsApp Cloud API credentials not configured. Please set WHATSAPP_PHONE_NUMBER_ID and WHATSAPP_ACCESS_TOKEN in .env file');
            }

            // Test WhatsApp Cloud API connection
            if (!$whatsappAIService->testConnection()) {
                throw new \Exception('WhatsApp Cloud API connection failed. Please check your credentials and run: php artisan whatsapp:test-connection');
            }

            // Update driver status to active
            $this->driver->update([
                'ai_status' => 'active',
                'ai_activated_at' => now(),
                'ai_last_activity' => now()
            ]);

            // Cache AI status
            $this->cacheAIDriverStatus($this->driver, 'active');

            // Broadcast status change
            broadcast(new AIDriverStatusChanged($this->driver, 'active'));

            Log::info('AI Driver Activation Completed Successfully', [
                'driver_id' => $this->driver->id,
                'driver_name' => $this->driver->name,
                'ai_status' => 'active'
            ]);

        } catch (\Exception $e) {
            Log::error('AI Driver Activation Job Failed', [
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

            // Cache AI status
            $this->cacheAIDriverStatus($this->driver, 'error');

            // Broadcast status change
            broadcast(new AIDriverStatusChanged($this->driver, 'error'));

            // Re-throw exception to mark job as failed
            throw $e;
        }
    }

    /**
     * Cache AI driver status
     */
    private function cacheAIDriverStatus(Driver $driver, $status)
    {
        $cacheKey = "ai_driver_status_{$driver->id}";
        $statusData = [
            'driver_id' => $driver->id,
            'driver_name' => $driver->name,
            'driver_phone' => $driver->phone,
            'ai_status' => $status,
            'ai_work_schedule' => $driver->ai_work_schedule ?? $this->getDefaultWorkSchedule(),
            'is_working_now' => $this->isDriverWorking($driver),
            'last_activity' => $driver->ai_last_activity,
            'activated_at' => $driver->ai_activated_at,
            'deactivated_at' => $driver->ai_deactivated_at,
            'error_message' => $driver->ai_error_message,
            'cached_at' => now()
        ];

        Cache::put($cacheKey, $statusData, 300); // 5 minutes
    }

    /**
     * Check if driver is working
     */
    private function isDriverWorking(Driver $driver)
    {
        $now = now();
        $currentDay = strtolower($now->format('l'));
        $currentTime = $now->format('H:i');

        $workSchedule = $driver->ai_work_schedule ?? $this->getDefaultWorkSchedule();

        if (isset($workSchedule[$currentDay])) {
            $startTime = $workSchedule[$currentDay]['start'];
            $endTime = $workSchedule[$currentDay]['end'];
            
            return $currentTime >= $startTime && $currentTime <= $endTime;
        }

        return false;
    }

    /**
     * Get default work schedule
     */
    private function getDefaultWorkSchedule()
    {
        return [
            'monday' => ['start' => '08:00', 'end' => '17:00'],
            'tuesday' => ['start' => '08:00', 'end' => '17:00'],
            'wednesday' => ['start' => '08:00', 'end' => '17:00'],
            'thursday' => ['start' => '08:00', 'end' => '17:00'],
            'friday' => ['start' => '08:00', 'end' => '17:00'],
            'saturday' => ['start' => '08:00', 'end' => '15:00'],
            'sunday' => ['start' => '09:00', 'end' => '14:00']
        ];
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('ActivateDriverAIJob Failed', [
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
