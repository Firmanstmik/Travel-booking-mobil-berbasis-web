<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Travel Booking Controller
 * 
 * Handles travel booking operations including creating,
 * storing, and displaying travel bookings.
 */
class TravelBookingController extends Controller
{
    /**
     * Show the form for creating a new travel booking.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        $cars = Car::where('is_available', true)->get();
        return view('travel.booking.create', compact('cars'));
    }

    /**
     * Store a newly created travel booking in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:15',
            'departure_city' => 'required|string|max:255',
            'destination_city' => 'required|string|max:255',
            'departure_date' => 'required|date|after_or_equal:today',
            'car_id' => 'required|exists:cars,id',
            'price' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:1000'
        ]);

        // Get the selected car
        $car = Car::findOrFail($validated['car_id']);
        
        // Calculate price if not provided
        if (!$validated['price']) {
            $validated['price'] = $car->price_per_hour * 24; // Default 24 hours
        }

        // Create booking
        $booking = Booking::create([
            'car_id' => $validated['car_id'],
            'customer_name' => $validated['name'],
            'customer_email' => $validated['email'],
            'customer_phone' => $validated['phone'],
            'departure_city' => $validated['departure_city'],
            'destination_city' => $validated['destination_city'],
            'departure_date' => $validated['departure_date'],
            'pickup_location' => $validated['departure_city'],
            'destination_location' => $validated['destination_city'],
            'pickup_date' => $validated['departure_date'],
            'pickup_time' => '08:00', // Default pickup time
            'duration_hours' => 24, // Default 24 hours
            'total_price' => $validated['price'],
            'notes' => $validated['notes'],
            'status' => 'pending',
            'payment_status' => 'unpaid'
        ]);

        return redirect()->route('travel.booking.show', $booking->id)
                       ->with('success', 'Booking berhasil dibuat! Silakan lakukan pembayaran.');
    }

    /**
     * Display the specified travel booking.
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        $booking = Booking::with(['car', 'payment'])->findOrFail($id);
        return view('travel.booking.show', compact('booking'));
    }

    /**
     * Update the specified travel booking status.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,paid,cancelled'
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update(['status' => $validated['status']]);

        return redirect()->back()
                       ->with('success', 'Status booking berhasil diupdate!');
    }
}


