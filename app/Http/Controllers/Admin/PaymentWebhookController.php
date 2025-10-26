<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Booking;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class PaymentWebhookController extends Controller
{
    /**
     * Handle bank payment webhook.
     */
    public function handleBankPayment(Request $request)
    {
        try {
            // Validate webhook signature (implement sesuai provider pembayaran)
            if (!$this->validateWebhookSignature($request)) {
                Log::warning('Invalid webhook signature', ['request' => $request->all()]);
                return response()->json(['error' => 'Invalid signature'], 400);
            }

            $data = $request->all();
            
            // Extract payment information from webhook
            $bookingId = $data['booking_id'] ?? null;
            $amount = $data['amount'] ?? null;
            $status = $data['status'] ?? null;
            $transactionId = $data['transaction_id'] ?? null;
            $paymentProof = $data['payment_proof'] ?? null;

            if (!$bookingId || !$amount || !$status) {
                Log::error('Missing required webhook data', ['data' => $data]);
                return response()->json(['error' => 'Missing required data'], 400);
            }

            // Find booking
            $booking = Booking::find($bookingId);
            if (!$booking) {
                Log::error('Booking not found', ['booking_id' => $bookingId]);
                return response()->json(['error' => 'Booking not found'], 404);
            }

            // Check if payment already exists
            $existingPayment = Payment::where('booking_id', $bookingId)->first();
            if ($existingPayment) {
                Log::info('Payment already exists for booking', ['booking_id' => $bookingId]);
                return response()->json(['message' => 'Payment already processed'], 200);
            }

            DB::beginTransaction();

            try {
                // Create payment record
                $payment = Payment::create([
                    'booking_id' => $bookingId,
                    'amount' => $amount,
                    'payment_method' => 'bank_transfer',
                    'payment_status' => $status === 'success' ? 'success' : 'failed',
                    'transaction_id' => $transactionId,
                    'payment_proof' => $paymentProof,
                    'notes' => 'Pembayaran otomatis via bank'
                ]);

                // Update booking status if payment is successful
                if ($status === 'success') {
                    $booking->update([
                        'payment_status' => 'success',
                        'paid_at' => now(),
                        'status' => 'confirmed'
                    ]);

                    Log::info('Payment processed successfully', [
                        'payment_id' => $payment->id,
                        'booking_id' => $bookingId,
                        'amount' => $amount
                    ]);
                }

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Payment processed successfully',
                    'payment_id' => $payment->id
                ]);

            } catch (\Exception $e) {
                DB::rollback();
                Log::error('Error processing payment', [
                    'error' => $e->getMessage(),
                    'booking_id' => $bookingId
                ]);
                
                return response()->json(['error' => 'Payment processing failed'], 500);
            }

        } catch (\Exception $e) {
            Log::error('Webhook processing error', [
                'error' => $e->getMessage(),
                'request' => $request->all()
            ]);
            
            return response()->json(['error' => 'Internal server error'], 500);
        }
    }

    /**
     * Validate webhook signature.
     */
    private function validateWebhookSignature(Request $request)
    {
        // Implement signature validation based on your payment provider
        // This is a placeholder implementation
        $signature = $request->header('X-Signature');
        $secret = config('app.payment_webhook_secret', 'your-secret-key');
        
        $expectedSignature = hash_hmac('sha256', $request->getContent(), $secret);
        
        return hash_equals($expectedSignature, $signature);
    }

    /**
     * Handle manual payment confirmation.
     */
    public function confirmManualPayment(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'payment_proof' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120'
        ]);

        $booking = Booking::find($request->booking_id);
        
        // Check if payment already exists
        $existingPayment = Payment::where('booking_id', $request->booking_id)->first();
        if ($existingPayment) {
            return response()->json([
                'success' => false,
                'message' => 'Booking ini sudah memiliki pembayaran!'
            ], 400);
        }

        DB::beginTransaction();

        try {
            $data = $request->only(['booking_id', 'amount', 'payment_method']);
            $data['payment_status'] = 'success';
            $data['notes'] = 'Pembayaran manual via ' . $request->payment_method;

            // Handle payment proof upload
            if ($request->hasFile('payment_proof')) {
                $proofPath = $request->file('payment_proof')->store('payment-proofs', 'public');
                $data['payment_proof'] = $proofPath;
            }

            $payment = Payment::create($data);

            // Update booking status
            $booking->update([
                'payment_status' => 'success',
                'paid_at' => now(),
                'status' => 'confirmed'
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran berhasil dikonfirmasi!',
                'payment_id' => $payment->id
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error confirming manual payment', [
                'error' => $e->getMessage(),
                'booking_id' => $request->booking_id
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengonfirmasi pembayaran!'
            ], 500);
        }
    }

    /**
     * Get payment statistics for dashboard.
     */
    public function getPaymentStats()
    {
        $stats = [
            'total_revenue' => Payment::where('payment_status', 'success')->sum('amount'),
            'monthly_revenue' => Payment::where('payment_status', 'success')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('amount'),
            'pending_payments' => Payment::where('payment_status', 'pending')->count(),
            'successful_payments' => Payment::where('payment_status', 'success')->count(),
            'failed_payments' => Payment::where('payment_status', 'failed')->count(),
            'bank_payments' => Payment::where('payment_method', 'bank_transfer')
                ->where('payment_status', 'success')
                ->sum('amount'),
            'whatsapp_payments' => Payment::where('payment_method', 'whatsapp')
                ->where('payment_status', 'success')
                ->sum('amount')
        ];

        return response()->json($stats);
    }
}
