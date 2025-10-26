<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Car;
use App\Models\Driver;
use App\Models\User;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * Display a listing of bookings.
     */
    public function test()
    {
        try {
            $bookings = Booking::all();
            return view('admin.bookings.test', compact('bookings'));
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function index(Request $request)
    {
        try {
            $query = Booking::with(['car', 'driver']);

            // Apply filters
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            if ($request->filled('car_id')) {
                $query->where('car_id', $request->car_id);
            }

            if ($request->filled('driver_id')) {
                $query->where('driver_id', $request->driver_id);
            }

            // Date filters
            if ($request->filled('date_filter')) {
                switch ($request->date_filter) {
                    case 'today':
                        $query->whereDate('pickup_date', today());
                        break;
                    case 'week':
                        $query->whereBetween('pickup_date', [
                            now()->startOfWeek(),
                            now()->endOfWeek()
                        ]);
                        break;
                    case 'month':
                        $query->whereMonth('pickup_date', now()->month)
                              ->whereYear('pickup_date', now()->year);
                        break;
                    case 'custom':
                        if ($request->filled('date_from')) {
                            $query->whereDate('pickup_date', '>=', $request->date_from);
                        }
                        if ($request->filled('date_to')) {
                            $query->whereDate('pickup_date', '<=', $request->date_to);
                        }
                        break;
                }
            } else {
                // Default date filters
                if ($request->filled('date_from')) {
                    $query->whereDate('pickup_date', '>=', $request->date_from);
                }
                if ($request->filled('date_to')) {
                    $query->whereDate('pickup_date', '<=', $request->date_to);
                }
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('customer_name', 'like', "%{$search}%")
                      ->orWhere('customer_phone', 'like', "%{$search}%")
                      ->orWhere('pickup_location', 'like', "%{$search}%")
                      ->orWhere('order_id', 'like', "%{$search}%")
                      ->orWhereHas('car', function($carQuery) use ($search) {
                          $carQuery->where('brand', 'like', "%{$search}%")
                                   ->orWhere('model', 'like', "%{$search}%");
                      });
                });
            }

            $bookings = $query->orderBy('created_at', 'desc')->paginate(6)->withQueryString();
            
            // Get filter options
            $cars = Car::select('id', 'brand', 'model')->get();
            $drivers = Driver::select('id', 'name', 'phone', 'status', 'is_active')->get();
            $statuses = ['pending', 'in_progress', 'completed'];

            // Statistics
            $stats = [
                'total' => Booking::count(),
                'pending' => Booking::where('status', 'pending')->count(),
                'in_progress' => Booking::where('status', 'in_progress')->count(),
                'completed' => Booking::where('status', 'completed')->count(),
                'today' => Booking::whereDate('pickup_date', today())->count(),
                'this_month' => Booking::whereMonth('created_at', now()->month)->count(),
            ];

            return view('admin.bookings.index', compact(
                'bookings', 'cars', 'drivers', 'statuses', 'stats'
            ));
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Display the specified booking.
     */
    public function show(Booking $booking)
    {
        $booking->load(['car', 'driver']);
        
        // Get available drivers for assignment
        $drivers = Driver::where('is_active', true)
                        ->where('status', 'available')
                        ->get();
        
        return view('admin.bookings.show', compact('booking', 'drivers'));
    }

    /**
     * Show the form for creating a new booking.
     */
    public function create()
    {
        $cars = Car::where('is_available', true)
                   ->where('status', 'Tersedia')
                   ->get();
        
        return view('admin.bookings.create', compact('cars'));
    }

    /**
     * Store a newly created booking.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:15',
            'car_id' => 'required|exists:cars,id',
            'package_type' => 'required|in:hour,day,week,month,custom',
            'custom_months' => 'required_if:package_type,custom|integer|min:0|max:12',
            'custom_days' => 'required_if:package_type,custom|integer|min:0|max:30',
            'custom_hours' => 'required_if:package_type,custom|integer|min:0|max:23',
            'pickup_date' => 'required|date|after_or_equal:' . \Carbon\Carbon::now('Asia/Makassar')->format('Y-m-d'),
            'pickup_time' => 'required',
            'pickup_location' => 'required|string',
            'payment_method' => 'required|in:cash,transfer,qris,ewallet',
            'total_price' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        // Check car availability and date conflicts
        $car = Car::findOrFail($request->car_id);
        
        // Check if car has active units
        if ($car->getActiveUnits() <= 0) {
            return back()->withErrors(['car_id' => 'Kendaraan tidak memiliki unit aktif.'])->withInput();
        }
        
        // Check for date/time conflicts with existing bookings
        $pickupDateTime = \Carbon\Carbon::parse($request->pickup_date . ' ' . $request->pickup_time);
        $durationHours = $this->getDurationHours($request->package_type);
        $endDateTime = $pickupDateTime->copy()->addHours($durationHours);
        
        $conflictingBookings = Booking::where('car_id', $request->car_id)
            ->whereIn('status', ['pending', 'in_progress'])
            ->where(function($query) use ($pickupDateTime, $endDateTime) {
                $query->where(function($q) use ($pickupDateTime, $endDateTime) {
                    // Check if new booking overlaps with existing booking
                    $q->where(function($subQ) use ($pickupDateTime, $endDateTime) {
                        $subQ->where('pickup_date', '<=', $pickupDateTime->format('Y-m-d'))
                             ->whereRaw("DATE_ADD(pickup_date, INTERVAL duration_hours HOUR) >= ?", [$pickupDateTime->format('Y-m-d H:i:s')]);
                    })
                    ->orWhere(function($subQ) use ($pickupDateTime, $endDateTime) {
                        $subQ->where('pickup_date', '<=', $endDateTime->format('Y-m-d'))
                             ->whereRaw("DATE_ADD(pickup_date, INTERVAL duration_hours HOUR) >= ?", [$endDateTime->format('Y-m-d H:i:s')]);
                    })
                    ->orWhere(function($subQ) use ($pickupDateTime, $endDateTime) {
                        $subQ->where('pickup_date', '>=', $pickupDateTime->format('Y-m-d'))
                             ->where('pickup_date', '<=', $endDateTime->format('Y-m-d'));
                    });
                });
            })
            ->count();
        
        if ($conflictingBookings > 0) {
            return back()->withErrors(['pickup_date' => 'Kendaraan sudah dibooking pada tanggal dan waktu tersebut. Silakan pilih tanggal/waktu lain.'])->withInput();
        }

        // Generate order ID
        $orderId = 'BOOK-' . date('Ymd') . '-' . str_pad(Booking::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT);

        // Create booking
        $booking = Booking::create([
            'car_id' => $request->car_id,
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'pickup_location' => $request->pickup_location,
            'destination_location' => $request->destination_location ?? 'Lokasi tujuan belum ditentukan', // Default destination
            'pickup_date' => $request->pickup_date,
            'pickup_time' => $request->pickup_time,
            'duration_hours' => $this->getDurationHours($request->package_type),
            'notes' => $request->notes,
            'payment_method' => $request->payment_method,
            'total_price' => $request->total_price,
            'status' => 'pending',
            'order_id' => $orderId,
            'payment_status' => 'unpaid',
        ]);

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Booking manual berhasil dibuat! Silakan tugaskan driver untuk melanjutkan proses.');
    }

    /**
     * Check driver conflicts for a specific booking.
     */
    public function checkDriverConflicts(Request $request, Booking $booking)
    {
        $request->validate([
            'driver_id' => 'required|exists:drivers,id',
            'pickup_date' => 'required|date',
            'duration_hours' => 'required|integer|min:1'
        ]);

        $driver = Driver::findOrFail($request->driver_id);

        // Check if driver is active
        if (!$driver->is_active) {
            return response()->json([
                'has_conflicts' => true,
                'reason' => 'Driver tidak aktif'
            ]);
        }

        // Check for time conflicts
        $hasConflicts = Booking::where('driver_id', $request->driver_id)
            ->where('id', '!=', $booking->id)
            ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
            ->where(function($query) use ($request) {
                $pickupStart = \Carbon\Carbon::parse($request->pickup_date);
                $pickupEnd = $pickupStart->copy()->addHours($request->duration_hours);
                
                $query->where(function($overlapQuery) use ($pickupStart, $pickupEnd) {
                    $overlapQuery->where('pickup_date', '<', $pickupEnd)
                               ->whereRaw("DATE_ADD(pickup_date, INTERVAL duration_hours HOUR) > ?", [$pickupStart]);
                });
            })
            ->exists();

        return response()->json([
            'has_conflicts' => $hasConflicts,
            'driver_name' => $driver->name,
            'driver_status' => $driver->status
        ]);
    }
    public function assignDriver(Request $request, Booking $booking)
    {
        \Log::info('Assign Driver Request', [
            'booking_id' => $booking->id,
            'driver_id' => $request->driver_id,
            'customer' => $booking->customer_name
        ]);

        $request->validate([
            'driver_id' => 'required|exists:drivers,id'
        ]);

        $driver = Driver::findOrFail($request->driver_id);

        \Log::info('Driver Found', [
            'driver_id' => $driver->id,
            'driver_name' => $driver->name,
            'driver_status' => $driver->status,
            'driver_active' => $driver->is_active
        ]);

        // Check if driver is available (either status available OR no conflicting bookings)
        $hasConflictingBookings = Booking::where('driver_id', $request->driver_id)
            ->where('id', '!=', $booking->id)
            ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
            ->where(function($query) use ($booking) {
                $pickupStart = $booking->pickup_date;
                $pickupEnd = $booking->pickup_date->copy()->addHours($booking->duration_hours);
                
                // Check if existing booking overlaps with new booking
                $query->where(function($overlapQuery) use ($pickupStart, $pickupEnd) {
                    $overlapQuery->where('pickup_date', '<', $pickupEnd)
                               ->whereRaw("DATE_ADD(pickup_date, INTERVAL duration_hours HOUR) > ?", [$pickupStart]);
                });
            })
            ->exists();

        if (!$driver->is_active) {
            \Log::warning('Driver not active', [
                'driver_id' => $driver->id,
                'is_active' => $driver->is_active
            ]);
            return back()->withErrors(['driver_id' => 'Driver tidak aktif untuk ditugaskan.']);
        }

        if ($hasConflictingBookings) {
            \Log::warning('Driver has time conflicts', [
                'driver_id' => $request->driver_id,
                'booking_id' => $booking->id
            ]);
            return back()->withErrors(['driver_id' => 'Driver sudah memiliki booking aktif pada periode yang sama.']);
        }

        // Check for car availability conflicts
        $carConflicts = Booking::where('car_id', $booking->car_id)
            ->where('id', '!=', $booking->id)
            ->whereIn('status', ['pending', 'confirmed', 'in_progress'])
            ->where(function($query) use ($booking) {
                $pickupStart = $booking->pickup_date;
                $pickupEnd = $booking->pickup_date->copy()->addHours($booking->duration_hours);
                
                // Check if existing booking overlaps with new booking
                $query->where(function($overlapQuery) use ($pickupStart, $pickupEnd) {
                    $overlapQuery->where('pickup_date', '<', $pickupEnd)
                               ->whereRaw("DATE_ADD(pickup_date, INTERVAL duration_hours HOUR) > ?", [$pickupStart]);
                });
            })
            ->exists();

        if ($carConflicts) {
            return back()->withErrors(['driver_id' => 'Kendaraan sudah digunakan pada periode yang sama.']);
        }

        // Update booking
        $booking->update([
            'driver_id' => $request->driver_id,
            'status' => 'in_progress'
        ]);

        // Update driver status to busy
        $driver->update(['status' => 'busy']);

        \Log::info('Driver assigned successfully', [
            'booking_id' => $booking->id,
            'driver_id' => $driver->id,
            'driver_name' => $driver->name,
            'customer' => $booking->customer_name
        ]);

        return redirect()->route('admin.bookings.index')
            ->with('success', "Driver {$driver->name} berhasil ditugaskan untuk booking ini!");
    }

    /**
     * Complete booking (when driver confirms completion).
     */
    public function complete(Booking $booking)
    {
        // Update booking status to completed
        $booking->update(['status' => 'completed']);

        // Update driver status back to available
        if ($booking->driver) {
            $booking->driver->update(['status' => 'available']);
        }

        // Update car availability
        $car = $booking->car;
        if ($car) {
            $car->decrement('used_units');
            $car->increment('available_units');
            
            // Check if car should be available again
            if ($car->used_units <= 0) {
                $car->update(['is_available' => true]);
            }
        }

        return redirect()->route('admin.bookings.index')
            ->with('success', "Booking untuk {$booking->customer_name} telah selesai!");
    }

    /**
     * Cancel booking.
     */
    public function cancel(Booking $booking)
    {
        // Update booking status to cancelled
        $booking->update(['status' => 'cancelled']);

        // Update driver status back to available if assigned
        if ($booking->driver) {
            $booking->driver->update(['status' => 'available']);
        }

        // Update car availability
        $car = $booking->car;
        if ($car) {
            $car->decrement('used_units');
            $car->increment('available_units');
            
            // Check if car should be available again
            if ($car->used_units <= 0) {
                $car->update(['is_available' => true]);
            }
        }

        return redirect()->route('admin.bookings.index')
            ->with('success', "Booking untuk {$booking->customer_name} telah dibatalkan!");
    }

    /**
     * Show the form for editing the specified booking.
     */
    public function edit(Booking $booking)
    {
        $cars = Car::where('is_available', true)
                   ->where('status', 'Tersedia')
                   ->get();
        
        return view('admin.bookings.edit', compact('booking', 'cars'));
    }

    /**
     * Get duration hours based on package type.
     */
    public function getDurationHours($packageType)
    {
        switch ($packageType) {
            case 'hour':
                return 1;
            case 'day':
                return 24;
            case 'week':
                return 168;
            case 'month':
                return 720;
            case 'custom':
                $months = request('custom_months', 0);
                $days = request('custom_days', 0);
                $hours = request('custom_hours', 0);
                return ($months * 30 * 24) + ($days * 24) + $hours;
            default:
                return 24;
        }
    }

    /**
     * Get package type based on duration hours.
     */
    public function getPackageType($durationHours)
    {
        switch ($durationHours) {
            case 1:
                return 'hour';
            case 24:
                return 'day';
            case 168:
                return 'week';
            case 720:
                return 'month';
            default:
                return 'custom';
        }
    }

    /**
     * Calculate end date based on package type and pickup date.
     */
    public function calculateEndDate($pickupDate, $packageType)
    {
        $startDate = \Carbon\Carbon::parse($pickupDate);
        
        switch ($packageType) {
            case 'day':
                return $startDate->copy()->addDay();
            case 'week':
                return $startDate->copy()->addWeek();
            case 'month':
                return $startDate->copy()->addMonth();
            default:
                return $startDate->copy()->addDay();
        }
    }

    /**
     * Check if booking should be automatically completed.
     */
    public function shouldAutoComplete($booking)
    {
        $endDate = $this->calculateEndDate($booking->pickup_date, $this->getPackageType($booking->duration_hours));
        $now = \Carbon\Carbon::now();
        
        return $now->gte($endDate) && $booking->status === 'in_progress';
    }

    /**
     * Update the specified booking.
     */
    public function update(Request $request, Booking $booking)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:15',
            'car_id' => 'required|exists:cars,id',
            'package_type' => 'required|in:hour,day,week,month,custom',
            'custom_months' => 'required_if:package_type,custom|integer|min:0|max:12',
            'custom_days' => 'required_if:package_type,custom|integer|min:0|max:30',
            'custom_hours' => 'required_if:package_type,custom|integer|min:0|max:23',
            'pickup_date' => 'required|date|after_or_equal:' . \Carbon\Carbon::now('Asia/Makassar')->format('Y-m-d'),
            'pickup_time' => 'required',
            'pickup_location' => 'required|string',
            'payment_method' => 'required|in:cash,transfer,qris,ewallet',
            'total_price' => 'required|numeric|min:0',
            'status' => 'required|in:pending,in_progress,completed',
            'driver_id' => 'nullable|exists:drivers,id',
            'notes' => 'nullable|string',
        ]);

        // Update booking
        $booking->update([
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'car_id' => $request->car_id,
            'pickup_location' => $request->pickup_location,
            'pickup_date' => $request->pickup_date,
            'pickup_time' => $request->pickup_time,
            'duration_hours' => $this->getDurationHours($request->package_type),
            'notes' => $request->notes,
            'payment_method' => $request->payment_method,
            'total_price' => $request->total_price,
            'status' => $request->status,
            'driver_id' => $request->driver_id,
        ]);

        // Update driver status if driver is assigned
        if ($request->driver_id) {
            $driver = Driver::findOrFail($request->driver_id);
            
            // Reset old driver status if different driver is assigned
            if ($booking->driver_id && $booking->driver_id != $request->driver_id) {
                $oldDriver = Driver::find($booking->driver_id);
                if ($oldDriver) {
                    $oldDriver->update(['status' => 'available']);
                }
            }
            
            // Update new driver status
            if ($request->status == 'in_progress') {
                $driver->update(['status' => 'busy']);
            } elseif ($request->status == 'completed') {
                $driver->update(['status' => 'available']);
            }
        } else {
            // If no driver assigned, reset old driver status
            if ($booking->driver_id) {
                $oldDriver = Driver::find($booking->driver_id);
                if ($oldDriver) {
                    $oldDriver->update(['status' => 'available']);
                }
            }
        }

        return redirect()->route('admin.bookings.index')
            ->with('success', 'Booking berhasil diperbarui!');
    }

    /**
     * Update booking status.
     */
    public function updateStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,in_progress,completed,cancelled'
        ]);

        $oldStatus = $booking->status;
        $booking->update(['status' => $request->status]);

        // Auto-update payment status based on booking status
        if ($request->status === 'confirmed' && $booking->payment_status === 'unpaid') {
            $booking->update(['payment_status' => 'pending']);
        } elseif ($request->status === 'completed' && $booking->payment_status === 'pending') {
            $booking->update(['payment_status' => 'paid', 'paid_at' => now()]);
        }

        return response()->json([
            'success' => true,
            'message' => "Status booking berhasil diubah dari {$oldStatus} menjadi {$request->status}!",
            'new_status' => $request->status
        ]);
    }

    /**
     * Update payment status.
     */
    public function updatePaymentStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'payment_status' => 'required|in:unpaid,pending,paid,failed,cancelled,expired'
        ]);

        $oldStatus = $booking->payment_status;
        $data = ['payment_status' => $request->payment_status];

        // Update paid_at if payment status changed to paid
        if ($request->payment_status === 'paid' && $oldStatus !== 'paid') {
            $data['paid_at'] = now();
        }

        $booking->update($data);

        return response()->json([
            'success' => true,
            'message' => "Status pembayaran berhasil diubah dari {$oldStatus} menjadi {$request->payment_status}!",
            'new_status' => $request->payment_status
        ]);
    }


    /**
     * Remove driver from booking.
     */
    public function removeDriver(Booking $booking)
    {
        $booking->update(['driver_id' => null]);

        return response()->json([
            'success' => true,
            'message' => 'Driver berhasil dihapus dari booking ini!'
        ]);
    }

    /**
     * Delete booking.
     */
    public function destroy(Booking $booking)
    {
        // Check if booking can be deleted (only prevent if in_progress)
        if ($booking->status === 'in_progress') {
            return redirect()->route('admin.bookings.index')
                           ->with('error', 'Booking yang sedang berlangsung tidak dapat dihapus!');
        }

        // Delete related data
        $booking->chats()->delete();
        $booking->ratings()->delete();
        $booking->payment()->delete();
        $booking->delete();

        return redirect()->route('admin.bookings.index')
                        ->with('success', 'Booking berhasil dihapus!');
    }

    /**
     * Get booking statistics for dashboard.
     */
    public function getStats()
    {
        $stats = [
            'total_bookings' => Booking::count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'confirmed_bookings' => Booking::where('status', 'confirmed')->count(),
            'in_progress_bookings' => Booking::where('status', 'in_progress')->count(),
            'completed_bookings' => Booking::where('status', 'completed')->count(),
            'cancelled_bookings' => Booking::where('status', 'cancelled')->count(),
            'unpaid_bookings' => Booking::where('payment_status', 'unpaid')->count(),
            'paid_bookings' => Booking::where('payment_status', 'paid')->count(),
            'today_bookings' => Booking::whereDate('pickup_date', today())->count(),
            'this_month_bookings' => Booking::whereMonth('created_at', now()->month)->count(),
            'total_revenue' => Booking::where('payment_status', 'paid')->sum('total_price'),
            'monthly_revenue' => Booking::where('payment_status', 'paid')
                ->whereMonth('created_at', now()->month)
                ->sum('total_price')
        ];

        return response()->json($stats);
    }

    /**
     * Export bookings to PDF/CSV.
     */
    public function export(Request $request)
    {
        $query = Booking::with(['car', 'driver']);

        // Apply same filters as index method
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('pickup_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('pickup_date', '<=', $request->date_to);
        }

        $bookings = $query->orderBy('created_at', 'desc')->get();

        // Check export format
        $format = $request->get('format', 'html');
        
        if ($format === 'csv') {
            return $this->exportToCSV($bookings);
        } elseif ($format === 'pdf') {
            return $this->exportToPDF($bookings);
        }

        // Default: return HTML view for print
        return view('admin.bookings.export', compact('bookings'));
    }

    /**
     * Export bookings to CSV.
     */
    private function exportToCSV($bookings)
    {
        $filename = 'laporan_booking_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0'
        ];

        $callback = function() use ($bookings) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fwrite($file, "\xEF\xBB\xBF");
            
            // CSV Headers
            fputcsv($file, [
                'No',
                'Nama Customer',
                'Nomor HP',
                'Email',
                'Kendaraan',
                'Driver',
                'Lokasi Jemput',
                'Tanggal Jemput',
                'Waktu Jemput',
                'Paket',
                'Total Harga',
                'Metode Pembayaran',
                'Status Booking',
                'Status Pembayaran',
                'Tanggal Booking'
            ]);

            // CSV Data
            $no = 1;
            foreach ($bookings as $booking) {
                $packageType = '';
                if ($booking->duration_hours == 24) {
                    $packageType = 'Per Hari';
                } elseif ($booking->duration_hours == 168) {
                    $packageType = 'Per Minggu';
                } elseif ($booking->duration_hours == 720) {
                    $packageType = 'Per Bulan';
                }

                fputcsv($file, [
                    $no++,
                    $booking->customer_name,
                    $booking->customer_phone,
                    $booking->customer_email ?? '-',
                    $booking->car ? $booking->car->brand . ' ' . $booking->car->model : '-',
                    $booking->driver ? $booking->driver->name : 'Belum Ditugaskan',
                    $booking->pickup_location,
                    $booking->pickup_date->format('d/m/Y'),
                    $booking->pickup_time,
                    $packageType,
                    'Rp ' . number_format($booking->total_price, 0, ',', '.'),
                    ucfirst($booking->payment_method),
                    ucfirst($booking->status),
                    ucfirst($booking->payment_status),
                    $booking->created_at->format('d/m/Y H:i')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export bookings to PDF using reliable method.
     */
    private function exportToPDF($bookings)
    {
        try {
            // Try to use DomPDF if available
            if (file_exists('vendor/dompdf/Dompdf.php')) {
                return $this->generatePDFWithDomPDF($bookings);
            }
            
            // Fallback to HTML with proper PDF headers
            return $this->generateHTMLAsPDF($bookings);
            
        } catch (Exception $e) {
            // Fallback to HTML if PDF generation fails
            return $this->generateHTMLAsPDF($bookings);
        }
    }

    /**
     * Generate PDF using FPDF library.
     */
    private function generatePDFWithFPDF($bookings)
    {
        require_once('vendor/fpdf/fpdf.php');
        
        $pdf = new FPDF('P', 'mm', 'A4');
        $pdf->AddPage();
        
        // Header
        $pdf->SetFont('Arial', 'B', 16);
        $pdf->Cell(0, 10, 'LAPORAN BOOKING KENDARAAN', 0, 1, 'C');
        
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(0, 5, 'Tanggal Laporan: ' . now()->format('d F Y H:i'), 0, 1, 'C');
        $pdf->Cell(0, 5, 'Sistem Travel Mobil Management', 0, 1, 'C');
        $pdf->Ln(10);
        
        // Statistics
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell(0, 8, 'STATISTIK BOOKING', 0, 1, 'L');
        
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell(45, 6, 'Total Booking:', 0, 0, 'L');
        $pdf->Cell(20, 6, $bookings->count(), 0, 1, 'R');
        $pdf->Cell(45, 6, 'Sedang Berlangsung:', 0, 0, 'L');
        $pdf->Cell(20, 6, $bookings->where('status', 'in_progress')->count(), 0, 1, 'R');
        $pdf->Cell(45, 6, 'Selesai:', 0, 0, 'L');
        $pdf->Cell(20, 6, $bookings->where('status', 'completed')->count(), 0, 1, 'R');
        $pdf->Cell(45, 6, 'Total Pendapatan:', 0, 0, 'L');
        $pdf->Cell(20, 6, 'Rp ' . number_format($bookings->sum('total_price'), 0, ',', '.'), 0, 1, 'R');
        $pdf->Ln(10);
        
        // Table header
        $pdf->SetFont('Arial', 'B', 8);
        $pdf->Cell(10, 8, 'No', 1, 0, 'C');
        $pdf->Cell(35, 8, 'Nama Customer', 1, 0, 'C');
        $pdf->Cell(25, 8, 'Nomor HP', 1, 0, 'C');
        $pdf->Cell(30, 8, 'Kendaraan', 1, 0, 'C');
        $pdf->Cell(25, 8, 'Driver', 1, 0, 'C');
        $pdf->Cell(30, 8, 'Tanggal Jemput', 1, 0, 'C');
        $pdf->Cell(20, 8, 'Paket', 1, 0, 'C');
        $pdf->Cell(25, 8, 'Total Harga', 1, 0, 'C');
        $pdf->Cell(20, 8, 'Status', 1, 1, 'C');
        
        // Table data
        $pdf->SetFont('Arial', '', 7);
        $no = 1;
        foreach ($bookings as $booking) {
            $packageType = '';
            if ($booking->duration_hours == 24) {
                $packageType = 'Per Hari';
            } elseif ($booking->duration_hours == 168) {
                $packageType = 'Per Minggu';
            } elseif ($booking->duration_hours == 720) {
                $packageType = 'Per Bulan';
            }
            
            $pdf->Cell(10, 6, $no++, 1, 0, 'C');
            $pdf->Cell(35, 6, substr($booking->customer_name, 0, 20), 1, 0, 'L');
            $pdf->Cell(25, 6, $booking->customer_phone, 1, 0, 'L');
            $pdf->Cell(30, 6, $booking->car ? substr($booking->car->brand . ' ' . $booking->car->model, 0, 15) : '-', 1, 0, 'L');
            $pdf->Cell(25, 6, $booking->driver ? substr($booking->driver->name, 0, 15) : 'Belum Ditugaskan', 1, 0, 'L');
            $pdf->Cell(30, 6, $booking->pickup_date->format('d/m/Y'), 1, 0, 'C');
            $pdf->Cell(20, 6, $packageType, 1, 0, 'C');
            $pdf->Cell(25, 6, 'Rp ' . number_format($booking->total_price, 0, ',', '.'), 1, 0, 'R');
            $pdf->Cell(20, 6, ucfirst($booking->status), 1, 1, 'C');
        }
        
        // Footer
        $pdf->Ln(10);
        $pdf->SetFont('Arial', '', 8);
        $pdf->Cell(0, 5, 'Laporan ini dibuat secara otomatis pada ' . now()->format('d F Y H:i'), 0, 1, 'C');
        $pdf->Cell(0, 5, 'Sistem Travel Mobil Management - Admin Panel', 0, 1, 'C');
        
        // Output PDF
        $filename = 'laporan_booking_' . now()->format('Y-m-d_H-i-s') . '.pdf';
        
        return response($pdf->Output($filename, 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Generate PDF using TCPDF library.
     */
    private function generatePDFWithTCPDF($bookings)
    {
        require_once('vendor/tcpdf/tcpdf.php');
        
        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        
        // Set document information
        $pdf->SetCreator('Travel Mobil System');
        $pdf->SetAuthor('Admin');
        $pdf->SetTitle('Laporan Booking Kendaraan');
        $pdf->SetSubject('Laporan Booking');
        
        // Set margins
        $pdf->SetMargins(15, 15, 15);
        $pdf->SetHeaderMargin(5);
        $pdf->SetFooterMargin(10);
        
        // Add a page
        $pdf->AddPage();
        
        // Set font
        $pdf->SetFont('helvetica', 'B', 16);
        $pdf->Cell(0, 10, 'LAPORAN BOOKING KENDARAAN', 0, 1, 'C');
        
        $pdf->SetFont('helvetica', '', 10);
        $pdf->Cell(0, 5, 'Tanggal Laporan: ' . now()->format('d F Y H:i'), 0, 1, 'C');
        $pdf->Cell(0, 5, 'Sistem Travel Mobil Management', 0, 1, 'C');
        $pdf->Ln(10);
        
        // Statistics
        $pdf->SetFont('helvetica', 'B', 12);
        $pdf->Cell(0, 8, 'STATISTIK BOOKING', 0, 1, 'L');
        
        $pdf->SetFont('helvetica', '', 10);
        $pdf->Cell(45, 6, 'Total Booking:', 0, 0, 'L');
        $pdf->Cell(20, 6, $bookings->count(), 0, 1, 'R');
        $pdf->Cell(45, 6, 'Sedang Berlangsung:', 0, 0, 'L');
        $pdf->Cell(20, 6, $bookings->where('status', 'in_progress')->count(), 0, 1, 'R');
        $pdf->Cell(45, 6, 'Selesai:', 0, 0, 'L');
        $pdf->Cell(20, 6, $bookings->where('status', 'completed')->count(), 0, 1, 'R');
        $pdf->Cell(45, 6, 'Total Pendapatan:', 0, 0, 'L');
        $pdf->Cell(20, 6, 'Rp ' . number_format($bookings->sum('total_price'), 0, ',', '.'), 0, 1, 'R');
        $pdf->Ln(10);
        
        // Table header
        $pdf->SetFont('helvetica', 'B', 8);
        $pdf->Cell(10, 8, 'No', 1, 0, 'C');
        $pdf->Cell(35, 8, 'Nama Customer', 1, 0, 'C');
        $pdf->Cell(25, 8, 'Nomor HP', 1, 0, 'C');
        $pdf->Cell(30, 8, 'Kendaraan', 1, 0, 'C');
        $pdf->Cell(25, 8, 'Driver', 1, 0, 'C');
        $pdf->Cell(30, 8, 'Tanggal Jemput', 1, 0, 'C');
        $pdf->Cell(20, 8, 'Paket', 1, 0, 'C');
        $pdf->Cell(25, 8, 'Total Harga', 1, 0, 'C');
        $pdf->Cell(20, 8, 'Status', 1, 1, 'C');
        
        // Table data
        $pdf->SetFont('helvetica', '', 7);
        $no = 1;
        foreach ($bookings as $booking) {
            $packageType = '';
            if ($booking->duration_hours == 24) {
                $packageType = 'Per Hari';
            } elseif ($booking->duration_hours == 168) {
                $packageType = 'Per Minggu';
            } elseif ($booking->duration_hours == 720) {
                $packageType = 'Per Bulan';
            }
            
            $pdf->Cell(10, 6, $no++, 1, 0, 'C');
            $pdf->Cell(35, 6, substr($booking->customer_name, 0, 20), 1, 0, 'L');
            $pdf->Cell(25, 6, $booking->customer_phone, 1, 0, 'L');
            $pdf->Cell(30, 6, $booking->car ? substr($booking->car->brand . ' ' . $booking->car->model, 0, 15) : '-', 1, 0, 'L');
            $pdf->Cell(25, 6, $booking->driver ? substr($booking->driver->name, 0, 15) : 'Belum Ditugaskan', 1, 0, 'L');
            $pdf->Cell(30, 6, $booking->pickup_date->format('d/m/Y'), 1, 0, 'C');
            $pdf->Cell(20, 6, $packageType, 1, 0, 'C');
            $pdf->Cell(25, 6, 'Rp ' . number_format($booking->total_price, 0, ',', '.'), 1, 0, 'R');
            $pdf->Cell(20, 6, ucfirst($booking->status), 1, 1, 'C');
        }
        
        // Footer
        $pdf->Ln(10);
        $pdf->SetFont('helvetica', '', 8);
        $pdf->Cell(0, 5, 'Laporan ini dibuat secara otomatis pada ' . now()->format('d F Y H:i'), 0, 1, 'C');
        $pdf->Cell(0, 5, 'Sistem Travel Mobil Management - Admin Panel', 0, 1, 'C');
        
        // Output PDF
        $filename = 'laporan_booking_' . now()->format('Y-m-d_H-i-s') . '.pdf';
        
        return response($pdf->Output($filename, 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Generate HTML as PDF with proper headers.
     */
    private function generateHTMLAsPDF($bookings)
    {
        $html = $this->generatePDFHTML($bookings);
        
        $filename = 'laporan_booking_' . now()->format('Y-m-d_H-i-s') . '.html';
        
        return response($html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Generate PDF using DomPDF library.
     */
    private function generatePDFWithDomPDF($bookings)
    {
        require_once('vendor/dompdf/Dompdf.php');
        require_once('vendor/dompdf/Options.php');
        
        $options = new \Dompdf\Options();
        $options->set('defaultFont', 'Arial');
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', true);
        
        $dompdf = new \Dompdf\Dompdf($options);
        
        $html = $this->generatePDFHTML($bookings);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        $filename = 'laporan_booking_' . now()->format('Y-m-d_H-i-s') . '.pdf';
        
        return response($dompdf->output())
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    /**
     * Generate HTML for PDF.
     */
    private function generatePDFHTML($bookings)
    {
        $html = '<!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Laporan Booking Kendaraan</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; font-size: 12px; }
                .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 20px; }
                .header h1 { margin: 0; color: #333; }
                .header p { margin: 5px 0; color: #666; }
                table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                th { background-color: #f2f2f2; font-weight: bold; }
                .stats { margin: 20px 0; padding: 15px; background: #f8f9fa; border-radius: 5px; }
                .stat-item { display: inline-block; margin-right: 30px; text-align: center; }
                .stat-number { font-size: 18px; font-weight: bold; color: #007bff; }
                .stat-label { font-size: 10px; color: #666; }
                .footer { margin-top: 30px; text-align: center; padding-top: 20px; border-top: 1px solid #ddd; color: #666; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>LAPORAN BOOKING KENDARAAN</h1>
                <p>Tanggal Laporan: ' . now()->format('d F Y H:i') . '</p>
                <p>Sistem Travel Mobil Management</p>
            </div>
            
            <div class="stats">
                <div class="stat-item">
                    <div class="stat-number">' . $bookings->count() . '</div>
                    <div class="stat-label">Total Booking</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">' . $bookings->where('status', 'in_progress')->count() . '</div>
                    <div class="stat-label">Sedang Berlangsung</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">' . $bookings->where('status', 'completed')->count() . '</div>
                    <div class="stat-label">Selesai</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">Rp ' . number_format($bookings->sum('total_price'), 0, ',', '.') . '</div>
                    <div class="stat-label">Total Pendapatan</div>
                </div>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Customer</th>
                        <th>Nomor HP</th>
                        <th>Email</th>
                        <th>Kendaraan</th>
                        <th>Driver</th>
                        <th>Lokasi Jemput</th>
                        <th>Tanggal Jemput</th>
                        <th>Paket</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                    </tr>
                </thead>
                <tbody>';

        $no = 1;
        foreach ($bookings as $booking) {
            $packageType = '';
            if ($booking->duration_hours == 24) {
                $packageType = 'Per Hari';
            } elseif ($booking->duration_hours == 168) {
                $packageType = 'Per Minggu';
            } elseif ($booking->duration_hours == 720) {
                $packageType = 'Per Bulan';
            }

            $html .= '<tr>
                <td>' . $no++ . '</td>
                <td>' . $booking->customer_name . '</td>
                <td>' . $booking->customer_phone . '</td>
                <td>' . ($booking->customer_email ?? '-') . '</td>
                <td>' . ($booking->car ? $booking->car->brand . ' ' . $booking->car->model : '-') . '</td>
                <td>' . ($booking->driver ? $booking->driver->name : 'Belum Ditugaskan') . '</td>
                <td>' . $booking->pickup_location . '</td>
                <td>' . $booking->pickup_date->format('d/m/Y H:i') . '</td>
                <td>' . $packageType . '</td>
                <td>Rp ' . number_format($booking->total_price, 0, ',', '.') . '</td>
                <td>' . ucfirst($booking->status) . '</td>
                <td>' . ucfirst($booking->payment_status) . '</td>
            </tr>';
        }

        $html .= '</tbody>
            </table>
            
            <div class="footer">
                <p><strong>Laporan ini dibuat secara otomatis pada ' . now()->format('d F Y H:i') . '</strong></p>
                <p>Sistem Travel Mobil Management - Admin Panel</p>
            </div>
        </body>
        </html>';

        return $html;
    }

    /**
     * Auto-complete bookings based on duration.
     */
    public function autoCompleteBookings()
    {
        try {
            $now = now();
            
            // Find bookings that should be auto-completed
            $bookingsToComplete = Booking::where('status', 'in_progress')
                ->whereHas('driver')
                ->get()
                ->filter(function($booking) {
                    return $this->shouldAutoComplete($booking);
                });

            $completedCount = 0;
            foreach ($bookingsToComplete as $booking) {
                // Calculate actual end date for logging
                $endDate = $this->calculateEndDate($booking->pickup_date, $this->getPackageType($booking->duration_hours));
                
                // Update booking status
                $booking->update([
                    'status' => 'completed',
                    'completed_at' => $now
                ]);

                // Update driver status to available
                if ($booking->driver) {
                    $booking->driver->update(['status' => 'available']);
                }

                // Update car availability
                if ($booking->car) {
                    $booking->car->update(['status' => 'Tersedia']);
                }

                $completedCount++;
                
                // Log the auto-completion
                \Log::info("Booking {$booking->order_id} auto-completed. Package: {$this->getPackageType($booking->duration_hours)}, End Date: {$endDate->format('Y-m-d H:i:s')}");
            }

            return response()->json([
                'success' => true,
                'message' => "Berhasil auto-complete {$completedCount} booking",
                'completed_count' => $completedCount
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get availability calendar data for all cars
     */
    public function getAvailabilityCalendar(Request $request)
    {
        try {
            $carId = $request->get('car_id');
            
            // Log query parameter
            \Log::info('getAvailabilityCalendar called', [
                'car_id' => $carId
            ]);
            
            $query = Car::where('is_available', true)
                       ->where('status', 'Tersedia');
            
            if ($carId) {
                $query->where('id', $carId);
            }
            
            $cars = $query->get();
            
            // Log query result
            \Log::info('Cars query result', [
                'count' => $cars->count(),
                'car_ids' => $cars->pluck('id')->toArray()
            ]);
            
            // If no cars found, try to get all cars (for debugging)
            if ($cars->count() === 0) {
                $allCars = Car::all();
                \Log::warning('No available cars found, but total cars in database:', [
                    'count' => $allCars->count(),
                    'cars' => $allCars->map(function($car) {
                        return [
                            'id' => $car->id,
                            'brand' => $car->brand,
                            'model' => $car->model,
                            'is_available' => $car->is_available,
                            'status' => $car->status
                        ];
                    })->toArray()
                ]);
            }
            
            $carsData = [];
            foreach ($cars as $car) {
                $carsData[] = [
                    'id' => $car->id,
                    'brand' => $car->brand,
                    'model' => $car->model,
                    'type' => $car->type,
                    'seats' => $car->seats,
                    'total_units' => $car->total_units,
                    'active_units' => $car->getActiveUnits(),
                    'price_per_day' => $car->price_per_day,
                    'price_per_hour' => $car->price_per_hour,
                ];
            }
            
            return response()->json([
                'success' => true,
                'cars' => $carsData,
                'total_cars' => count($carsData)
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in getAvailabilityCalendar: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error memuat data kalender: ' . $e->getMessage(),
                'cars' => [],
                'total_cars' => 0
            ], 500);
        }
    }

    /**
     * Get available cars for a specific date and time
     */
    public function getAvailableCars(Request $request)
    {
        try {
            $request->validate([
                'pickup_date' => 'required|date',
                'pickup_time' => 'required',
                'duration_hours' => 'required|integer|min:1'
            ]);

            $pickupDateTime = \Carbon\Carbon::parse($request->pickup_date . ' ' . $request->pickup_time);
            $endDateTime = $pickupDateTime->copy()->addHours($request->duration_hours);

            // Get all available cars
            $allCars = Car::where('is_available', true)
                         ->where('status', 'Tersedia')
                         ->get();

            $availableCars = [];
            
            foreach ($allCars as $car) {
                // Check for conflicts - simplified overlap check
                $conflicts = Booking::where('car_id', $car->id)
                    ->whereIn('status', ['pending', 'in_progress'])
                    ->whereRaw("CONCAT(pickup_date, ' ', pickup_time) <= ?", [$endDateTime->format('Y-m-d H:i:s')])
                    ->whereRaw("DATE_ADD(CONCAT(pickup_date, ' ', pickup_time), INTERVAL duration_hours HOUR) >= ?", [$pickupDateTime->format('Y-m-d H:i:s')])
                    ->exists();

                if (!$conflicts) {
                    $availableCars[] = [
                        'id' => $car->id,
                        'brand' => $car->brand,
                        'model' => $car->model,
                        'type' => $car->type,
                        'seats' => $car->seats,
                        'total_units' => $car->total_units,
                        'active_units' => $car->getActiveUnits(),
                        'available_status' => 'Tersedia'
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'available_cars' => $availableCars,
                'total_available' => count($availableCars)
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in getAvailableCars: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error memuat data mobil: ' . $e->getMessage(),
                'available_cars' => [],
                'total_available' => 0
            ], 500);
        }
    }
}
