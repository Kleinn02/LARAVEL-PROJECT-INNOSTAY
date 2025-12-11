<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create the test user only if not exists
        if (!User::where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }

        // Call your custom seeders here
        $this->call([
            GuestSeeder::class,
            AuditLogSeeder::class,
            RoomTypeSeeder::class,
            RoomImageSeeder::class,
            TransactionSeeder::class,
        ]);
    }
}
