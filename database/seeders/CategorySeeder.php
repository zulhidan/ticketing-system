<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Hardware',
                'color' => '#dc3545',
                'icon' => '💻',
                'description' => 'Computer hardware issues and repairs'
            ],
            [
                'name' => 'Software', 
                'color' => '#007bff',
                'icon' => '🖥️',
                'description' => 'Software installation and issues'
            ],
            [
                'name' => 'Network',
                'color' => '#28a745', 
                'icon' => '🌐',
                'description' => 'Network connectivity problems'
            ],
            [
                'name' => 'Email',
                'color' => '#ffc107',
                'icon' => '📧',
                'description' => 'Email configuration and issues'
            ],
            [
                'name' => 'Security',
                'color' => '#8b0000',
                'icon' => '🔒',
                'description' => 'Security related concerns'
            ],
            [
                'name' => 'Other',
                'color' => '#6c757d',
                'icon' => '📄',
                'description' => 'Other types of issues'
            ]
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        $this->command->info('Sample categories created successfully!');
    }
}