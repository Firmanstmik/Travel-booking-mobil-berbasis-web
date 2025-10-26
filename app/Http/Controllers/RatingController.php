<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use App\Models\Booking;
use App\Models\Driver;
use App\Models\Car;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ratings = Rating::with(['booking', 'user', 'driver', 'car', 'tour'])
                        ->latest()
                        ->paginate(15);

        return view('admin.ratings.index', compact('ratings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $bookings = Booking::where('status', 'completed')
                          ->where('payment_status', 'paid')
                          ->whereDoesntHave('ratings', function($query) {
                              $query->where('user_id', Auth::id());
                          })
                          ->with(['car', 'driver', 'tour'])
                          ->get();

        return view('front.ratings.create', compact('bookings'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'rating' => 'required|integer|min:1|max:5',
            'feedback' => 'nullable|string|max:1000',
            'rating_details' => 'nullable|array',
            'rating_details.service' => 'nullable|integer|min:1|max:5',
            'rating_details.cleanliness' => 'nullable|integer|min:1|max:5',
            'rating_details.punctuality' => 'nullable|integer|min:1|max:5',
            'rating_details.communication' => 'nullable|integer|min:1|max:5',
            'rating_details.value' => 'nullable|integer|min:1|max:5'
        ]);

        $booking = Booking::findOrFail($validated['booking_id']);

        // Check if user has access to this booking
        if (Auth::user()->id !== $booking->user_id) {
            return redirect()->back()
                           ->with('error', 'Unauthorized access to booking.');
        }

        // Check if booking is completed and paid
        if ($booking->status !== 'completed' || $booking->payment_status !== 'paid') {
            return redirect()->back()
                           ->with('error', 'Rating hanya dapat diberikan untuk booking yang sudah selesai dan dibayar.');
        }

        // Check if user has already rated this booking
        $existingRating = Rating::where('booking_id', $booking->id)
                                ->where('user_id', Auth::id())
                                ->first();

        if ($existingRating) {
            return redirect()->back()
                           ->with('error', 'Anda sudah memberikan rating untuk booking ini.');
        }

        // Determine what to rate
        $ratingData = [
            'booking_id' => $booking->id,
            'user_id' => Auth::id(),
            'rating' => $validated['rating'],
            'feedback' => $validated['feedback'],
            'rating_details' => $validated['rating_details'] ?? null
        ];

        // Add specific ratings based on booking type
        if ($booking->car_id) {
            $ratingData['car_id'] = $booking->car_id;
        }

        if ($booking->driver_id) {
            $ratingData['driver_id'] = $booking->driver_id;
        }

        if ($booking->tour_id) {
            $ratingData['tour_id'] = $booking->tour_id;
        }

        $rating = Rating::create($ratingData);

        return redirect()->route('ratings.show', $rating)
                        ->with('success', 'Rating berhasil disimpan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Rating $rating)
    {
        $rating->load(['booking', 'user', 'driver', 'car', 'tour']);
        
        return view('front.ratings.show', compact('rating'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Rating $rating)
    {
        // Check if user can edit this rating
        if (Auth::user()->id !== $rating->user_id) {
            abort(403, 'Unauthorized access to rating.');
        }

        $booking = $rating->booking;
        
        return view('front.ratings.edit', compact('rating', 'booking'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Rating $rating)
    {
        // Check if user can edit this rating
        if (Auth::user()->id !== $rating->user_id) {
            abort(403, 'Unauthorized access to rating.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'feedback' => 'nullable|string|max:1000',
            'rating_details' => 'nullable|array',
            'rating_details.service' => 'nullable|integer|min:1|max:5',
            'rating_details.cleanliness' => 'nullable|integer|min:1|max:5',
            'rating_details.punctuality' => 'nullable|integer|min:1|max:5',
            'rating_details.communication' => 'nullable|integer|min:1|max:5',
            'rating_details.value' => 'nullable|integer|min:1|max:5'
        ]);

        $rating->update($validated);

        return redirect()->route('ratings.show', $rating)
                        ->with('success', 'Rating berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Rating $rating)
    {
        // Check if user can delete this rating
        if (Auth::user()->id !== $rating->user_id) {
            abort(403, 'Unauthorized access to rating.');
        }

        $rating->delete();

        return redirect()->route('ratings.index')
                        ->with('success', 'Rating berhasil dihapus!');
    }

    /**
     * Get ratings for a specific item (car, driver, tour).
     */
    public function getRatings(Request $request)
    {
        $type = $request->get('type'); // car, driver, tour
        $id = $request->get('id');

        $query = Rating::with(['user', 'booking']);

        switch ($type) {
            case 'car':
                $query->where('car_id', $id);
                break;
            case 'driver':
                $query->where('driver_id', $id);
                break;
            case 'tour':
                $query->where('tour_id', $id);
                break;
            default:
                return response()->json(['error' => 'Invalid type'], 400);
        }

        $ratings = $query->public()
                         ->latest()
                         ->paginate(10);

        return response()->json($ratings);
    }

    /**
     * Get rating statistics for an item.
     */
    public function getStats(Request $request)
    {
        $type = $request->get('type');
        $id = $request->get('id');

        $query = Rating::query();

        switch ($type) {
            case 'car':
                $query->where('car_id', $id);
                break;
            case 'driver':
                $query->where('driver_id', $id);
                break;
            case 'tour':
                $query->where('tour_id', $id);
                break;
            default:
                return response()->json(['error' => 'Invalid type'], 400);
        }

        $stats = [
            'total_ratings' => $query->count(),
            'average_rating' => $query->avg('rating'),
            'rating_distribution' => [
                '5' => $query->where('rating', 5)->count(),
                '4' => $query->where('rating', 4)->count(),
                '3' => $query->where('rating', 3)->count(),
                '2' => $query->where('rating', 2)->count(),
                '1' => $query->where('rating', 1)->count(),
            ]
        ];

        return response()->json($stats);
    }

    /**
     * Get user's ratings.
     */
    public function userRatings()
    {
        $ratings = Auth::user()->ratings()
                              ->with(['booking', 'driver', 'car', 'tour'])
                              ->latest()
                              ->paginate(15);

        return view('front.ratings.user-ratings', compact('ratings'));
    }

    /**
     * Toggle rating visibility.
     */
    public function toggleVisibility(Rating $rating)
    {
        // Check if user can modify this rating
        if (Auth::user()->id !== $rating->user_id) {
            abort(403, 'Unauthorized access to rating.');
        }

        $rating->update(['is_public' => !$rating->is_public]);

        return response()->json([
            'success' => true,
            'is_public' => $rating->is_public
        ]);
    }

    /**
     * Get rating form for booking.
     */
    public function getRatingForm($bookingId)
    {
        $booking = Booking::with(['car', 'driver', 'tour'])
                          ->findOrFail($bookingId);

        // Check if user has access to this booking
        if (Auth::user()->id !== $booking->user_id) {
            abort(403, 'Unauthorized access to booking.');
        }

        // Check if booking is completed and paid
        if ($booking->status !== 'completed' || $booking->payment_status !== 'paid') {
            return response()->json(['error' => 'Booking belum selesai atau belum dibayar'], 400);
        }

        // Check if already rated
        $existingRating = Rating::where('booking_id', $booking->id)
                                ->where('user_id', Auth::id())
                                ->first();

        if ($existingRating) {
            return response()->json(['error' => 'Booking sudah dirating'], 400);
        }

        return view('front.ratings.partials.rating-form', compact('booking'));
    }
}