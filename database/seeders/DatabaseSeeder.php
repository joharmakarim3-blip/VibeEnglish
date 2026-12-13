<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@vibeenglish.test')->first();

        if (! $admin) {
            User::create([
                'name' => 'Admin VibeEnglish',
                'email' => 'admin@vibeenglish.test',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'class_name' => 'Admin',
                'points' => 0,
                'status' => 'active',
            ]);
        }
    }
}
