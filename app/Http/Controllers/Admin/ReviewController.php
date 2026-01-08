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
            if ($rating !== '') {
                $query->where('rating', $rating);
            }

            if ($carId !== '') {
                $query->where('car_id', $carId);
            }

            if ($startDate && $endDate) {
                $query->whereBetween('created_at', [
                    $startDate . ' 00:00:00',
                    $endDate . ' 23:59:59'
                ]);
            }

            $reviews = $query->orderBy('created_at', 'desc')->paginate(15);

            // Get filter options
            $cars = Car::select('id', 'brand', 'model')
                ->orderBy('brand')
                ->orderBy('model')
                ->get();

            // Calculate stats
            $stats = [
                'total_reviews' => Review::count(),
                'average_rating' => round((float) Review::avg('rating'), 2),
                'today_reviews' => Review::whereDate('created_at', today())->count(),
                'monthly_reviews' => Review::whereMonth('created_at', now()->month)->count(),
                'pending_reviews' => Review::where('status', 'pending')->count(),
                'approved_reviews' => Review::where('status', 'approved')->count(),
                'rejected_reviews' => Review::where('status', 'rejected')->count(),
            ];

            // Aggregate rating summary per car
            $carReviewStats = Review::select(
                    'car_id',
                    DB::raw('COUNT(*) as total_reviews'),
                    DB::raw('AVG(rating) as average_rating'),
                    DB::raw("SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_reviews"),
                    DB::raw("SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved_reviews"),
                    DB::raw("SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected_reviews")
                )
                ->whereNotNull('car_id')
                ->groupBy('car_id')
                ->with(['car:id,brand,model,slug'])
                ->orderByDesc('total_reviews')
                ->get();

            return view('admin.reviews.index', compact(
                'reviews',
                'stats',
                'cars',
                'rating',
                'carId',
                'startDate',
                'endDate',
                'carReviewStats'
            ));
        } catch (\Exception $e) {
            // Fallback data if there's an error
            $reviews = collect();
            $stats = [
                'total_reviews' => 0,
                'average_rating' => 0,
                'today_reviews' => 0,
                'monthly_reviews' => 0,
                'pending_reviews' => 0,
                'approved_reviews' => 0,
                'rejected_reviews' => 0,
            ];
            $cars = collect();
            $carReviewStats = collect();
            
            return view('admin.reviews.index', compact(
                'reviews',
                'stats',
                'cars',
                'rating',
                'carId',
                'startDate',
                'endDate',
                'carReviewStats'
            ));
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
            'status' => 'required|in:pending,approved,rejected'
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
    public function approve(Request $request, $id)
    {
        try {
            $review = Review::findOrFail($id);
            $review->update(['status' => 'approved']); // approved

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Review berhasil disetujui'
                ]);
            }

            return redirect()->route('admin.reviews.index')
                ->with('success', 'Review berhasil disetujui');
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menyetujui review'
                ], 500);
            }

            return redirect()->route('admin.reviews.index')
                ->with('error', 'Gagal menyetujui review');
        }
    }

    /**
     * Reject a review.
     */
    public function reject(Request $request, $id)
    {
        try {
            $review = Review::findOrFail($id);
            $review->update(['status' => 'rejected']); // rejected

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Review berhasil ditolak'
                ]);
            }

            return redirect()->route('admin.reviews.index')
                ->with('success', 'Review berhasil ditolak');
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menolak review'
                ], 500);
            }

            return redirect()->route('admin.reviews.index')
                ->with('error', 'Gagal menolak review');
        }
    }

    /**
     * Delete a review.
     */
    public function destroy(Request $request, $id)
    {
        try {
            $review = Review::findOrFail($id);
            $review->delete();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Review berhasil dihapus'
                ]);
            }

            return redirect()->route('admin.reviews.index')
                ->with('success', 'Review berhasil dihapus');
        } catch (\Exception $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus review'
                ], 500);
            }

            return redirect()->route('admin.reviews.index')
                ->with('error', 'Gagal menghapus review');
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
                'pending_reviews' => Review::where('status', 'pending')->count(),
                'approved_reviews' => Review::where('status', 'approved')->count(),
                'rejected_reviews' => Review::where('status', 'rejected')->count(),
                'average_rating' => Review::where('status', 'approved')->avg('rating') ?? 0,
                'five_star_reviews' => Review::where('status', 'approved')->where('rating', 5)->count(),
                'one_star_reviews' => Review::where('status', 'approved')->where('rating', 1)->count(),
            ];

            // Rating distribution
            $ratingDistribution = [];
            for ($i = 1; $i <= 5; $i++) {
                $ratingDistribution[$i] = Review::where('status', 'approved')->where('rating', $i)->count();
            }

            // Recent reviews
            $recentReviews = Review::with(['car', 'user'])
                ->where('status', 'approved')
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
                ->where('status', 'approved')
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
            'status' => 'required|in:pending,approved,rejected'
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