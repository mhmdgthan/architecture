<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        Service::truncate();
        
        $services = [
            [
                'title' => 'Concept Design',
                'short_description' => 'Brainstorming and visualizing your ideas from sketches to 3D.',
                'description' => 'Brainstorming and visualizing your ideas from sketches to 3D.',
                'icon' => 'fas fa-lightbulb',
                'is_active' => true,
                'sort_order' => 1
            ],
            [
                'title' => 'Architecture',
                'short_description' => 'Transform your ideas into well-planned, functional, and visually appealing designs as the base of your vision.',
                'description' => 'Transform your ideas into well-planned, functional, and visually appealing designs as the base of your vision.',
                'icon' => 'fas fa-building',
                'is_active' => true,
                'sort_order' => 2
            ],
            [
                'title' => 'Interior',
                'short_description' => 'We craft harmonious and comfortable living spaces. From concept themes to constructing the furniture.',
                'description' => 'We craft harmonious and comfortable living spaces. From concept themes to constructing the furniture.',
                'icon' => 'fas fa-couch',
                'is_active' => true,
                'sort_order' => 3
            ],
            [
                'title' => 'Construction',
                'short_description' => 'Our construction team will bring your vision to life with precision and quality control.',
                'description' => 'Our construction team will bring your vision to life with precision and quality control.',
                'icon' => 'fas fa-hard-hat',
                'is_active' => true,
                'sort_order' => 4
            ],
            [
                'title' => 'After Sales',
                'short_description' => 'We provide reliable after-sales support, including maintenance checks, repairs, or replacements.',
                'description' => 'We provide reliable after-sales support, including maintenance checks, repairs, or replacements.',
                'icon' => 'fas fa-tools',
                'is_active' => true,
                'sort_order' => 5
            ]
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}