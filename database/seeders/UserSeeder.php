<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun Admin
        User::create([
            'name' => 'Admin SnackMart',
            'email' => 'admin@snackmart.com',
            'role' => 'admin',
            'password' => 'admin12345',
        ]);

        // Membuat akun User
        User::create([
            'name' => 'Pembeli SnackMart',
            'email' => 'user@snackmart.com',
            'role' => 'user',
            'password' => 'user12345',
        ]);
    }
}