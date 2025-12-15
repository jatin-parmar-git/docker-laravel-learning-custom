<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create an admin user
        User::firstOrCreate([
            'email' => 'admin@example.com'
        ], [
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'type' => 'admin',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // Create a regular customer user
        User::firstOrCreate([
            'email' => 'customer@example.com'
        ], [
            'name' => 'Customer User',
            'email' => 'customer@example.com',
            'type' => 'user',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $this->command->info('Admin and Customer users created successfully!');
        $this->command->info('Admin: admin@example.com / password');
        $this->command->info('Customer: customer@example.com / password');
    }
}
