<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\TeamMember;
use App\Models\BlogPost;
use App\Models\User;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // Sample Projects
        Project::firstOrCreate(
            ['title' => 'Villa Oasis'],
            [
            'description' => 'A luxurious residential villa featuring modern architecture with sustainable design elements.',
            'short_description' => 'Modern luxury villa with sustainable design',
            'category' => 'Residential',
            'location' => 'Bali, Indonesia',
            'client' => 'Private Client',
            'year' => 2023,
            'area' => 450.00,
            'images' => [
                'resources/images/home/home-image-ppt-5.jpg',
                'resources/images/home/home-image-ppt-6.jpg',
                'resources/images/home/home-image-ppt-7.jpg',
                'resources/images/home/home-image-ppt-8.jpg'
            ],
            'featured_image' => 'resources/images/home/home-image-ppt-5.jpg',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 1
        ]);

        Project::firstOrCreate(
            ['title' => 'Urban Hub Jakarta'],
            [
            'description' => 'A mixed-use development combining commercial and residential spaces in the heart of Jakarta.',
            'short_description' => 'Mixed-use urban development',
            'category' => 'Commercial',
            'location' => 'Jakarta, Indonesia',
            'client' => 'Urban Development Corp',
            'year' => 2023,
            'area' => 2500.00,
            'images' => [
                'resources/images/home/home-image-8.jpg',
                'resources/images/home/home-image-9.jpg',
                'resources/images/home/home-image-7.jpg',
                'resources/images/home/home-image-6.jpg'
            ],
            'featured_image' => 'resources/images/home/home-image-8.jpg',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 2
        ]);

        Project::firstOrCreate(
            ['title' => 'EBONY GOLF - PIK'],
            [
            'description' => 'Modern house design with contemporary facade and luxurious interior spaces.',
            'short_description' => 'Contemporary modern house',
            'category' => 'Residential',
            'location' => 'PIK, Jakarta',
            'client' => 'Ebony Golf',
            'year' => 2024,
            'area' => 380.00,
            'images' => [
                'resources/images/home/facade-home-1.jpg',
                'resources/images/home/facade-home-2.jpg',
                'resources/images/home/facade-home-3.jpg',
                'resources/images/home/facade-home-4.jpg'
            ],
            'featured_image' => 'resources/images/home/facade-home-1.jpg',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 3
        ]);
        Project::firstOrCreate(
            ['title' => 'EBONY GOLF - PIK'],
            [
            'description' => 'Modern house design with contemporary facade and luxurious interior spaces.',
            'short_description' => 'Contemporary modern house',
            'category' => 'Residential',
            'location' => 'PIK, Jakarta',
            'client' => 'Ebony Golf',
            'year' => 2024,
            'area' => 380.00,
            'images' => [
                'resources/images/home/facade-home-1.jpg',
                'resources/images/home/facade-home-2.jpg',
                'resources/images/home/facade-home-3.jpg',
                'resources/images/home/facade-home-4.jpg'
            ],
            'featured_image' => 'resources/images/home/facade-home-1.jpg',
            'is_featured' => true,
            'is_active' => true,
            'sort_order' => 3
        ]);

        // Sample Services
        Service::firstOrCreate(
            ['title' => 'Architectural Design'],
            [
            'description' => 'Complete architectural design services from concept to construction documentation.',
            'short_description' => 'Full architectural design services',
            'icon' => 'fas fa-drafting-compass',
            'is_active' => true,
            'sort_order' => 1
        ]);

        Service::firstOrCreate(
            ['title' => 'Interior Design'],
            [
            'description' => 'Creating beautiful and functional interior spaces that reflect your lifestyle.',
            'short_description' => 'Custom interior design solutions',
            'icon' => 'fas fa-couch',
            'is_active' => true,
            'sort_order' => 2
        ]);

        Service::firstOrCreate(
            ['title' => 'Urban Planning'],
            [
            'description' => 'Sustainable urban development and master planning for communities.',
            'short_description' => 'Sustainable urban development',
            'icon' => 'fas fa-city',
            'is_active' => true,
            'sort_order' => 3
        ]);

        /*
        // Sample Team Members
        TeamMember::create([
            'name' => 'Ikhwan Fathur Razi Ramdani',
            'position' => 'Lead Architect & Founder',
            'bio' => 'With over 8 years of experience across Southeast Asia, I design spaces that balance innovation, sustainability, and cultural context.',
            'photo' => 'resources/images/home/home-banner-2.jpg',
            'email' => 'ikhwan@architecturestudio.com',
            'is_active' => true,
            'sort_order' => 1
        ]);

        TeamMember::create([
            'name' => 'Rina Wulandari',
            'position' => 'Senior Interior Designer',
            'bio' => 'Passionate about creating functional, beautiful interiors that enhance well-being. Specializes in hospitality and residential design.',
            'photo' => 'resources/images/home/home-banner-3.jpg',
            'email' => 'rina@architecturestudio.com',
            'is_active' => true,
            'sort_order' => 2
        ]);

        TeamMember::create([
            'name' => 'Dika Pratama',
            'position' => 'Urban Planner',
            'bio' => 'Focuses on sustainable city strategies and public space activation. Believes great cities are built from the ground up.',
            'photo' => 'resources/images/home/home-banner-4.jpg',
            'email' => 'dika@architecturestudio.com',
            'is_active' => true,
            'sort_order' => 3
        ]);

        // Sample Testimonials
        Testimonial::create([
            'client_name' => 'Sarah Johnson',
            'client_position' => 'CEO',
            'client_company' => 'Tech Innovations Inc.',
            'testimonial' => 'The team delivered an exceptional office design that perfectly captures our company culture. Professional, creative, and on-time delivery.',
            'rating' => 5,
            'is_active' => true,
            'sort_order' => 1
        ]);

        Testimonial::create([
            'client_name' => 'Michael Chen',
            'client_position' => 'Homeowner',
            'testimonial' => 'Our dream home became reality thanks to their incredible attention to detail and innovative design approach.',
            'rating' => 5,
            'is_active' => true,
            'sort_order' => 2
        ]);

        // Sample Blog Post
        $author = User::where('role', 'admin')->first();
        BlogPost::create([
            'title' => 'Sustainable Architecture: Building for the Future',
            'slug' => 'sustainable-architecture-building-for-the-future',
            'excerpt' => 'Exploring how sustainable design principles are shaping the future of architecture.',
            'content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.',
            'category' => 'Sustainability',
            'author_id' => $author->id,
            'is_published' => true,
            'published_at' => now(),
        ]);
        */
    }
}