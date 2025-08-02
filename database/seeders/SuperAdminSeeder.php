<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Super Admin',
            'email' => 'rafligobel@p3ikm.com',
            'password' => Hash::make('password'), // Ganti dengan password yang aman
            'role' => 'superadmin',
            'email_verified_at' => now(),
        ]);
    }
}
