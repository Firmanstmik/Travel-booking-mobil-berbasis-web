<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Driver;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DriverController extends Controller
{
    /**
     * Display a listing of drivers.
     */
    public function index(Request $request)
    {
        $query = Driver::with(['bookings' => function($query) {
            $query->whereIn('status', ['pending', 'confirmed', 'in_progress']);
        }]);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'available') {
                $query->where('status', 'available');
            } elseif ($request->status === 'busy') {
                $query->where('status', 'busy');
            }
        }

        // Filter by active status
        if ($request->filled('active')) {
            if ($request->active === 'active') {
                $query->where('is_active', true);
            } elseif ($request->active === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Sort functionality
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        $allowedSortFields = ['name', 'email', 'phone', 'status', 'rating', 'created_at'];
        if (in_array($sortBy, $allowedSortFields)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $drivers = $query->paginate(6)->withQueryString();
        
        // Calculate stats
        $stats = [
            'total' => Driver::count(),
            'available' => Driver::where('status', 'available')->where('is_active', true)->count(),
            'busy' => Driver::where('status', 'busy')->where('is_active', true)->count(),
        ];
        
        return view('admin.drivers.index', compact('drivers', 'stats'));
    }

    /**
     * Show the form for creating a new driver.
     */
    public function create()
    {
        return view('admin.drivers.create');
    }

    /**
     * Store a newly created driver.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:drivers,email|unique:users,email',
            'phone' => 'required|string|max:20',
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:10240', // 10MB
            'status' => 'required|in:available,busy',
            'is_active' => 'required|in:0,1',
        ]);

        // Create user account
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('driver123'), // Default password
            'role' => 'driver',
            'email_verified_at' => now(),
        ]);

        // Prepare data for driver creation
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'user_id' => $user->id,
            'status' => $request->status,
            'is_active' => $request->is_active,
            'rating' => 0,
            'address' => 'Alamat belum diisi', // Set default address instead of null
            'license_number' => 'DEFAULT' . time(), // Generate default license number
            'license_expiry' => now()->addYears(5), // Set default expiry date
        ];

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('drivers', 'public');
            $data['photo'] = $photoPath;
        }

        Driver::create($data);

        return redirect()->route('admin.drivers.index')
            ->with('success', 'Driver berhasil ditambahkan!');
    }

    /**
     * Display the specified driver.
     */
    public function show(Driver $driver)
    {
        $driver->load('assignedCars', 'bookings.user', 'ratings');
        return view('admin.drivers.show', compact('driver'));
    }

    /**
     * Show the form for editing the specified driver.
     */
    public function edit(Driver $driver)
    {
        return view('admin.drivers.edit', compact('driver'));
    }

    /**
     * Update the specified driver.
     */
    public function update(Request $request, Driver $driver)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:drivers,email,' . $driver->id,
            'phone' => 'required|string|max:20',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240', // 10MB
            'status' => 'required|in:available,busy',
            'is_active' => 'required|in:0,1',
        ]);

        // Prepare data for update
        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'status' => $request->status,
            'is_active' => $request->is_active,
        ];

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($driver->photo && Storage::disk('public')->exists($driver->photo)) {
                Storage::disk('public')->delete($driver->photo);
            }
            
            $photoPath = $request->file('photo')->store('drivers', 'public');
            $data['photo'] = $photoPath;
        }

        // Update user account
        if ($driver->user) {
            $driver->user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);
        }

        $driver->update($data);

        return redirect()->route('admin.drivers.index')
            ->with('success', 'Driver berhasil diperbarui!');
    }

    /**
     * Remove the specified driver.
     */
    public function destroy(Driver $driver)
    {
        try {
            // Check if driver has active bookings
            $activeBookings = $driver->bookings()->whereIn('status', ['pending', 'confirmed', 'in_progress'])->count();
            
            if ($activeBookings > 0) {
                return redirect()->route('admin.drivers.index')
                    ->with('error', "Tidak dapat menghapus driver yang memiliki {$activeBookings} booking aktif!");
            }

            // Delete photo
            if ($driver->photo && Storage::disk('public')->exists($driver->photo)) {
                Storage::disk('public')->delete($driver->photo);
            }
            
            // Delete user account
            if ($driver->user) {
                $driver->user->delete();
            }
            
            // Delete driver
            $driverName = $driver->name;
            $driver->delete();
            
            return redirect()->route('admin.drivers.index')
                ->with('success', "Driver {$driverName} berhasil dihapus!");
                
        } catch (\Exception $e) {
            \Log::error('Error deleting driver: ' . $e->getMessage());
            return redirect()->route('admin.drivers.index')
                ->with('error', 'Terjadi kesalahan saat menghapus driver: ' . $e->getMessage());
        }
    }

    /**
     * Toggle driver active status.
     */
    public function toggleStatus(Driver $driver)
    {
        $driver->update(['is_active' => !$driver->is_active]);
        
        $status = $driver->is_active ? 'diaktifkan' : 'dinonaktifkan';
        
        return response()->json([
            'success' => true,
            'message' => "Driver berhasil {$status}!",
            'is_active' => $driver->is_active
        ]);
    }

    /**
     * Assign vehicle to driver.
     */
    public function assignVehicle(Request $request, Driver $driver)
    {
        $request->validate([
            'car_id' => 'required|exists:cars,id'
        ]);

        $car = \App\Models\Car::find($request->car_id);
        $car->update(['driver_id' => $driver->id]);

        return response()->json([
            'success' => true,
            'message' => 'Kendaraan berhasil ditugaskan ke driver!'
        ]);
    }

    /**
     * Remove vehicle assignment from driver.
     */
    public function unassignVehicle(Request $request, Driver $driver)
    {
        $request->validate([
            'car_id' => 'required|exists:cars,id'
        ]);

        $car = \App\Models\Car::find($request->car_id);
        $car->update(['driver_id' => null]);

        return response()->json([
            'success' => true,
            'message' => 'Penugasan kendaraan berhasil dihapus!'
        ]);
    }

    /**
     * Update driver password.
     */
    public function updatePassword(Request $request, Driver $driver)
    {
        $request->validate([
            'new_password' => 'required|string|min:6|confirmed',
            'new_password_confirmation' => 'required|string|min:6',
        ]);

        try {
            // Update user password
            $user = $driver->user;
            if ($user) {
                $user->update([
                    'password' => Hash::make($request->new_password)
                ]);
            }

            return redirect()->route('admin.drivers.edit', $driver)
                ->with('success', 'Password driver berhasil diubah!');
                
        } catch (\Exception $e) {
            \Log::error('Error updating driver password: ' . $e->getMessage());
            return redirect()->route('admin.drivers.edit', $driver)
                ->with('error', 'Terjadi kesalahan saat mengubah password: ' . $e->getMessage());
        }
    }

    /**
     * Get available drivers.
     */
    public function available()
    {
        $drivers = Driver::where('status', 'available')
            ->whereNull('assigned_car_id')
            ->select('id', 'name', 'phone', 'email')
            ->get();
            
        return response()->json([
            'success' => true,
            'drivers' => $drivers
        ]);
    }
}
