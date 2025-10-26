<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;

/**
 * Shared Booking Controller
 * 
 * Handles shared booking operations including API endpoints
 * for booking management and payment processing.
 */
class BookingController extends Controller
{
    /**
     * Get bookings for the authenticated user.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function index(Request $request)
    {
        if (Auth::check()) {
            $userId = Auth::id();
            $bookings = Booking::with('payment', 'galleries')
                ->where('user_id', $userId)
                ->get();

            if ($bookings->isNotEmpty()) {
                return response()->json(['bookings' => $bookings], 200);
            }

            return response()->json(['message' => 'Maaf anda belum memiliki data pesanan'], 404);
        }

        return response()->json(['error' => 'Unauthorized'], 401);
    }
    /**
     * Create a new booking with payment integration.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createBooking(Request $request)
    {
        Log::info('Create Booking Called', ['request_data' => $request->all()]);

        $validated = $request->validate([
            'province_id' => 'required|integer',
            'province_name' => 'required|string|max:255',
            'regency_id' => 'required|integer',
            'regency_name' => 'required|string|max:255',
            'district_id' => 'required|integer',
            'district_name' => 'required|string|max:255',
            'village_id' => 'required|integer',
            'village_name' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'usage_date' => 'required|date',
            'price' => 'required|numeric',
            'user_id' => 'required|numeric',
            'car_id' => 'required|numeric',
            'car_name' => 'required|string|max:255',
        ]);

        $booking = Booking::create($validated);

        Config::$serverKey = config('services.midtrans.server_key');
        Config::$clientKey = config('services.midtrans.client_key');
        Config::$isProduction = config('services.midtrans.env') === 'production';
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $uniqueOrderId = 'order_' . uniqid();
        $order = [
            'transaction_details' => [
                'order_id' => $uniqueOrderId,
                'gross_amount' => $validated['price'],
            ],
            'customer_details' => [
                'first_name' => $validated['name'],
                'email' => 'customer@example.com',
                'phone' => $validated['phone'],
                'billing_address' => [
                    'address' => $validated['address'],
                    'city' => $validated['district_name'],
                ],
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($order);
            Log::info('Snap Token Response', ['response' => $snapToken]);

            Payment::create([
                'booking_id' => $booking->id,
                'snap_token' => $snapToken,
                'payment_status' => 'pending',
                'order_id' => $uniqueOrderId,
            ]);

            return response()->json(['snap_token' => $snapToken], 200);
        } catch (\Exception $e) {
            Log::error('Payment Error', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
