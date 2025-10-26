<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\Car;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    /**
     * Display a listing of reviews.
     */
    public function index(Request $request)
    {
        try {
            // Get filter parameters
            $rating = $request->get('rating', '');
            $carId = $request->get('car_id', '');
            $startDate = $request->get('start_date', '');
            $endDate = $request->get('end_date', '');

            // Build query
            $query = Review::with(['car', 'user', 'booking']);

            // Apply filters
            if ($rating) {
                $query->where('rating', $rating);
            }

            if ($carId) {
                $query->where('car_id', $carId);
            }

            if ($startDate && $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }

            $reviews = $query->orderBy('created_at', 'desc')->paginate(15);

            // Get filter options
            $cars = Car::select('id', 'brand', 'model')->orderBy('brand')->get();

            // Calculate stats
            $stats = [
                'total_reviews' => Review::count(),
                'average_rating' => Review::avg('rating') ?? 0,
                'today_reviews' => Review::whereDate('created_at', today())->count(),
                'monthly_reviews' => Review::whereMonth('created_at', now()->month)->count(),
            ];

            return view('admin.reviews.index', compact('reviews', 'stats', 'cars', 'rating', 'carId', 'startDate', 'endDate'));
        } catch (\Exception $e) {
            // Fallback data if there's an error
            $reviews = collect();
            $stats = [
                'total_reviews' => 0,
                'average_rating' => 0,
                'today_reviews' => 0,
                'monthly_reviews' => 0,
            ];
            $cars = collect();
            
            return view('admin.reviews.index', compact('reviews', 'stats', 'cars', 'rating', 'carId', 'startDate', 'endDate'));
        }
    }

    /**
     * Show the specified review.
     */
    public function show($id)
    {
        try {
            $review = Review::with(['car', 'user'])->findOrFail($id);
            return view('admin.review.show', compact('review'));
        } catch (\Exception $e) {
            return redirect()->route('admin.review.index')->with('error', 'Review tidak ditemukan.');
        }
    }

    /**
     * Update the specified review status.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:0,1,2'
        ]);

        try {
            $review = Review::findOrFail($id);
            $review->update(['status' => $request->status]);

            return response()->json([
                'success' => true,
                'message' => 'Status review berhasil diperbarui'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status review'
            ], 500);
        }
    }

    /**
     * Approve a review.
     */
    public function approve($id)
    {
        try {
            $review = Review::findOrFail($id);
            $review->update(['status' => 1]); // approved

            return response()->json([
                'success' => true,
                'message' => 'Review berhasil disetujui'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyetujui review'
            ], 500);
        }
    }

    /**
     * Reject a review.
     */
    public function reject($id)
    {
        try {
            $review = Review::findOrFail($id);
            $review->update(['status' => 2]); // rejected

            return response()->json([
                'success' => true,
                'message' => 'Review berhasil ditolak'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menolak review'
            ], 500);
        }
    }

    /**
     * Delete a review.
     */
    public function destroy($id)
    {
        try {
            $review = Review::findOrFail($id);
            $review->delete();

            return response()->json([
                'success' => true,
                'message' => 'Review berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus review'
            ], 500);
        }
    }

    /**
     * Get review statistics.
     */
    public function getStats()
    {
        try {
            $stats = [
                'total_reviews' => Review::count(),
                'pending_reviews' => Review::where('status', 0)->count(),
                'approved_reviews' => Review::where('status', 1)->count(),
                'rejected_reviews' => Review::where('status', 2)->count(),
                'average_rating' => Review::where('status', 1)->avg('rating') ?? 0,
                'five_star_reviews' => Review::where('status', 1)->where('rating', 5)->count(),
                'one_star_reviews' => Review::where('status', 1)->where('rating', 1)->count(),
            ];

            // Rating distribution
            $ratingDistribution = [];
            for ($i = 1; $i <= 5; $i++) {
                $ratingDistribution[$i] = Review::where('status', 1)->where('rating', $i)->count();
            }

            // Recent reviews
            $recentReviews = Review::with(['car', 'user'])
                ->where('status', 1)
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            return response()->json([
                'success' => true,
                'stats' => $stats,
                'rating_distribution' => $ratingDistribution,
                'recent_reviews' => $recentReviews
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'stats' => []]);
        }
    }

    /**
     * Get reviews by car.
     */
    public function getByCar($carId)
    {
        try {
            $reviews = Review::with(['user'])
                ->where('car_id', $carId)
                ->where('status', 1)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'reviews' => $reviews
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil review'
            ], 500);
        }
    }

    /**
     * Bulk update review status.
     */
    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'review_ids' => 'required|array',
            'status' => 'required|in:0,1,2'
        ]);

        try {
            Review::whereIn('id', $request->review_ids)
                ->update(['status' => $request->status]);

            return response()->json([
                'success' => true,
                'message' => 'Status review berhasil diperbarui'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status review'
            ], 500);
        }
    }
}