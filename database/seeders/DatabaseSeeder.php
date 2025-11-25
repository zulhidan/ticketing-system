<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@itsm.test',
            'password' => Hash::make('password'), // Pastikan menggunakan Hash
            'email_verified_at' => now(),
        ]);

        // Create regular user
        User::create([
            'name' => 'Regular User',
            'email' => 'user@itsm.test', 
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        $this->call([
            CategorySeeder::class,
            // Tambahkan seeder lain jika ada
        ]);
    }
}