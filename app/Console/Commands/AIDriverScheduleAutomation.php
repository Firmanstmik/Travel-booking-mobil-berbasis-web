<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Driver;
use App\Jobs\ActivateDriverAIJob;
use App\Jobs\DeactivateDriverAIJob;
use Illuminate\Support\Facades\Log;

class AIDriverScheduleAutomation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ai-driver:schedule-automation';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically activate/deactivate AI drivers based on their work schedule';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting AI Driver Schedule Automation...');
        
        $drivers = Driver::whereNotNull('phone')->get();
        $activatedCount = 0;
        $deactivatedCount = 0;
        
        foreach ($drivers as $driver) {
            $isWorkingNow = $driver->isWorkingNow();
            $isAIActive = $driver->ai_status === Driver::AI_STATUS_ACTIVE;
            
            if ($isWorkingNow && !$isAIActive) {
                // Driver should be working but AI is not active
                $this->info("Activating AI for driver: {$driver->name}");
                $driver->update(['ai_status' => Driver::AI_STATUS_ACTIVATING]);
                ActivateDriverAIJob::dispatch($driver);
                $activatedCount++;
                
            } elseif (!$isWorkingNow && $isAIActive) {
                // Driver is not working but AI is active
                $this->info("Deactivating AI for driver: {$driver->name}");
                $driver->update(['ai_status' => Driver::AI_STATUS_DEACTIVATING]);
                DeactivateDriverAIJob::dispatch($driver);
                $deactivatedCount++;
            }
        }
        
        $this->info("Schedule automation completed:");
        $this->info("- Activated: {$activatedCount} drivers");
        $this->info("- Deactivated: {$deactivatedCount} drivers");
        
        Log::info('AI Driver Schedule Automation completed', [
            'activated' => $activatedCount,
            'deactivated' => $deactivatedCount,
            'total_drivers' => $drivers->count()
        ]);
        
        return Command::SUCCESS;
    }
}
