<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::firstOrCreate(
            ['email' => 'admin@fatora.com'], // Check if this email exists
            [
                'username'          => 'admin',
                'password'          => Hash::make('123456'), // Change this!
                'plan'              => 'pro',
                'invoice_limit'     => 10000000, // High limit for admin
                'email_verified_at' => now(),
            ]
        );
    }
}
