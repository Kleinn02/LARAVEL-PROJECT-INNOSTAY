<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Booking;
use App\Models\Room;

class FixBookingRoomIds extends Command
{
    protected $signature = 'fix:booking-room-ids';
    protected $description = 'Assign correct room_id in bookings using room_number';

    public function handle()
    {
        $updated = 0;
        $missing = 0;

        $bookings = Booking::whereNull('room_id')->get();

        foreach ($bookings as $booking) {
            if ($booking->room_number) {
                $room = Room::where('room_number', $booking->room_number)->first();

                if ($room) {
                    $booking->room_id = $room->id;
                    $booking->save();
                    $this->info("✅ Updated Booking ID {$booking->id} with Room ID {$room->id}");
                    $updated++;
                } else {
                    $this->warn("❌ No room found for booking ID {$booking->id} (room_number = {$booking->room_number})");
                    $missing++;
                }
            } else {
                $this->warn("❌ Booking ID {$booking->id} has no room_number.");
                $missing++;
            }
        }

        $this->info("\n🎉 Finished! Updated: $updated | Missing: $missing");
    }
}
