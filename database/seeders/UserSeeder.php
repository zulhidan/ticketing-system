<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Clear existing users
        User::truncate();

        // Create admin user
        User::create([
            'name' => 'System Administrator',
            'email' => 'admin@itsm.test',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'role' => 'admin', // jika ada kolom role
        ]);

        // Create regular user
        User::create([
            'name' => 'John Doe',
            'email' => 'user@itsm.test',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'role' => 'user',
        ]);

        // Create additional test users
        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@itsm.test',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'role' => 'user',
        ]);
    }
}