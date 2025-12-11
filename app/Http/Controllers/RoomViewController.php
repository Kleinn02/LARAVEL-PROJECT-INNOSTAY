<?php

namespace App\Http\Controllers;

use App\Models\Room;
use Illuminate\Http\Request;

class RoomViewController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type');

        if ($type) {
            $rooms = Room::with('images') // eager load images
                ->where('type', $type)
                ->latest()
                ->get();
                //dd($rooms);
        } else {
            $rooms = Room::with('images') // eager load images
                ->latest()
                ->get();
                //dd($rooms);
        }

        return view('rooms.index', compact('rooms'));
    }

    public function book($id)
    {
        $room = Room::findOrFail($id);
        return view('rooms.book', compact('room'));
    }
    public function submitBooking(Request $request, $id)
    {
        // Validate and save booking data (you'd typically have a bookings table)
        // For now, just return a success message
        $request->validate([
            'check_in_date' => 'required|date|after_or_equal:now',
            'check_out_date' => 'required|date|after:check_in_date',
        ]);


        return back()->with('success', 'Booking confirmed!');
    }


}
