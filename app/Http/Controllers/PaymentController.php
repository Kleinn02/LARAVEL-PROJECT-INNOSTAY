<?php

namespace App\Http\Controllers;

use App\Models\Room;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function handle(Request $request)
{
    // 1. Validate input
    $request->validate([
        'payment_method'   => 'required|in:card,ewallet',
        'amount'           => 'required|numeric|min:0.01',
        'room_id'          => 'required|exists:rooms,id',
        'check_in_date'    => 'required|date|after_or_equal:today',
        'check_out_date'   => 'required|date|after:check_in_date',
    ]);

    // 2. Method-specific validation
    if ($request->payment_method === 'card') {
        $request->validate([
            'cvv' => 'required|digits_between:3,4',
        ]);
    } elseif ($request->payment_method === 'ewallet') {
        $request->validate([
            'ewallet_id' => 'required|string|max:50',
        ]);
    }

    // 3. Call CreateBookingOnly stored procedure
    try {
        $bookingResult = \DB::select('CALL CreateBookingOnly(?, ?, ?, ?, ?, ?)', [
            Auth::id(),
            Auth::user()->name,
            $request->room_id,
            $request->amount,
            $request->check_in_date,
            $request->check_out_date,
        ]);

        $bookingId = $bookingResult[0]->booking_id;

        // 4. Call CreatePaymentOnly stored procedure
        \DB::statement('CALL CreatePaymentOnly(?, ?, ?, ?, ?, ?, ?)', [
            $bookingId,
            Auth::id(),
            $request->amount,
            $request->payment_method,
            $request->cvv ?? null,
            $request->ewallet_id ?? null,
            $request->account_number ?? null,
        ]);
    } catch (\Exception $e) {
        return back()->withErrors(['error' => 'Booking/payment failed: ' . $e->getMessage()]);
    }

    return redirect()->route('user.bookings')
        ->with('success', 'Paid ₱' . number_format($request->amount, 2) . ' via ' . ucfirst($request->payment_method) . '. Booking confirmed!');
}

}
