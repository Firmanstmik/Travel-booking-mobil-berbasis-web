<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
// Facades reserved if needed later

class BookingApiController extends Controller
{
    /**
     * List bookings (optionally filter by car_id or date).
     */
    public function index(Request $request): JsonResponse
    {
        $query = Booking::with('car');

        if ($request->filled('car_id')) {
            $query->where('car_id', $request->integer('car_id'));
        }
        if ($request->filled('date')) {
            $query->whereDate('pickup_date', $request->date('date'));
        }

        $bookings = $query->orderByDesc('id')->limit(200)->get();

        return response()->json(['data' => $bookings]);
    }

    /**
     * Create a booking from the customer app.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'car_id' => 'required|exists:cars,id',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email|max:255',
            'pickup_location' => 'required|string|max:1000',
            'destination_location' => 'required|string|max:1000',
            'pickup_date' => 'required|date',
            'pickup_time' => 'required|string',
            'duration_hours' => 'required|integer|min:1|max:720',
            'notes' => 'nullable|string',
            'payment_method' => 'required|in:transfer,ewallet,whatsapp,cash,qris',
            'total_price' => 'nullable|integer|min:0',
        ]);

        $car = Car::findOrFail($validated['car_id']);
        if (!$car->isAvailable()) {
            return response()->json(['error' => 'Car not available'], 422);
        }

        // Verify capacity for the requested date range (day-level)
        $activeUnits = $car->getActiveUnits();
        $activeStatuses = ['pending', 'confirmed', 'in_progress'];
        $pickupDate = new \Carbon\Carbon($validated['pickup_date'] . ' ' . $validated['pickup_time']);
        $endAt = (clone $pickupDate)->addHours(max(1, (int)$validated['duration_hours']));

        // Count bookings overlapping any day in the requested period
        $overlapping = \App\Models\Booking::where('car_id', $car->id)
            ->whereIn('status', $activeStatuses)
            ->whereDate('pickup_date', '<=', $endAt->toDateString())
            ->get();

        $dayToCount = [];
        $period = new \Carbon\CarbonPeriod($pickupDate->copy()->startOfDay(), $endAt->copy()->subSecond()->endOfDay());
        foreach ($overlapping as $b) {
            $bStart = new \Carbon\Carbon(($b->pickup_date instanceof \Carbon\Carbon ? $b->pickup_date->format('Y-m-d') : $b->pickup_date) . ' ' . ($b->pickup_time ?? '00:00'));
            $bEnd = (clone $bStart)->addHours(max(1, (int)($b->duration_hours ?: 24)));
            $bPeriod = new \Carbon\CarbonPeriod($bStart->copy()->startOfDay(), $bEnd->copy()->subSecond()->endOfDay());
            foreach ($bPeriod as $day) {
                $ymd = $day->format('Y-m-d');
                $dayToCount[$ymd] = ($dayToCount[$ymd] ?? 0) + 1;
            }
        }
        foreach ($period as $day) {
            $ymd = $day->format('Y-m-d');
            if (($dayToCount[$ymd] ?? 0) >= $activeUnits) {
                return response()->json(['error' => 'Selected date range is fully booked'], 422);
            }
        }

        // Calculate a simple price if not provided
        if (!isset($validated['total_price'])) {
            $hours = max(1, (int) $validated['duration_hours']);
            $validated['total_price'] = $hours * (int) $car->price_per_hour;
        }

        $booking = Booking::create([
            'car_id' => $car->id,
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'],
            'customer_email' => $validated['customer_email'] ?? null,
            'pickup_location' => $validated['pickup_location'],
            'destination_location' => $validated['destination_location'],
            'pickup_date' => $validated['pickup_date'],
            'pickup_time' => $validated['pickup_time'],
            'duration_hours' => $validated['duration_hours'],
            'notes' => $validated['notes'] ?? null,
            'payment_method' => $validated['payment_method'] === 'whatsapp' ? 'transfer' : $validated['payment_method'],
            'total_price' => $validated['total_price'],
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ]);

        return response()->json([
            'message' => 'Booking confirmed',
            'data' => $booking->load('car'),
        ], 201);
    }

    /**
     * Show a single booking.
     */
    public function show(int $id): JsonResponse
    {
        $booking = Booking::with('car')->findOrFail($id);
        return response()->json(['data' => $booking]);
    }
}

