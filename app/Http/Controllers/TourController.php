<?php

namespace App\Http\Controllers;

use App\Models\Tour;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TourController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tours = Tour::with(['bookings', 'ratings'])
                     ->active()
                     ->paginate(12);

        $categories = Tour::getCategories();
        
        return view('front.tours.index', compact('tours', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Tour::getCategories();
        return view('admin.tours.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'category' => 'required|string|in:' . implode(',', array_keys(Tour::getCategories())),
            'duration_hours' => 'required|integer|min:1',
            'max_participants' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
            'highlights' => 'nullable|array',
            'included' => 'nullable|array',
            'excluded' => 'nullable|array',
            'is_featured' => 'boolean'
        ]);

        // Handle image uploads
        if ($request->hasFile('images')) {
            $imagePaths = [];
            foreach ($request->file('images') as $image) {
                $imagePath = $image->store('tours/images', 'public');
                $imagePaths[] = $imagePath;
            }
            $validated['images'] = $imagePaths;
        }

        // Generate slug
        $validated['slug'] = Str::slug($validated['title']);
        
        // Ensure slug is unique
        $originalSlug = $validated['slug'];
        $count = 1;
        while (Tour::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $count;
            $count++;
        }

        Tour::create($validated);

        return redirect()->route('admin.tours.index')
                        ->with('success', 'Tour berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Tour $tour)
    {
        $tour->load(['bookings', 'ratings.user']);
        
        // Get related tours
        $relatedTours = Tour::where('category', $tour->category)
                           ->where('id', '!=', $tour->id)
                           ->active()
                           ->limit(4)
                           ->get();

        return view('front.tours.show', compact('tour', 'relatedTours'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Tour $tour)
    {
        $categories = Tour::getCategories();
        return view('admin.tours.edit', compact('tour', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tour $tour)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'category' => 'required|string|in:' . implode(',', array_keys(Tour::getCategories())),
            'duration_hours' => 'required|integer|min:1',
            'max_participants' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
            'highlights' => 'nullable|array',
            'included' => 'nullable|array',
            'excluded' => 'nullable|array',
            'is_active' => 'boolean',
            'is_featured' => 'boolean'
        ]);

        // Handle image uploads
        if ($request->hasFile('images')) {
            // Delete old images
            if ($tour->images) {
                foreach ($tour->images as $image) {
                    Storage::disk('public')->delete($image);
                }
            }

            $imagePaths = [];
            foreach ($request->file('images') as $image) {
                $imagePath = $image->store('tours/images', 'public');
                $imagePaths[] = $imagePath;
            }
            $validated['images'] = $imagePaths;
        }

        // Update slug if title changed
        if ($tour->title !== $validated['title']) {
            $validated['slug'] = Str::slug($validated['title']);
            
            // Ensure slug is unique
            $originalSlug = $validated['slug'];
            $count = 1;
            while (Tour::where('slug', $validated['slug'])->where('id', '!=', $tour->id)->exists()) {
                $validated['slug'] = $originalSlug . '-' . $count;
                $count++;
            }
        }

        $tour->update($validated);

        return redirect()->route('admin.tours.index')
                        ->with('success', 'Tour berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tour $tour)
    {
        // Delete images
        if ($tour->images) {
            foreach ($tour->images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        $tour->delete();

        return redirect()->route('admin.tours.index')
                        ->with('success', 'Tour berhasil dihapus!');
    }

    /**
     * Search tours.
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        $category = $request->get('category');
        $priceMin = $request->get('price_min');
        $priceMax = $request->get('price_max');

        $tours = Tour::active();

        if ($query) {
            $tours->search($query);
        }

        if ($category) {
            $tours->byCategory($category);
        }

        if ($priceMin) {
            $tours->where('price', '>=', $priceMin);
        }

        if ($priceMax) {
            $tours->where('price', '<=', $priceMax);
        }

        $tours = $tours->with(['bookings', 'ratings'])
                       ->paginate(12);

        $categories = Tour::getCategories();

        return view('front.tours.index', compact('tours', 'categories', 'query', 'category', 'priceMin', 'priceMax'));
    }

    /**
     * Get tours by category.
     */
    public function byCategory($category)
    {
        $tours = Tour::active()
                     ->byCategory($category)
                     ->with(['bookings', 'ratings'])
                     ->paginate(12);

        $categories = Tour::getCategories();

        return view('front.tours.index', compact('tours', 'categories', 'category'));
    }

    /**
     * Book a tour.
     */
    public function book(Request $request, Tour $tour)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'required|string|max:15',
            'participants' => 'required|integer|min:1|max:' . $tour->max_participants,
            'tour_date' => 'required|date|after:today',
            'notes' => 'nullable|string'
        ]);

        // Create booking
        $booking = Booking::create([
            'tour_id' => $tour->id,
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'],
            'participants' => $validated['participants'],
            'tour_date' => $validated['tour_date'],
            'notes' => $validated['notes'],
            'total_price' => $tour->price * $validated['participants'],
            'status' => 'pending',
            'payment_status' => 'unpaid'
        ]);

        return redirect()->route('travel.payment.bank', $booking->id)
                        ->with('success', 'Booking berhasil dibuat! Silakan lakukan pembayaran.');
    }

    /**
     * Get featured tours.
     */
    public function featured()
    {
        $tours = Tour::active()
                     ->featured()
                     ->with(['bookings', 'ratings'])
                     ->limit(6)
                     ->get();

        return response()->json($tours);
    }

    /**
     * Get tour statistics.
     */
    public function getStats(Tour $tour)
    {
        $stats = [
            'total_bookings' => $tour->bookings()->count(),
            'completed_bookings' => $tour->bookings()->where('status', 'completed')->count(),
            'average_rating' => $tour->rating,
            'total_reviews' => $tour->total_reviews,
            'total_revenue' => $tour->bookings()->where('payment_status', 'paid')->sum('total_price')
        ];

        return response()->json($stats);
    }
}