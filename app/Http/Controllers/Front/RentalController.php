<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\CarRequest;
use App\Models\Category;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RentalController extends Controller
{
    public function index(Request $request)
    {
        $cars = Car::latest()->paginate(6);
        return view('front.rental.index', compact('cars'));
    }
    public function detail($slug)
    {
        $car = Car::with(['galleries', 'reviews.user'])->where('slug', $slug)->firstOrFail();

        return view('front.rental.detail', compact('car'));
    }
    public function booking(Request $request)
    {
        // Show booking form if view exists, otherwise redirect
        if (view()->exists('front.rental.booking')) {
            $carId = $request->query('car_id');
            if ($carId) {
                $car = Car::findOrFail($carId);
                $availabilityUrl = "/api/cars/{$carId}/availability?start=" . now()->format('Y-m-d') . "&end=" . now()->addDays(60)->format('Y-m-d');
                return view('front.rental.booking', compact('car', 'availabilityUrl'));
            }
            return view('front.rental.booking');
        }
        // Fallback to home if booking view doesn't exist
        return redirect()->route('rental');
    }
    public function showByCategory($slug)
    {
        $category = Category::where('slug', $slug)->first();

        if (!$category) {
            
            abort(404);
        }
        $cars = Car::whereHas('category', function ($query) use ($slug) {
            $query->where('slug', $slug);
        })
            ->with(['category', 'reviews' => function ($query) {
                $query->select('car_id', DB::raw('avg(rating) as average_rating'))
                    ->groupBy('car_id');
            }])
            ->paginate(6); 
        foreach ($cars as $car) {
            $car->average_rating = $car->reviews->isNotEmpty() ? $car->reviews[0]->average_rating : null;
        }

        return view('front.rental.byslug', compact('cars', 'category'));
    }
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'email' => 'required|email|max:255',
            'car_id' => 'required|exists:cars,id',
            'province' => 'required|string',
            'regency' => 'required|string',
            'district' => 'required|string',
            'village' => 'required|string',
            'pickup_location' => 'required|string|max:255',
            'pickup_date' => 'required|date',
            'car_price' => 'required|numeric',
        ]);

        CarRequest::create($validatedData);

        return redirect()->back()->with('success', 'Review submitted successfully!');
    }

    /**
     * Store a new booking from the rental form
     */
    public function storeBooking(Request $request)
    {
        try {
            $validated = $request->validate([
                'car_id' => 'required|exists:cars,id',
                'customer_name' => 'required|string|max:255',
                'customer_phone' => 'required|string|max:20',
                'pickup_location' => 'required|string|max:255',
                'pickup_date' => 'required|date',
                'pickup_time' => 'required|string',
                'duration_hours' => 'required|integer|min:1',
                'package_type' => 'required|in:per_day,per_week,per_month',
                'payment_method' => 'required|in:cash,transfer,ewallet',
                'notes' => 'nullable|string',
            ]);

            $car = Car::findOrFail($validated['car_id']);

            // Calculate total price based on package type
            $totalPrice = 0;
            if ($validated['package_type'] === 'per_day') {
                $totalPrice = $car->price_per_day * ceil($validated['duration_hours'] / 24);
            } elseif ($validated['package_type'] === 'per_week') {
                $totalPrice = $car->price_per_week * ceil($validated['duration_hours'] / (24 * 7));
            } elseif ($validated['package_type'] === 'per_month') {
                $totalPrice = $car->price_per_month * ceil($validated['duration_hours'] / (24 * 30));
            }

            // Set payment status based on method
            $paymentStatus = 'pending';
            if ($validated['payment_method'] === 'cash') {
                $paymentStatus = 'pending'; // Cash masih pending sampai dikonfirmasi admin
            }

            // Create booking
            $booking = Booking::create([
                'car_id' => $car->id,
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'],
                'pickup_location' => $validated['pickup_location'],
                'destination_location' => 'Lokasi Akan Ditentukan', // Default untuk rental
                'pickup_date' => $validated['pickup_date'],
                'pickup_time' => $validated['pickup_time'],
                'duration_hours' => $validated['duration_hours'],
                'package_type' => $validated['package_type'],
                'notes' => $validated['notes'] ?? null,
                'payment_method' => $validated['payment_method'],
                'total_price' => $totalPrice,
                'status' => 'pending',
                'payment_status' => $paymentStatus,
                'order_id' => 'ORD-' . time() . '-' . Str::random(8),
            ]);

            // Create payment record
            $payment = Payment::create([
                'booking_id' => $booking->id,
                'amount' => $totalPrice,
                'payment_method' => $validated['payment_method'],
                'snap_token' => 'MANUAL-PAYMENT-' . $booking->order_id,
                'payment_status' => $paymentStatus,
            ]);

            // Redirect to success page
            return redirect()->route('rental.booking.success', $booking->id)
                ->with('success', 'Booking berhasil dibuat!');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput()
                ->with('error', 'Mohon periksa kembali data yang Anda masukkan.');
        } catch (\Exception $e) {
            \Log::error('Booking Error: ' . $e->getMessage());
            \Log::error('Stack Trace: ' . $e->getTraceAsString());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Show booking success page
     */
    public function bookingSuccess(Booking $booking)
    {
        $payment = Payment::where('booking_id', $booking->id)->first();
        return view('front.rental.booking-success', compact('booking', 'payment'));
    }
}

