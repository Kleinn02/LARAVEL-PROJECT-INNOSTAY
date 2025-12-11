<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\RoomImage;
use Illuminate\Database\Seeder;

class RoomImageSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = Room::all();

        foreach ($rooms as $room) {
            RoomImage::create([
                'room_id' => $room->id,
                'image' => 'room' . $room->id . '.jpg', // Matches Filament setup
            ]);
        }
    }
}
