<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class CreateAdminUser extends Command
{
    protected $signature = 'user:create-admin';
    protected $description = 'Create an admin user for the application';

    public function handle()
    {
        $user = User::firstOrCreate(
            ['email' => 'admin@itsm.test'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password123')
            ]
        );

        $this->info('Admin user created successfully!');
        $this->info('Email: admin@itsm.test');
        $this->info('Password: password123');
        
        return Command::SUCCESS;
    }
}