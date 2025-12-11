<?php

namespace Database\Seeders;

use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Single', 'description' => 'Single bed room'],
            ['name' => 'Family', 'description' => 'Family-sized room'],
            ['name' => 'VIP', 'description' => 'Luxury VIP room'],
        ];

        foreach ($types as $type) {
            RoomType::create($type);
        }
    }
}
