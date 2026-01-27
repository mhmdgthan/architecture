<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class PapanProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::create([
            'title' => 'PAPAN',
            'category' => 'Modern Office',
            'description' => 'Modern office design with contemporary architecture and innovative workspace solutions.',
            'images' => json_encode([
                'resources/images/home/papan-1.jpg',
                'resources/images/home/papan-2.jpg', 
                'resources/images/home/papan-3.jpg',
                'resources/images/home/papan-4.jpg',
            ]),
            'is_featured' => true,
            'is_active' => true
        ]);
    }
}