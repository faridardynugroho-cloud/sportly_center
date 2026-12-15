<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@sportlycenter.com'],
            [
                'name' => 'Admin Sportly',
                'password' => Hash::make('password123'), // ganti setelah testing
            ]
        );
    }
}