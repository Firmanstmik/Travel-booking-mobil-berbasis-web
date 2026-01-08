<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Car;
use App\Models\Driver;
use App\Models\Chat;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DriverDashboardController extends Controller
{
    /**
     * Show driver dashboard
     */
    public function index()
    {
        try {
            $user = Auth::user();
            
            // Get driver model from user relationship
            $driver = Driver::where('user_id', $user->id)->first();
            
            if (!$driver) {
                return redirect()->route('driver.login')->with('error', 'Driver profile not found.');
            }
            
            // Get driver statistics
            $stats = $this->getDriverStats($driver);
            
            // Get assigned vehicles
            $assignedVehicles = $this->getAssignedVehicles($driver);
            
            // Get recent bookings
            $recentBookings = $this->getRecentBookings($driver);
            
            // Get earnings data
            $earningsData = $this->getEarningsData($driver);
            
            // Get active chats
            $activeChats = $this->getActiveChats($driver);

            return view('driver.dashboard', compact(
                'driver',
                'stats',
                'assignedVehicles',
                'recentBookings',
                'earningsData',
                'activeChats'
            ));
        } catch (\Exception $e) {
            \Log::error('DriverDashboardController index error: ' . $e->getMessage());
            
            // Return fallback data
            $driver = (object) ['name' => 'Driver', 'id' => 0];
            $stats = [
                'assigned_vehicles' => 0,
                'total_bookings' => 0,
                'completed_trips' => 0,
                'active_chats' => 0,
                'today_earnings' => 0,
                'weekly_earnings' => 0,
                'rating' => 0,
                'total_earnings' => 0,
                'available_vehicles' => 0,
                'active_bookings' => 0,
                'completed_bookings' => 0
            ];
            
            // Define fallback collections
            $assignedVehicles = collect();
            $recentBookings = collect();
            $earningsData = [];
            $activeChats = collect();
            
            return view('driver.dashboard', compact(
                'driver',
                'stats',
                'assignedVehicles',
                'recentBookings',
                'earningsData',
                'activeChats'
            ))->with('error', 'Unable to load dashboard data. Please try again.');
        }
    }

    /**
     * Get driver statistics
     */
    private function getDriverStats($driver)
    {
        try {
            $assignedVehiclesCount = Car::where('driver_id', $driver->id)->count();
            $availableVehiclesCount = Car::where('driver_id', $driver->id)->where('is_available', true)->count();
            $totalBookings = Booking::where('driver_id', $driver->id)->count();
            $activeBookings = Booking::where('driver_id', $driver->id)
                ->whereIn('status', ['confirmed', 'in_progress'])->count();
            $completedBookings = Booking::where('driver_id', $driver->id)
                ->where('status', 'completed')->count();
            $activeChats = Chat::where('sender_id', $driver->id)
                ->where('sender_type', 'driver')
                ->whereDate('created_at', '>=', Carbon::now()->subDays(7))
                ->distinct('booking_id')
                ->count();
            
            return [
                'assigned_vehicles' => $assignedVehiclesCount,
                'available_vehicles' => $availableVehiclesCount,
                'total_bookings' => $totalBookings,
                'active_bookings' => $activeBookings,
                'completed_bookings' => $completedBookings,
                'completed_trips' => $completedBookings,
                'active_chats' => $activeChats,
                'today_earnings' => $this->calculateTodayEarnings($driver),
                'weekly_earnings' => $this->calculateWeeklyEarnings($driver),
                'rating' => $driver->rating ?? 0,
                'total_earnings' => $this->calculateTotalEarnings($driver),
            ];
        } catch (\Exception $e) {
            \Log::error('DriverDashboardController getDriverStats error: ' . $e->getMessage());
            
            return [
                'assigned_vehicles' => 0,
                'available_vehicles' => 0,
                'total_bookings' => 0,
                'active_bookings' => 0,
                'completed_bookings' => 0,
                'completed_trips' => 0,
                'active_chats' => 0,
                'today_earnings' => 0,
                'weekly_earnings' => 0,
                'rating' => 0,
                'total_earnings' => 0,
            ];
        }
    }

    /**
     * Get assigned vehicles
     */
    private function getAssignedVehicles($driver)
    {
        try {
            return Car::where('driver_id', $driver->id)->get()->map(function ($car) {
                return [
                    'id' => $car->id,
                    'brand' => $car->brand,
                    'model' => $car->model,
                    'type' => $car->type,
                    'status' => $car->status,
                    'is_available' => $car->is_available,
                    'price_per_hour' => $car->price_per_hour,
                    'price_per_day' => $car->price_per_day,
                    'price_per_week' => $car->price_per_week,
                    'price_per_month' => $car->price_per_month,
                    'image' => $car->image ? asset('storage/' . $car->image) : asset('assets/images/cars/default.jpg'),
                    'seats' => $car->seats,
                    'units' => $car->units,
                    'used_units' => $car->used_units ?? 0,
                ];
            });
        } catch (\Exception $e) {
            \Log::error('DriverDashboardController getAssignedVehicles error: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * Get recent bookings
     */
    private function getRecentBookings($driver)
    {
        try {
            return Booking::where('driver_id', $driver->id)
                ->with(['car', 'user', 'payment'])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get()
                ->map(function ($booking) {
                    return [
                        'id' => $booking->id,
                        'customer_name' => $booking->customer_name,
                        'customer_phone' => $booking->customer_phone,
                        'pickup_location' => $booking->pickup_location,
                        'dropoff_location' => $booking->dropoff_location ?? $booking->destination_location,
                        'pickup_date' => $booking->pickup_date,
                        'dropoff_date' => $booking->dropoff_date,
                        'pickup_time' => $booking->pickup_time,
                        'status' => $booking->status,
                        'payment_status' => $booking->payment ? $booking->payment->payment_status : 'pending',
                        'car' => $booking->car ? [
                            'brand' => $booking->car->brand,
                            'model' => $booking->car->model,
                            'type' => $booking->car->type,
                        ] : null,
                        'car_name' => $booking->car ? $booking->car->brand . ' ' . $booking->car->model : 'Unknown',
                        'total_amount' => $booking->total_amount ?? $booking->total_price,
                        'created_at' => $booking->created_at,
                    ];
                });
        } catch (\Exception $e) {
            \Log::error('DriverDashboardController getRecentBookings error: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * Get earnings data for charts
     */
    private function getEarningsData($driver)
    {
        try {
            // Daily earnings (last 7 days)
            $dailyEarnings = [];
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                $earnings = Booking::where('driver_id', $driver->id)
                    ->where('status', 'completed')
                    ->whereDate('created_at', $date)
                    ->sum('total_amount') ?? 0;
                
                $dailyEarnings[] = [
                    'date' => $date->format('M d'),
                    'earnings' => $earnings
                ];
            }
            
            // Weekly earnings (last 12 weeks)
            $weeklyEarnings = [];
            for ($i = 11; $i >= 0; $i--) {
                $startOfWeek = Carbon::now()->subWeeks($i)->startOfWeek();
                $endOfWeek = Carbon::now()->subWeeks($i)->endOfWeek();
                
                $earnings = Booking::where('driver_id', $driver->id)
                    ->where('status', 'completed')
                    ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
                    ->sum('total_amount') ?? 0;
                
                $weeklyEarnings[] = [
                    'week' => $startOfWeek->format('M d'),
                    'earnings' => $earnings
                ];
            }
            
            return [
                'daily' => $dailyEarnings,
                'weekly' => $weeklyEarnings
            ];
        } catch (\Exception $e) {
            \Log::error('DriverDashboardController getEarningsData error: ' . $e->getMessage());
            return ['daily' => [], 'weekly' => []];
        }
    }

    /**
     * Get active chats
     */
    private function getActiveChats($driver)
    {
        return Chat::where('sender_id', $driver->id)
            ->where('sender_type', 'driver')
            ->orWhere('receiver_id', $driver->id)
            ->where('receiver_type', 'driver')
            ->with(['booking'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($chat) {
                return [
                    'id' => $chat->id,
                    'message' => $chat->message,
                    'booking_id' => $chat->booking_id,
                    'customer_name' => $chat->booking->customer_name ?? 'Unknown',
                    'is_read' => $chat->is_read,
                    'created_at' => $chat->created_at,
                ];
            });
    }

    /**
     * Calculate today's earnings
     */
    private function calculateTodayEarnings($driver)
    {
        try {
            return Booking::where('driver_id', $driver->id)
                ->where('status', 'completed')
                ->whereDate('created_at', Carbon::today())
                ->sum('total_amount') ?? 0;
        } catch (\Exception $e) {
            \Log::error('DriverDashboardController calculateTodayEarnings error: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Calculate weekly earnings
     */
    private function calculateWeeklyEarnings($driver)
    {
        try {
            return Booking::where('driver_id', $driver->id)
                ->where('status', 'completed')
                ->whereDate('created_at', '>=', Carbon::now()->subWeek())
                ->sum('total_amount') ?? 0;
        } catch (\Exception $e) {
            \Log::error('DriverDashboardController calculateWeeklyEarnings error: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Calculate total earnings
     */
    private function calculateTotalEarnings($driver)
    {
        try {
            return Booking::where('driver_id', $driver->id)
                ->where('status', 'completed')
                ->sum('total_amount') ?? 0;
        } catch (\Exception $e) {
            \Log::error('DriverDashboardController calculateTotalEarnings error: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Update booking status
     */
    public function updateBookingStatus(Request $request, $id)
    {
        try {
            $request->validate([
                'status' => 'required|in:in_progress,completed'
            ]);

            $user = Auth::user();
            $driver = Driver::where('user_id', $user->id)->first();
            
            if (!$driver) {
                return response()->json([
                    'success' => false,
                    'message' => 'Driver not found'
                ], 404);
            }
            
            $booking = Booking::where('id', $id)
                ->where('driver_id', $driver->id)
                ->firstOrFail();
            
            $booking->update(['status' => $request->status]);

            return response()->json([
                'success' => true,
                'message' => 'Booking status updated successfully'
            ]);
        } catch (\Exception $e) {
            \Log::error('DriverDashboardController updateBookingStatus error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update booking status'
            ], 500);
        }
    }

    /**
     * Update vehicle availability
     */
    public function updateVehicleAvailability(Request $request, $id)
    {
        try {
            $request->validate([
                'is_available' => 'required|boolean'
            ]);

            $user = Auth::user();
            $driver = Driver::where('user_id', $user->id)->first();
            
            if (!$driver) {
                return response()->json([
                    'success' => false,
                    'message' => 'Driver not found'
                ], 404);
            }
            
            $vehicle = Car::where('id', $id)
                ->where('driver_id', $driver->id)
                ->firstOrFail();
            
            $vehicle->update(['is_available' => $request->is_available]);

            return response()->json([
                'success' => true,
                'message' => 'Vehicle availability updated successfully',
                'is_available' => $vehicle->is_available
            ]);
        } catch (\Exception $e) {
            \Log::error('DriverDashboardController updateVehicleAvailability error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update vehicle availability'
            ], 500);
        }
    }

    /**
     * Update driver status (available/busy)
     */
    public function updateDriverStatus(Request $request)
    {
        try {
            $request->validate([
                'status' => 'required|in:available,busy'
            ]);

            $user = Auth::user();
            $driver = Driver::where('user_id', $user->id)->first();
            
            if (!$driver) {
                return response()->json([
                    'success' => false,
                    'message' => 'Driver not found'
                ], 404);
            }
            
            $driver->update(['status' => $request->status]);

            $statusText = $request->status === 'available' ? 'Siap Ditugaskan' : 'Sedang Mengemudi';

            return response()->json([
                'success' => true,
                'message' => "Status berhasil diubah menjadi {$statusText}",
                'status' => $driver->status
            ]);
        } catch (\Exception $e) {
            \Log::error('DriverDashboardController updateDriverStatus error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update driver status'
            ], 500);
        }
    }

    /**
     * Get dashboard data via AJAX
     */
    public function getDashboardData()
    {
        try {
            $user = Auth::user();
            $driver = Driver::where('user_id', $user->id)->first();
            
            if (!$driver) {
                return response()->json([
                    'success' => false,
                    'message' => 'Driver not found'
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'stats' => $this->getDriverStats($driver),
                'assignedVehicles' => $this->getAssignedVehicles($driver),
                'recentBookings' => $this->getRecentBookings($driver),
                'earningsData' => $this->getEarningsData($driver),
                'activeChats' => $this->getActiveChats($driver),
            ]);
        } catch (\Exception $e) {
            \Log::error('DriverDashboardController getDashboardData error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to load dashboard data'
            ], 500);
        }
    }

    /**
     * Send chat message
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'message' => 'required|string|max:1000'
        ]);

        $driver = Auth::user();
        
        // Get the booking to find the customer
        $booking = Booking::findOrFail($request->booking_id);
        
        // Create chat message
        Chat::create([
            'booking_id' => $request->booking_id,
            'sender_id' => $driver->id,
            'sender_type' => 'driver',
            'receiver_id' => $booking->customer_id ?? 1, // Assuming customer_id exists
            'receiver_type' => 'user',
            'message' => $request->message,
            'message_type' => 'text',
            'is_read' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Message sent successfully'
        ]);
    }
}