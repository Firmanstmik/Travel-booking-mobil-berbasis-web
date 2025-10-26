<?php

namespace App\Http\Controllers\Front;
use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    /**
     * Display a listing of cars for rental page
     */
    public function rental(Request $request)
    {
        $query = Car::available();

        // Filter by type if specified
        if ($request->has('type') && $request->type !== 'all') {
            $query->byType($request->type);
        }

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $query->search($request->search);
        }

        $cars = $query->orderBy('created_at', 'desc')->get();

        // Return JSON for AJAX requests
        if ($request->expectsJson()) {
            return response()->json([
                'cars' => $cars->map(function ($car) {
                    return [
                        'id' => $car->id,
                        'brand' => $car->brand,
                        'model' => $car->model,
                        'type' => $car->type,
                        'status' => $car->status,
                        'rating' => $car->rating,
                        'seats' => $car->seats,
                        'pricePerHour' => $car->price_per_hour,
                        'slug' => $car->slug,
                        'image' => $car->image_url,
                        'whatsapp_url' => $car->whatsapp_booking_url,
                        'formatted_price' => $car->formatted_price,
                        'full_name' => $car->full_name,
                    ];
                })
            ]);
        }

        return view('rental', compact('cars'));
    }

    /**
     * Show specific car details
     */
    public function show(Car $car)
    {
        return view('cars.show', compact('car'));
    }

    /**
     * Get cars data as JSON (for AJAX)
     */
    public function getCarsData(Request $request)
    {
        $query = Car::available();

        // Filter by type
        if ($request->filled('type') && $request->type !== 'all') {
            $query->byType($request->type);
        }

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $cars = $query->get();

        return response()->json($cars->map(function ($car) {
            return [
                'id' => $car->id,
                'brand' => $car->brand,
                'model' => $car->model,
                'type' => $car->type,
                'status' => $car->status,
                'rating' => (float) $car->rating,
                'seats' => $car->seats,
                'pricePerHour' => $car->price_per_hour,
                'pricePerDay' => $car->price_per_day,
                'pricePerWeek' => $car->price_per_week,
                'pricePerMonth' => $car->price_per_month,
                'total_units' => $car->total_units ?? 1,
                'available_units' => $car->getTrulyAvailableUnits(),
                'slug' => $car->slug,
                'image' => $car->image_url,
                'whatsapp_url' => $car->whatsapp_booking_url,
                'year' => $car->year,
                'fuel_type' => $car->fuel_type,
                'transmission' => $car->transmission,
                'features' => $car->features,
                'description' => $car->description,
                'formatted_price' => $car->formatted_price,
                'formatted_price_per_day' => $car->formatted_price_per_day,
                'formatted_price_per_week' => $car->formatted_price_per_week,
                'formatted_price_per_month' => $car->formatted_price_per_month,
                'full_name' => $car->full_name,
                'is_available' => $car->isAvailable(),
            ];
        }));
    }

    /**
     * Generate WhatsApp booking URL for specific car
     */
    public function whatsappBooking(Car $car)
    {
        if (!$car->isBookable()) {
            return response()->json([
                'error' => 'Mobil tidak tersedia untuk dipesan'
            ], 400);
        }

        return response()->json([
            'whatsapp_url' => $car->whatsapp_booking_url,
            'message' => $car->generateWhatsappMessage()
        ]);
    }

    /**
     * Get car types for filter
     */
    public function getCarTypes()
    {
        return response()->json(Car::getCarTypes());
    }

    /**
     * Get featured cars (top rated available cars)
     */
    public function getFeaturedCars($limit = 6)
    {
        $cars = Car::available()
            ->orderBy('rating', 'desc')
            ->limit($limit)
            ->get();

        return response()->json($cars->map(function ($car) {
            return [
                'id' => $car->id,
                'brand' => $car->brand,
                'model' => $car->model,
                'type' => $car->type,
                'rating' => (float) $car->rating,
                'seats' => $car->seats,
                'pricePerHour' => $car->price_per_hour,
                'slug' => $car->slug,
                'image' => $car->image_url,
                'whatsapp_url' => $car->whatsapp_booking_url,
                'formatted_price' => $car->formatted_price,
                'full_name' => $car->full_name,
            ];
        }));
    }

    /**
     * Redirect to WhatsApp for booking
     */
    public function redirectToWhatsApp(Car $car, Request $request)
    {
        if (!$car->isBookable()) {
            return back()->with('error', 'Mobil tidak tersedia untuk dipesan');
        }

        // Custom message if provided
        $customMessage = $request->input('message');
        $whatsappUrl = $car->whatsapp_booking_url;
        
        if ($customMessage) {
            $phoneNumber = $car->whatsapp_number ?: config('app.default_whatsapp_number', '6281234567890');
            $whatsappUrl = "https://wa.me/{$phoneNumber}?text=" . urlencode($customMessage);
        }

        return redirect($whatsappUrl);
    }
}