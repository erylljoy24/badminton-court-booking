<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        // Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@badminton.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Sample Customer
        User::create([
            'name' => 'Test Customer',
            'email' => 'customer@badminton.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);
    }
}
