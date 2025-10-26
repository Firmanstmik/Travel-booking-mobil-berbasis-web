<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Car;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VehicleController extends Controller
{
    /**
     * Display a listing of vehicles.
     */
    public function index(Request $request)
    {
        $query = Car::with(['bookings' => function($query) {
            $query->whereIn('status', ['pending', 'confirmed', 'in_progress']);
        }]);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('brand', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%")
                  ->orWhere('type', 'like', "%{$search}%");
            });
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by availability
        if ($request->filled('availability')) {
            if ($request->availability === 'available') {
                $query->where('is_available', true);
            } elseif ($request->availability === 'unavailable') {
                $query->where('is_available', false);
            }
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'with_bookings') {
                $query->whereHas('bookings', function($q) {
                    $q->whereIn('status', ['pending', 'confirmed', 'in_progress']);
                });
            } elseif ($request->status === 'no_bookings') {
                $query->whereDoesntHave('bookings', function($q) {
                    $q->whereIn('status', ['pending', 'confirmed', 'in_progress']);
                });
            }
        }

        // Sort functionality
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        $allowedSortFields = ['brand', 'model', 'type', 'seats', 'total_units', 'created_at'];
        if (in_array($sortBy, $allowedSortFields)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $vehicles = $query->paginate(6)->withQueryString();
            
        // Calculate stats
        $stats = [
            'total' => Car::count(),
            'available' => Car::where('is_available', true)->count(),
            'in_use' => Car::whereHas('bookings', function($query) {
                $query->whereIn('status', ['pending', 'confirmed', 'in_progress']);
            })->count(),
        ];

        // Get filter options
        $carTypes = ['sedan', 'suv', 'mpv', 'hatchback', 'pickup', 'bus'];
            
        return view('admin.vehicles.index', compact('vehicles', 'stats', 'carTypes'));
    }

    /**
     * Show the form for creating a new vehicle.
     */
    public function create()
    {
        return view('admin.vehicles.create');
    }

    /**
     * Store a newly created vehicle.
     */
    public function store(Request $request)
    {
        $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'type' => 'required|string',
            'seats' => 'required|integer|min:1',
            'price_per_hour' => 'required|numeric|min:0',
            'price_per_day' => 'required|numeric|min:0',
            'price_per_week' => 'required|numeric|min:0',
            'price_per_month' => 'required|numeric|min:0',
            'total_units' => 'required|integer|min:1',
            'inactive_units' => 'nullable|integer|min:0',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:10240', // 10MB
        ]);

        // Prepare data for creation
        $data = [
            'brand' => $request->brand,
            'model' => $request->model,
            'type' => $request->type,
            'seats' => $request->seats,
            'price_per_hour' => $request->price_per_hour,
            'price_per_day' => $request->price_per_day,
            'price_per_week' => $request->price_per_week,
            'price_per_month' => $request->price_per_month,
            'total_units' => $request->total_units,
            'inactive_units' => $request->inactive_units ?? 0,
            'available_units' => $request->total_units - ($request->inactive_units ?? 0),
            'used_units' => 0,
            'is_available' => true,
            'status' => 'Tersedia', // Default status from migration
            'rating' => 5.0, // Default rating from migration
            'fuel_type' => 'petrol', // Default fuel type from migration
            'transmission' => 'automatic', // Default transmission from migration
        ];
        
        // Generate slug
        $data['slug'] = Str::slug($request->brand . ' ' . $request->model);
        
        // Ensure slug is unique
        $originalSlug = $data['slug'];
        $count = 1;
        while (Car::where('slug', $data['slug'])->exists()) {
            $data['slug'] = $originalSlug . '-' . $count;
            $count++;
        }
        
        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('vehicles', 'public');
            $data['image'] = $imagePath;
        }
        
        Car::create($data);
        
        return redirect()->route('admin.vehicles.index')
            ->with('success', 'Kendaraan berhasil ditambahkan!');
    }

    /**
     * Display the specified vehicle.
     */
    public function show(Car $vehicle)
    {
        $vehicle->load('bookings');
        
        return view('admin.vehicles.show', compact('vehicle'));
    }

    /**
     * Show the form for editing the specified vehicle.
     */
    public function edit(Car $vehicle)
    {
        return view('admin.vehicles.edit', compact('vehicle'));
    }

    /**
     * Update the specified vehicle.
     */
    public function update(Request $request, Car $vehicle)
    {
        $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'type' => 'required|string',
            'seats' => 'required|integer|min:1',
            'price_per_hour' => 'required|numeric|min:0',
            'price_per_day' => 'required|numeric|min:0',
            'price_per_week' => 'required|numeric|min:0',
            'price_per_month' => 'required|numeric|min:0',
            'total_units' => 'required|integer|min:1',
            'inactive_units' => 'nullable|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240', // 10MB
        ]);

        // Prepare data for update
        $data = [
            'brand' => $request->brand,
            'model' => $request->model,
            'type' => $request->type,
            'seats' => $request->seats,
            'price_per_hour' => $request->price_per_hour,
            'price_per_day' => $request->price_per_day,
            'price_per_week' => $request->price_per_week,
            'price_per_month' => $request->price_per_month,
            'total_units' => $request->total_units,
            'inactive_units' => $request->inactive_units ?? 0,
        ];
        
        // Update slug if brand or model changed
        if ($request->brand !== $vehicle->brand || $request->model !== $vehicle->model) {
            $data['slug'] = Str::slug($request->brand . ' ' . $request->model);
            
            // Ensure slug is unique
            $originalSlug = $data['slug'];
            $count = 1;
            while (Car::where('slug', $data['slug'])->where('id', '!=', $vehicle->id)->exists()) {
                $data['slug'] = $originalSlug . '-' . $count;
                $count++;
            }
        }
        
        // Update available units if total units or inactive units changed
        if ($request->total_units != $vehicle->total_units || ($request->inactive_units ?? 0) != ($vehicle->inactive_units ?? 0)) {
            $usedUnits = $vehicle->used_units ?? 0;
            $activeUnits = $request->total_units - ($request->inactive_units ?? 0);
            $data['available_units'] = max(0, $activeUnits - $usedUnits);
        }
        
        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($vehicle->image && Storage::disk('public')->exists($vehicle->image)) {
                Storage::disk('public')->delete($vehicle->image);
            }
            
            $imagePath = $request->file('image')->store('vehicles', 'public');
            $data['image'] = $imagePath;
        }
        
        $vehicle->update($data);
        
        return redirect()->route('admin.vehicles.index')
            ->with('success', 'Kendaraan berhasil diperbarui!');
    }

    /**
     * Remove the specified vehicle.
     */
    public function destroy(Car $vehicle)
    {
        try {
            // Check if vehicle has active bookings
            $activeBookings = $vehicle->bookings()->whereIn('status', ['pending', 'confirmed', 'in_progress'])->count();
            
            if ($activeBookings > 0) {
                return redirect()->route('admin.vehicles.index')
                    ->with('error', "Tidak dapat menghapus kendaraan yang memiliki {$activeBookings} booking aktif!");
            }
            
            // Delete image
            if ($vehicle->image && Storage::disk('public')->exists($vehicle->image)) {
                Storage::disk('public')->delete($vehicle->image);
            }
            
            // Delete vehicle
            $vehicleName = $vehicle->brand . ' ' . $vehicle->model;
            $vehicle->delete();
            
            return redirect()->route('admin.vehicles.index')
                ->with('success', "Kendaraan {$vehicleName} berhasil dihapus!");
                
        } catch (\Exception $e) {
            \Log::error('Error deleting vehicle: ' . $e->getMessage());
            return redirect()->route('admin.vehicles.index')
                ->with('error', 'Terjadi kesalahan saat menghapus kendaraan: ' . $e->getMessage());
        }
    }

    /**
     * Update vehicle units status.
     */
    public function updateUnits(Request $request, Car $vehicle)
    {
        $request->validate([
            'used_units' => 'required|integer|min:0|max:' . ($vehicle->total_units ?? 1)
        ]);

        $usedUnits = $request->used_units;
        $totalUnits = $vehicle->total_units ?? 1;
        $availableUnits = $totalUnits - $usedUnits;

        $vehicle->update([
            'used_units' => $usedUnits,
            'available_units' => $availableUnits
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status unit berhasil diperbarui!',
            'available_units' => $availableUnits,
            'used_units' => $usedUnits
        ]);
    }

    /**
     * Toggle vehicle availability.
     */
    public function toggleAvailability(Request $request, Car $vehicle)
    {
        $request->validate([
            'is_available' => 'required|boolean'
        ]);
        
        $vehicle->update(['is_available' => $request->is_available]);
        
        $status = $request->is_available ? 'tersedia' : 'tidak tersedia';
        
        return response()->json([
            'success' => true,
            'message' => "Kendaraan berhasil diubah menjadi {$status}!",
            'is_available' => $vehicle->is_available
        ]);
    }

    /**
     * Assign driver to vehicle.
     */
    public function assignDriver(Request $request, Car $vehicle)
    {
        $request->validate([
            'driver_id' => 'required|exists:drivers,id'
        ]);
        
        $driver = Driver::findOrFail($request->driver_id);
        
        // Check if driver is available
        if ($driver->status !== 'available') {
            return response()->json([
                'success' => false,
                'message' => 'Driver tidak tersedia'
            ], 400);
        }
        
        $vehicle->update(['driver_id' => $driver->id]);
        
        return response()->json([
            'success' => true,
            'message' => 'Driver berhasil ditugaskan'
        ]);
    }
    
    /**
     * Unassign driver from vehicle.
     */
    public function unassignDriver(Car $vehicle)
    {
        $vehicle->update(['driver_id' => null]);
        
        return response()->json([
            'success' => true,
            'message' => 'Penugasan driver berhasil dihapus'
        ]);
    }
}
