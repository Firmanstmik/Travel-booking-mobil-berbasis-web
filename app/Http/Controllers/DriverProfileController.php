<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DriverProfileController extends Controller
{
    /**
     * Show driver profile edit page
     */
    public function edit()
    {
        try {
            $user = Auth::user();
            $driver = Driver::where('user_id', $user->id)->first();
            
            if (!$driver) {
                return redirect()->route('driver.login')->with('error', 'Driver profile not found.');
            }
            
            // Get driver stats
            $stats = [
                'assigned_vehicles' => \App\Models\Car::where('driver_id', $driver->id)->count(),
                'completed_trips' => \App\Models\Booking::where('driver_id', $driver->id)->where('status', 'completed')->count(),
                'rating' => $driver->rating ?? 0,
                'total_earnings' => \App\Models\Booking::where('driver_id', $driver->id)->where('status', 'completed')->sum('total_price') ?? 0,
            ];
            
            return view('driver.profile', compact('driver', 'stats'));
        } catch (\Exception $e) {
            \Log::error('DriverProfileController edit error: ' . $e->getMessage());
            return redirect()->route('driver.dashboard')->with('error', 'Unable to load profile.');
        }
    }

    /**
     * Update driver profile (tanpa foto - foto dikelola admin)
     */
    public function update(Request $request)
    {
        try {
            $user = Auth::user();
            $driver = Driver::where('user_id', $user->id)->first();
            
            if (!$driver) {
                return redirect()->route('driver.login')->with('error', 'Driver profile not found.');
            }

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'required|string|max:20',
                'email' => 'required|email|max:255|unique:drivers,email,' . $driver->id,
                'address' => 'required|string|max:500',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
            ]);

            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($driver->image) {
                    Storage::disk('public')->delete($driver->image);
                }
                
                // Store new image in drivers folder
                $imagePath = $request->file('image')->store('drivers', 'public');
                $validated['image'] = $imagePath;
            }

            // Update driver profile
            $driver->update($validated);

            // Also update user email and name
            $user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);

            return redirect()->route('driver.profile')->with('success', 'Profil berhasil diperbarui!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            \Log::error('DriverProfileController update error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memperbarui profil. Silakan coba lagi.');
        }
    }
    
    /**
     * Update driver password
     */
    public function updatePassword(Request $request)
    {
        try {
            $user = Auth::user();
            $driver = Driver::where('user_id', $user->id)->first();
            
            if (!$driver) {
                return redirect()->route('driver.login')->with('error', 'Driver profile not found.');
            }

            $validated = $request->validate([
                'current_password' => 'required|string',
                'password' => 'required|string|min:8|confirmed',
            ]);

            // Check current password
            if (!Hash::check($request->current_password, $user->password)) {
                return redirect()->back()->with('error', 'Password saat ini tidak sesuai!');
            }

            // Update password
            $hashedPassword = Hash::make($request->password);
            
            $user->update(['password' => $hashedPassword]);
            // Don't update driver table password as it's managed via user

            return redirect()->route('driver.profile')->with('success', 'Password berhasil diubah!');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            \Log::error('DriverProfileController updatePassword error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mengubah password. Silakan coba lagi.');
        }
    }
}

