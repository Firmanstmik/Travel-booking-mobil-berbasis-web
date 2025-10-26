<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use App\Models\Driver;
use App\Models\Booking;
use App\Services\WhatsAppAIService;
use App\Jobs\ActivateDriverAIJob;
use App\Jobs\DeactivateDriverAIJob;
use App\Events\AIDriverStatusChanged;

class AIDriverController extends Controller
{
    protected $whatsappAIService;

    public function __construct(WhatsAppAIService $whatsappAIService)
    {
        $this->whatsappAIService = $whatsappAIService;
    }

    /**
     * Display AI Driver Management dashboard
     */
    public function index()
    {
        $drivers = Driver::with(['user', 'bookings' => function($query) {
            $query->whereIn('status', ['confirmed', 'in_progress'])->latest();
        }])->get();

        $aiStatuses = [];
        foreach ($drivers as $driver) {
            $aiStatuses[$driver->id] = $this->getAIDriverStatus($driver);
        }

        return view('admin.ai_driver_management', compact('drivers', 'aiStatuses'));
    }

    /**
     * Activate AI for a driver
     */
    public function activateAI(Request $request)
    {
        $request->validate([
            'driver_id' => 'required|exists:drivers,id'
        ]);

        try {
            $driver = Driver::findOrFail($request->driver_id);
            
            // Check if driver has WhatsApp number
            if (!$driver->phone) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Driver tidak memiliki nomor WhatsApp'
                ], 400);
            }

            // Dispatch job to activate AI
            ActivateDriverAIJob::dispatch($driver);

            // Update driver AI status
            $driver->update([
                'ai_status' => 'activating',
                'ai_activated_at' => now()
            ]);

            // Broadcast status change
            broadcast(new AIDriverStatusChanged($driver, 'activating'));

            Log::info('AI Driver Activation Initiated', [
                'driver_id' => $driver->id,
                'driver_name' => $driver->name,
                'driver_phone' => $driver->phone
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'AI sedang diaktifkan untuk driver ' . $driver->name,
                'driver_id' => $driver->id,
                'ai_status' => 'activating'
            ]);

        } catch (\Exception $e) {
            Log::error('AI Driver Activation Error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengaktifkan AI: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Deactivate AI for a driver
     */
    public function deactivateAI(Request $request)
    {
        $request->validate([
            'driver_id' => 'required|exists:drivers,id'
        ]);

        try {
            $driver = Driver::findOrFail($request->driver_id);

            // Dispatch job to deactivate AI
            DeactivateDriverAIJob::dispatch($driver);

            // Update driver AI status
            $driver->update([
                'ai_status' => 'deactivating',
                'ai_deactivated_at' => now()
            ]);

            // Broadcast status change
            broadcast(new AIDriverStatusChanged($driver, 'deactivating'));

            Log::info('AI Driver Deactivation Initiated', [
                'driver_id' => $driver->id,
                'driver_name' => $driver->name,
                'driver_phone' => $driver->phone
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'AI sedang dinonaktifkan untuk driver ' . $driver->name,
                'driver_id' => $driver->id,
                'ai_status' => 'deactivating'
            ]);

        } catch (\Exception $e) {
            Log::error('AI Driver Deactivation Error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menonaktifkan AI: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get AI status for all drivers
     */
    public function getAIStatus()
    {
        try {
            $drivers = Driver::all();
            $aiStatuses = [];

            foreach ($drivers as $driver) {
                $aiStatuses[] = [
                    'driver_id' => $driver->id,
                    'driver_name' => $driver->name,
                    'driver_phone' => $driver->phone,
                    'ai_status' => $driver->ai_status ?? 'inactive',
                    'is_working_now' => $driver->isWorkingNow(),
                    'last_activity' => $driver->ai_last_activity ? $driver->ai_last_activity->diffForHumans() : 'Never',
                    'error_count' => 0, // Simplified for now
                    'total_chats' => 0  // Simplified for now
                ];
            }

            return response()->json([
                'status' => 'success',
                'ai_drivers' => $aiStatuses
            ]);

        } catch (\Exception $e) {
            Log::error('Get AI Status Error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mendapatkan status AI: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get AI status for a specific driver
     */
    public function getAIDriverStatus(Driver $driver)
    {
        $status = [
            'driver_id' => $driver->id,
            'driver_name' => $driver->name,
            'driver_phone' => $driver->phone,
            'ai_status' => $driver->ai_status ?? 'inactive',
            'ai_work_schedule' => $driver->ai_work_schedule ?? Driver::getDefaultWorkSchedule(),
            'is_working_now' => $driver->isWorkingNow(),
            'last_activity' => $driver->ai_last_activity,
            'activated_at' => $driver->ai_activated_at,
            'deactivated_at' => $driver->ai_deactivated_at,
            'error_count' => $this->getAIErrorCount($driver->id),
            'total_chats' => $this->getTotalChats($driver->id)
        ];

        return $status;
    }

    /**
     * Update work schedule for a driver
     */
    public function updateWorkSchedule(Request $request)
    {
        $request->validate([
            'driver_id' => 'required|exists:drivers,id',
            'work_schedule' => 'required|array'
        ]);

        try {
            $driver = Driver::findOrFail($request->driver_id);
            
            $driver->update([
                'ai_work_schedule' => $request->work_schedule
            ]);

            // Clear any cached data if needed

            Log::info('AI Driver Work Schedule Updated', [
                'driver_id' => $driver->id,
                'work_schedule' => $request->work_schedule
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Jadwal kerja AI berhasil diperbarui',
                'work_schedule' => $request->work_schedule
            ]);

        } catch (\Exception $e) {
            Log::error('Update Work Schedule Error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memperbarui jadwal kerja'
            ], 500);
        }
    }

    /**
     * Get AI chat logs for a driver
     */
    public function getChatLogs(Request $request)
    {
        $request->validate([
            'driver_id' => 'required|exists:drivers,id',
            'limit' => 'integer|min:1|max:100'
        ]);

        try {
            $driverId = $request->driver_id;
            $limit = $request->limit ?? 50;

            $chats = \DB::table('ai_driver_chats')
                ->where('driver_id', $driverId)
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->get();

            return response()->json([
                'status' => 'success',
                'chats' => $chats
            ]);

        } catch (\Exception $e) {
            Log::error('Get Chat Logs Error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mendapatkan log chat'
            ], 500);
        }
    }

    /**
     * Test AI response for a driver
     */
    public function testAIResponse(Request $request)
    {
        $request->validate([
            'driver_id' => 'required|exists:drivers,id',
            'test_message' => 'required|string|max:500'
        ]);

        try {
            $driver = Driver::findOrFail($request->driver_id);
            
            if ($driver->ai_status !== 'active') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'AI belum aktif untuk driver ini'
                ], 400);
            }

            // Generate AI response using WhatsAppAIService
            $response = $this->whatsappAIService->generateAIResponse(
                $request->test_message,
                $driver,
                null // No booking context for test
            );

            return response()->json([
                'status' => 'success',
                'test_message' => $request->test_message,
                'ai_response' => $response,
                'driver_name' => $driver->name
            ]);

        } catch (\Exception $e) {
            Log::error('Test AI Response Error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menguji respons AI: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check if driver is currently working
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
     * Get AI error count for a driver
     */
    private function getAIErrorCount($driverId)
    {
        return \DB::table('ai_driver_chats')
            ->where('driver_id', $driverId)
            ->where('type', 'error')
            ->count();
    }

    /**
     * Get total chats for a driver
     */
    private function getTotalChats($driverId)
    {
        return \DB::table('ai_driver_chats')
            ->where('driver_id', $driverId)
            ->count();
    }

    /**
     * Export AI data
     */
    public function exportAIData()
    {
        try {
            $drivers = Driver::with(['user', 'bookings'])->get();
            $aiStatuses = [];
            
            foreach ($drivers as $driver) {
                $aiStatuses[] = $this->getAIDriverStatus($driver);
            }
            
            $csvData = "Driver Name,Phone,AI Status,Work Schedule,Last Activity,Total Chats\n";
            
            foreach ($aiStatuses as $status) {
                $csvData .= sprintf(
                    "%s,%s,%s,%s,%s,%d\n",
                    $status['driver_name'],
                    $status['driver_phone'],
                    $status['ai_status'],
                    json_encode($status['ai_work_schedule']),
                    $status['last_activity'] ? $status['last_activity']->format('Y-m-d H:i:s') : 'Never',
                    $status['total_chats']
                );
            }
            
            $filename = 'ai_driver_data_' . now()->format('Y-m-d_H-i-s') . '.csv';
            
            return response($csvData)
                ->header('Content-Type', 'text/csv')
                ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
                
        } catch (\Exception $e) {
            Log::error('Export AI Data Error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to export AI data'
            ], 500);
        }
    }
}
