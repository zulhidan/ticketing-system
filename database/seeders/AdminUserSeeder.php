<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::firstOrCreate(
            ['email' => 'admin@itsm.test'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password123')
            ]
        );
        
        $this->command->info('Admin user created: admin@itsm.test /     ');
    }
}