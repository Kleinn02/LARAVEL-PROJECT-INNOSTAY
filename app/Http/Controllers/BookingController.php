<?php
namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    // Show booking form
    public function showForm($roomId)
    {
        $room = Room::findOrFail($roomId);
        return view('bookings.form', compact('room'));
    }

    // Handle booking form submission (creates a pending booking and redirects to payment)
    public function submit(Request $request, $roomId)
    {
        $room = Room::findOrFail($roomId);

        // Validate booking input first
        $request->validate([
            'name' => 'required|string|max:255',
            'check_in_date' => 'required|date|after_or_equal:today',
            'check_out_date' => 'required|date|after:check_in_date',
        ]);

        // Check for overlapping booked rooms
        $overlappingBooking = Booking::where('room_id', $room->id)
            ->where('status', 'booked')
            ->where(function ($query) use ($request) {
                $query->whereBetween('check_in_date', [$request->check_in_date, $request->check_out_date])
                    ->orWhereBetween('check_out_date', [$request->check_in_date, $request->check_out_date])
                    ->orWhere(function ($q) use ($request) {
                        $q->where('check_in_date', '<=', $request->check_in_date)
                            ->where('check_out_date', '>=', $request->check_out_date);
                    });
            })
            ->exists();

        if ($overlappingBooking) {
            return back()->withErrors(['Room already booked for the selected dates.']);
        }

        // Create a pending booking (not confirmed until payment)
        $booking = Booking::create([
            'user_id' => Auth::id(),
            'guest_name' => $request->name,
            'room_id' => $room->id,
            'check_in_date' => $request->check_in_date,
            'check_out_date' => $request->check_out_date,
            'status' => 'pending', 
            'payment_status' => 'pending',
            'amount' => $room->price,
            'total_price' => $room->price, 
        ]);

        // Redirect to the payment page with the booking ID
        return redirect()->route('payment.handle', ['booking_id' => $booking->id]);
    }
}
