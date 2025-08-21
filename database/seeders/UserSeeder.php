<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Buat admin
        User::create([
            'name' => 'Admin Aset',
            'email' => 'admin@aset.com',
            'password' => Hash::make('password123'), // ganti kalau mau lebih aman
            'role' => 'admin',
        ]);

        // Buat user biasa
        User::create([
            'name' => 'User Biasa',
            'email' => 'user@aset.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);
    }
}
