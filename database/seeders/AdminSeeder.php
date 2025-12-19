<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@courier.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '03001234567',
            'address' => 'Main Branch, Karachi',
            'city' => 'Karachi',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Test User',
            'email' => 'user@courier.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
            'phone' => '03001234568',
            'address' => 'Test Address',
            'city' => 'Lahore',
            'email_verified_at' => now(),
        ]);
    }
}