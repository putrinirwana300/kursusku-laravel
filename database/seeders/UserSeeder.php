<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::create([
            'name' => 'Admin Kursus',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Akun Operator
        User::create([
            'name' => 'Operator Kursus',
            'email' => 'operator@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'operator',
        ]);
    }
}