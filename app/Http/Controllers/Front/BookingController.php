<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Front Booking Controller
 * 
 * Handles booking operations for the frontend including
 * creating, storing, and displaying bookings.
 */
class BookingController extends Controller
{
    /**
     * Show the form for creating a new booking.
     *
     * @param string|null $car_slug
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function create($car_slug = null)
    {
        // Jika ada car_slug, ambil data mobil
        $selectedCar = null;
        if ($car_slug) {
            $selectedCar = Car::where('slug', $car_slug)
                             ->where('is_active', true)
                             ->first();
            
            if (!$selectedCar) {
                return redirect()->back()->with('error', 'Mobil tidak ditemukan!');
            }
        }

        // Ambil semua mobil yang tersedia untuk dropdown
        $cars = Car::active()->available()->get();

        return view('bookings.create', compact('selectedCar', 'cars'));
    }

    /**
     * Store a newly created booking in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'car_id' => 'required|exists:cars,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20|regex:/^[0-9]{10,13}$/',
            'customer_email' => 'nullable|email|max:255',
            'pickup_location' => 'required|string|max:255',
            'destination_location' => 'required|string|max:255',
            'pickup_date' => 'required|date|after_or_equal:today',
            'pickup_time' => 'required|date_format:H:i',
            'duration_hours' => 'required|integer|min:1|max:48',
            'payment_method' => 'required|in:cash,transfer,qris,ewallet',
            'notes' => 'nullable|string|max:1000',
            'total_price' => 'required|integer|min:1'
        ]);

        // Cek availability mobil
        $car = Car::findOrFail($validated['car_id']);
        
        if (!$car->isAvailable()) {
            return redirect()->back()
                           ->with('error', 'Mobil tidak tersedia!')
                           ->withInput();
        }

        // Validasi total price sesuai dengan perhitungan
        $expectedPrice = $validated['duration_hours'] * $car->price_per_hour;
        if ($validated['total_price'] != $expectedPrice) {
            return redirect()->back()
                           ->with('error', 'Total harga tidak sesuai!')
                           ->withInput();
        }

        // Gabungkan tanggal dan waktu pickup untuk validasi
        $pickupDateTime = Carbon::parse($validated['pickup_date'] . ' ' . $validated['pickup_time']);
        
        // Cek apakah waktu pickup tidak bentrok dengan booking lain
        $conflictBooking = Booking::where('car_id', $validated['car_id'])
            ->where('status', '!=', 'cancelled')
            ->where(function($query) use ($pickupDateTime, $validated) {
                $endDateTime = $pickupDateTime->copy()->addHours($validated['duration_hours']);
                $query->whereBetween('pickup_date', [$pickupDateTime, $endDateTime])
                      ->orWhere(function($q) use ($pickupDateTime, $endDateTime) {
                          $q->where('pickup_date', '<=', $pickupDateTime)
                            ->whereRaw('DATE_ADD(pickup_date, INTERVAL duration_hours HOUR) >= ?', [$pickupDateTime]);
                      });
            })
            ->exists();

        if ($conflictBooking) {
            return redirect()->back()
                           ->with('error', 'Mobil sudah dibooking pada waktu tersebut!')
                           ->withInput();
        }

        // Generate order ID untuk payment tracking
        $orderId = 'BOOK-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

        // Create booking
        $booking = Booking::create([
            'order_id' => $orderId,
            'car_id' => $validated['car_id'],
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_email' => $validated['customer_email'],
            'pickup_location' => $validated['pickup_location'],
            'destination_location' => $validated['destination_location'],
            'pickup_date' => $validated['pickup_date'],
            'pickup_time' => $validated['pickup_time'],
            'duration_hours' => $validated['duration_hours'],
            'payment_method' => $validated['payment_method'],
            'notes' => $validated['notes'],
            'total_price' => $validated['total_price'],
            'status' => 'pending',
            'payment_status' => 'unpaid'
        ]);

        // Redirect berdasarkan payment method
        if (in_array($validated['payment_method'], ['transfer', 'qris', 'ewallet'])) {
            // Redirect ke payment gateway atau payment instruction
            return redirect()->route('bookings.payment', $booking->id)
                           ->with('success', 'Booking berhasil dibuat! Silakan lakukan pembayaran.');
        } else {
            // Untuk cash payment
            return redirect()->route('bookings.show', $booking->id)
                           ->with('success', 'Booking berhasil dibuat! Driver akan menghubungi Anda segera.');
        }
    }

    /**
     * Display the specified booking.
     *
     * @param \App\Models\Booking $booking
     * @return \Illuminate\View\View
     */
    public function show(Booking $booking)
    {
        $booking->load('car');
        return view('bookings.show', compact('booking'));
    }

    /**
     * Show payment page for booking.
     *
     * @param \App\Models\Booking $booking
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function payment(Booking $booking)
    {
        // Ensure booking can be paid
        if (!$booking->can_be_paid) {
            return redirect()->route('bookings.show', $booking->id)
                           ->with('error', 'Booking ini tidak dapat dibayar!');
        }

        return view('bookings.payment', compact('booking'));
    }

    /**
     * Show booking management page (admin).
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $bookings = Booking::with('car')
                          ->orderBy('created_at', 'desc')
                          ->paginate(10);
        
        return view('admin.bookings.index', compact('bookings'));
    }

    /**
     * Update booking status (admin).
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Models\Booking $booking
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateStatus(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,in_progress,completed,cancelled'
        ]);

        $booking->update(['status' => $validated['status']]);

        // Update car status based on booking status
        $car = $booking->car;
        switch ($validated['status']) {
            case 'confirmed':
            case 'in_progress':
                if (method_exists($car, 'updateStatus')) {
                    $car->updateStatus('booked');
                }
                break;
            case 'completed':
            case 'cancelled':
                if (method_exists($car, 'updateStatus')) {
                    $car->updateStatus('available');
                }
                break;
        }

        return redirect()->back()->with('success', 'Status booking berhasil diupdate!');
    }

    /**
     * Cancel booking.
     *
     * @param \App\Models\Booking $booking
     * @return \Illuminate\Http\RedirectResponse
     */
    public function cancel(Booking $booking)
    {
        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return redirect()->back()
                           ->with('error', 'Booking tidak dapat dibatalkan!');
        }

        $booking->update(['status' => 'cancelled']);

        // Update car status
        if ($booking->car && method_exists($booking->car, 'updateStatus')) {
            $booking->car->updateStatus('available');
        }

        return redirect()->back()
                       ->with('success', 'Booking berhasil dibatalkan!');
    }

    /**
     * Get available time slots for a car on specific date (AJAX).
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAvailableSlots(Request $request)
    {
        $carId = $request->get('car_id');
        $date = $request->get('date');

        if (!$carId || !$date) {
            return response()->json(['error' => 'Missing parameters'], 400);
        }

        $bookedSlots = Booking::where('car_id', $carId)
            ->where('pickup_date', $date)
            ->where('status', '!=', 'cancelled')
            ->select('pickup_time', 'duration_hours')
            ->get();

        return response()->json(['booked_slots' => $bookedSlots]);
    }
}