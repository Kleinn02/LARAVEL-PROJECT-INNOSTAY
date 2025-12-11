<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Booking;

class UserBookingController extends Controller
{
    /**
     * Display a list of bookings for the authenticated user.
     */
    public function index()
    {
        // Eager load 'room' and 'payment' relationships to avoid null access in views
        $bookings = Booking::with(['room', 'payment'])
                    ->where('user_id', Auth::id())
                    ->orderBy('created_at', 'desc')
                    ->get();
                    //dd($images);

        return view('bookings.history', compact('bookings'));
    }
}
