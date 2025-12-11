<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Seeder;

class AuditLogSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::take(5)->get();

        foreach ($users as $user) {
            AuditLog::create([
                'user_id' => $user->id,
                'action' => 'Logged in',
                'created_at' => now(),
            ]);
        }
    }
}
