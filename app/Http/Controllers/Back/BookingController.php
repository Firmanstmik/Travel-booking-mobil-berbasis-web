<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

/**
 * Back Booking Controller
 * 
 * Handles booking management for the admin panel including
 * viewing, managing, and updating bookings.
 */
class BookingController extends Controller
{
    /**
     * Display a listing of bookings.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        if (Auth::user()->hasRole('user')) {
            $bookings = Booking::where('user_id', Auth::id())->get();
            return view('back.booking.index', compact('bookings'));
        } elseif (Auth::user()->hasRole('admin')) {
            $allbookings = Booking::all();
            return view('back.booking.index', compact('allbookings'));
        }
    }

    /**
     * Display the specified booking details.
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function detail($id)
    {
        $booking = Booking::with('payment')->findOrFail($id);
        return view('back.booking.detail', compact('booking'));
    }
}

