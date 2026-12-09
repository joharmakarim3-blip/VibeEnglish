<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@vibeenglish.test'],
            [
                'name' => 'Admin VibeEnglish',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'class_name' => 'Admin',
                'points' => 0,
                'status' => 'active',
            ]
        );
    }
}
