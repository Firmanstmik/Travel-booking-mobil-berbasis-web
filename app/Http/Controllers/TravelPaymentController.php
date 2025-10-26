<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Travel Payment Controller
 * 
 * Handles payment operations for travel bookings including
 * payment form display, payment processing, and status updates.
 */
class TravelPaymentController extends Controller
{
    /**
     * Show the payment form for a specific booking.
     *
     * @param int $bookingId
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function show($bookingId)
    {
        $booking = Booking::with(['car', 'payment'])->findOrFail($bookingId);
        
        // Check if booking can be paid
        if ($booking->status !== 'pending' || $booking->payment_status === 'paid') {
            return redirect()->route('travel.booking.show', $bookingId)
                           ->with('error', 'Booking ini tidak dapat dibayar!');
        }

        return view('travel.payment.payment', compact('booking'));
    }

    /**
     * Store payment information and process payment.
     *
     * @param \Illuminate\Http\Request $request
     * @param int $bookingId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request, $bookingId)
    {
        $validated = $request->validate([
            'payment_method' => 'required|in:bank,dana,ovo,gopay',
            'payment_proof' => 'required|file|mimes:jpeg,jpg,png,pdf|max:2048',
            'amount' => 'required|numeric|min:0'
        ]);

        $booking = Booking::findOrFail($bookingId);
        
        // Check if booking can be paid
        if ($booking->status !== 'pending' || $booking->payment_status === 'paid') {
            return redirect()->route('travel.booking.show', $bookingId)
                           ->with('error', 'Booking ini tidak dapat dibayar!');
        }

        // Store payment proof
        $paymentProofPath = null;
        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $filename = 'payment_' . $bookingId . '_' . time() . '.' . $file->getClientOriginalExtension();
            $paymentProofPath = $file->storeAs('public/payments', $filename);
        }

        // Create payment record
        $payment = Payment::create([
            'booking_id' => $bookingId,
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'payment_proof' => $paymentProofPath,
            'payment_status' => 'pending'
        ]);

        // Update booking status to pending payment (not paid yet, waiting for admin verification)
        $booking->update([
            'status' => 'pending',
            'payment_status' => 'pending'
        ]);

        return redirect()->route('travel.payment.success', $payment->id)
                       ->with('success', 'Pembayaran berhasil dikirim! Menunggu konfirmasi admin.');
    }

    /**
     * Show payment success page.
     *
     * @param int $paymentId
     * @return \Illuminate\View\View
     */
    public function success($paymentId)
    {
        $payment = Payment::with(['booking.car'])->findOrFail($paymentId);
        
        // Use bank success page for bank payments
        if ($payment->payment_method === 'bank') {
            return view('travel.payment.bank-success', compact('payment'));
        }
        
        return view('travel.payment.success', compact('payment'));
    }

    /**
     * Show payment failed page.
     *
     * @return \Illuminate\View\View
     */
    public function failed()
    {
        return view('travel.payment.failed');
    }

    /**
     * Update payment status (admin function).
     *
     * @param \Illuminate\Http\Request $request
     * @param int $paymentId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateStatus(Request $request, $paymentId)
    {
        $validated = $request->validate([
            'payment_status' => 'required|in:pending,success,failed'
        ]);

        $payment = Payment::with('booking')->findOrFail($paymentId);
        $payment->update(['payment_status' => $validated['payment_status']]);

        // Update booking status based on payment status
        if ($validated['payment_status'] === 'success') {
            $payment->booking->update([
                'status' => 'paid',
                'payment_status' => 'paid'
            ]);
        } elseif ($validated['payment_status'] === 'failed') {
            $payment->booking->update([
                'status' => 'pending',
                'payment_status' => 'unpaid'
            ]);
        }

        return redirect()->back()
                       ->with('success', 'Status pembayaran berhasil diupdate!');
    }

    /**
     * Show bank payment form for a specific booking or temporary booking.
     *
     * @param string|null $bookingId
     * @return \Illuminate\View\View
     */
    public function showBankForm($bookingId = null)
    {
        $booking = null;
        
        // If bookingId is provided and not 'temp', load the booking
        if ($bookingId && $bookingId !== 'temp') {
            $booking = Booking::with(['car', 'payment'])->findOrFail($bookingId);
            
            // Check if booking can be paid
            if ($booking->status !== 'pending' || $booking->payment_status === 'paid') {
                return redirect()->route('travel.booking.show', $bookingId)
                               ->with('error', 'Booking ini tidak dapat dibayar!');
            }
        } else {
            // Create a temporary booking object for display
            $booking = (object) [
                'id' => 'TEMP',
                'customer_name' => 'Belum diisi',
                'customer_email' => 'Belum diisi',
                'customer_phone' => 'Belum diisi',
                'departure_city' => 'Lombok',
                'destination_city' => 'Lombok',
                'departure_date' => now()->format('Y-m-d'),
                'total_price' => 500000,
                'car' => (object) [
                    'brand' => 'Toyota',
                    'model' => 'Avanza'
                ]
            ];
        }

        return view('travel.payment.bank-payment', compact('booking'));
    }

    /**
     * Store bank payment information and process payment.
     *
     * @param \Illuminate\Http\Request $request
     * @param string|null $bookingId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function storeBankPayment(Request $request, $bookingId = null)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:15',
            'account_number' => 'nullable|string|max:20',
            'bank_name' => 'required|string|in:BRI,BNI,Mandiri,BCA',
            'amount' => 'required|numeric|min:0',
            'payment_proof' => 'required|file|mimes:jpeg,jpg,png,pdf|max:2048'
        ]);

        // If bookingId is 'temp' or null, create a new booking
        if (!$bookingId || $bookingId === 'temp') {
            $booking = Booking::create([
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'departure_city' => 'Lombok',
                'destination_city' => 'Lombok',
                'departure_date' => now()->format('Y-m-d'),
                'pickup_location' => 'Lombok',
                'destination_location' => 'Lombok',
                'pickup_date' => now()->format('Y-m-d'),
                'pickup_time' => '08:00',
                'duration_hours' => 24,
                'total_price' => $validated['amount'],
                'notes' => 'Booking via Bank Payment',
                'status' => 'pending',
                'payment_status' => 'pending'
            ]);
        } else {
            $booking = Booking::findOrFail($bookingId);
            
            // Check if booking can be paid
            if ($booking->status !== 'pending' || $booking->payment_status === 'paid') {
                return redirect()->route('travel.booking.show', $bookingId)
                               ->with('error', 'Booking ini tidak dapat dibayar!');
            }
        }

        // Store payment proof
        $paymentProofPath = null;
        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $filename = 'bank_payment_' . $booking->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $paymentProofPath = $file->storeAs('public/payments', $filename);
        }

        // Create payment record
        $payment = Payment::create([
            'booking_id' => $booking->id,
            'amount' => $validated['amount'],
            'payment_method' => 'bank',
            'payment_proof' => $paymentProofPath,
            'payment_status' => 'pending',
            'bank_name' => $validated['bank_name'],
            'account_number' => $validated['account_number']
        ]);

        // Update booking status to pending payment
        $booking->update([
            'status' => 'pending',
            'payment_status' => 'pending'
        ]);

        return redirect()->route('travel.payment.success', $payment->id)
                       ->with('success', 'Pembayaran via Bank berhasil dikirim! Menunggu konfirmasi admin.');
    }
}


