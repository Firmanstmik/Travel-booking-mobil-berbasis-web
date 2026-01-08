<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ReviewApiController extends Controller
{
    /**
     * Store a new review from customer
     */
    public function store(Request $request): JsonResponse
    {
        try {
            // Log incoming request for debugging
            Log::info('Review submission attempt', [
                'data' => $request->all()
            ]);

            // Manual validation for better error handling
            $validator = Validator::make($request->all(), [
                'car_id' => 'required|exists:cars,id',
                'rating' => 'required|integer|min:1|max:5',
                'review_text' => 'nullable|string|max:1000',
                'username' => 'nullable|string|max:255',
            ]);

            if ($validator->fails()) {
                Log::warning('Review validation failed', [
                    'errors' => $validator->errors()
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Data tidak valid',
                    'errors' => $validator->errors()
                ], 422);
            }

            $validated = $validator->validated();

            // Create review (approved by default so rating langsung muncul)
            $review = Review::create([
                'car_id' => $validated['car_id'],
                'rating' => $validated['rating'],
                'review_text' => $validated['review_text'] ?? '',
                'username' => $validated['username'] ?? 'Customer',
                'review_date' => now(),
                'status' => 'approved',
                'user_id' => null, // Guest review
            ]);

            Log::info('Review created successfully', [
                'review_id' => $review->id
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Rating berhasil dikirim!',
                'data' => [
                    'id' => $review->id,
                    'rating' => $review->rating,
                    'review_text' => $review->review_text,
                    'status' => $review->status,
                    'car_rating' => [
                        'average' => Review::where('car_id', $review->car_id)
                            ->where('status', 'approved')
                            ->avg('rating') ?? 0,
                        'total' => Review::where('car_id', $review->car_id)
                            ->where('status', 'approved')
                            ->count(),
                    ],
                ]
            ], 201);
            
        } catch (\Exception $e) {
            Log::error('Error storing review', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan rating: ' . $e->getMessage()
            ], 500);
        }
    }
}

