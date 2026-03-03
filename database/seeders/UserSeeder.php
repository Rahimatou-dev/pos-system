<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@pos.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Create Cashiers
        User::create([
            'name' => 'John Cashier',
            'email' => 'john@pos.com',
            'password' => Hash::make('password123'),
            'role' => 'cashier',
        ]);

        User::create([
            'name' => 'Mary Cashier',
            'email' => 'mary@pos.com',
            'password' => Hash::make('password123'),
            'role' => 'cashier',
        ]);

        User::create([
            'name' => 'Peter Cashier',
            'email' => 'peter@pos.com',
            'password' => Hash::make('password123'),
            'role' => 'cashier',
        ]);
    }
}