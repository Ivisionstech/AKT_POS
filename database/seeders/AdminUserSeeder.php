<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin11@example.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password123'),
                'role' => 'owner',
                'active' => 1,
                'must_change_password' => 0,
                'phone' => '0300-1234567',
                'job_title' => 'Administrator',
                'language' => 'en',
                'email_verified_at' => now(),
            ]
        );
    }
}