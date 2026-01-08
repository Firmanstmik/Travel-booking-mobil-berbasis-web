<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Booking;
use App\Models\Review;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CarApiController extends Controller
{
    /**
     * List cars with basic details for the customer app.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Car::query();

        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }

        if ($request->boolean('only_available')) {
            $query->available();
        }

        $cars = $query->orderBy('brand')->get();

        $data = $cars->map(function (Car $car) {
            return $this->serializeCar($car);
        });

        return response()->json(['data' => $data]);
    }

    /**
     * Show a single car by numeric id or slug.
     */
    public function show(string $idOrSlug): JsonResponse
    {
        $car = is_numeric($idOrSlug)
            ? Car::findOrFail((int) $idOrSlug)
            : Car::where('slug', $idOrSlug)->firstOrFail();

        return response()->json(['data' => $this->serializeCar($car, includeRelations: true)]);
    }

    /**
     * Per-day availability for a car between start and end (inclusive).
     * Returns days that are fully booked considering active units.
     */
    public function availability(Request $request, string $idOrSlug): JsonResponse
    {
        $car = is_numeric($idOrSlug)
            ? Car::findOrFail((int) $idOrSlug)
            : Car::where('slug', $idOrSlug)->firstOrFail();

        $start = Carbon::parse($request->input('start', now()->toDateString()))->startOfDay();
        $end = Carbon::parse($request->input('end', now()->copy()->addDays(90)->toDateString()))->endOfDay();

        if ($end->lessThan($start)) {
            return response()->json(['error' => 'Invalid date range'], 422);
        }

        $activeUnits = $car->getActiveUnits();

        // Fetch bookings overlapping the window and considered active
        $activeStatuses = ['pending', 'confirmed', 'in_progress'];
        $bookings = Booking::where('car_id', $car->id)
            ->whereIn('status', $activeStatuses)
            ->whereDate('pickup_date', '<=', $end->toDateString())
            ->get();

        // Build a map of Y-m-d => count of booked units
        $dayToCount = [];
        foreach ($bookings as $booking) {
            $pickupDate = $booking->pickup_date instanceof Carbon
                ? $booking->pickup_date->copy()
                : Carbon::parse($booking->pickup_date);
            $pickupTime = $booking->pickup_time ?? '00:00';
            $startAt = Carbon::parse($pickupDate->format('Y-m-d') . ' ' . $pickupTime);
            $durationHours = (int) ($booking->duration_hours ?: 24);
            $endAt = (clone $startAt)->addHours(max(1, $durationHours));

            // Iterate over each day touched by the booking
            $period = CarbonPeriod::create($startAt->copy()->startOfDay(), $endAt->copy()->subSecond()->endOfDay());
            foreach ($period as $day) {
                $ymd = $day->format('Y-m-d');
                if ($day->lt($start) || $day->gt($end)) {
                    continue;
                }
                $dayToCount[$ymd] = ($dayToCount[$ymd] ?? 0) + 1;
            }
        }

        $unavailableDates = [];
        foreach (CarbonPeriod::create($start, $end) as $day) {
            $ymd = $day->format('Y-m-d');
            $count = $dayToCount[$ymd] ?? 0;
            if ($count >= $activeUnits || !$car->is_available || $car->status !== Car::STATUS_TERSEDIA) {
                $unavailableDates[] = $ymd;
            }
        }

        return response()->json([
            'car_id' => $car->id,
            'start' => $start->toDateString(),
            'end' => $end->toDateString(),
            'active_units' => $activeUnits,
            'unavailable_dates' => $unavailableDates,
        ]);
    }

    /**
     * Serialize a car for API output.
     */
    private function serializeCar(Car $car, bool $includeRelations = false): array
    {
        // Get image URL properly
        $imageUrl = null;
        if ($car->image) {
            // Image is stored in vehicles/ folder in storage
            $imageUrl = asset('storage/' . $car->image);
            
            // Verify file exists
            if (!file_exists(storage_path('app/public/' . $car->image))) {
                $imageUrl = null;
            }
        }
        
        // Get average rating from reviews
        $averageRating = Review::where('car_id', $car->id)
            ->where('status', 'approved') // Only approved reviews
            ->avg('rating');
        $reviewCount = Review::where('car_id', $car->id)
            ->where('status', 'approved')
            ->count();
        
        $data = [
            'id' => $car->id,
            'slug' => $car->slug,
            'brand' => $car->brand,
            'model' => $car->model,
            'full_name' => $car->full_name,
            'type' => $car->type,
            'status' => $car->status,
            'is_available' => (bool) $car->is_available,
            'seats' => (int) $car->seats,
            'year' => $car->year,
            'fuel_type' => $car->fuel_type,
            'transmission' => $car->transmission,
            'price_per_hour' => (int) $car->price_per_hour,
            'price_per_day' => $car->price_per_day,
            'price_per_week' => $car->price_per_week,
            'price_per_month' => $car->price_per_month,
            'total_units' => (int) ($car->total_units ?? 1),
            'available_units' => (int) $car->getTrulyAvailableUnits(),
            'image_url' => $imageUrl ?? '/images/car-placeholder.png',
            'image' => $car->image, // Include raw image path
            'whatsapp_number' => $car->whatsapp_number,
            'available_pricing' => $car->getAvailablePricingPackages(),
            'available' => $car->isAvailable(),
            'rating' => $averageRating ? round($averageRating, 1) : 0,
            'review_count' => $reviewCount,
        ];

        if ($includeRelations) {
            $data['bookings_count'] = $car->bookings()->count();
        }

        return $data;
    }
}

