<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\AboutHero;
use App\Models\Message;
use App\Models\Service;
use App\Models\Contact;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index(){
        try {
            // Get data from CMS with minimal queries
            $projects = Project::select('id', 'title', 'category', 'images', 'featured_image', 'is_featured', 'is_active')
                ->where('is_active', true)
                ->where('is_featured', true)
                ->orderBy('sort_order', 'asc')
                ->orderBy('id', 'asc')
                ->limit(6)
                ->get();
            
            // Debug: Log the projects found
            \Log::info('Projects found for homepage: ' . $projects->count());
            foreach($projects as $project) {
                \Log::info('Project: ' . $project->title . ' - Images: ' . json_encode($project->images));
            }
            
            // Get settings with cache
            $heroTitle = AboutHero::get('hero_title', 'Designing Your Dream Space');
            $heroSubtitle = AboutHero::get('hero_subtitle', 'Professional architecture and interior design services');
            
            // Get hero images from database (NEW)
            $heroImages = [];
            for ($i = 1; $i <= 3; $i++) {
                $image = AboutHero::get("hero_image_$i");
                if ($image) {
                    $heroImages[] = $image;
                }
            }
            
            // Fallback jika tidak ada gambar di database
            if (empty($heroImages)) {
                $heroImages = [
                    'resources/images/home/home-image-2.jpg',
                    'resources/images/home/home-image-3.jpg',
                    'resources/images/home/home-image-4.jpg'
                ];
            }
            
            // Use first hero image as main hero
            $heroImage = $heroImages[0] ?? 'resources/images/home/home-image-2.jpg';
            
            $aboutTitle = AboutHero::get('about_title', 'WHO WE ARE');
            $aboutDescription = AboutHero::get('about_description', 'A full end-to-end construction company dedicated to bringing your vision to life from the ground up.');
            
            // Get services from database
            $services = Service::where('is_active', true)
                ->orderBy('sort_order', 'asc')
                ->get();
            
            // Get service settings from first service record
            $firstService = Service::first();
            $servicesTitle = $firstService->section_title ?? 'What We Do';
            $servicesSubtitle = $firstService->section_subtitle ?? 'Our Full-Service Approach';
            $servicesButtonText = $firstService->button_text ?? 'VIEW FULL SERVICE LIST';
            
            // Get contact info settings
            $contactInfo = Contact::getSettings();
            $contactInfo->section_title = $contactInfo->section_title ?: 'Let\'s Build Something Remarkable';
            $contactInfo->section_description = $contactInfo->section_description ?: 'Have a project in mind? We\'d love to hear about it. Reach out for collaborations, inquiries, or just to say hello.';
            $contactInfo->contact_title = $contactInfo->contact_title ?: 'Get in Touch';
            $contactInfo->email = $contactInfo->email ?: 'hello@yourstudio.com';
            $contactInfo->phone = $contactInfo->phone ?: '+62 838-9630-0585';
            $contactInfo->address = $contactInfo->address ?: 'Jln. Raya Pagerageung, Tasikmalaya, ST 12345';
            $contactInfo->response_time = $contactInfo->response_time ?: 'We aim to reply within 24 business hours.';
            
            // Transform projects
            $portfolioItems = $projects->map(function($project) {
                return [
                    'images' => !empty($project->images) ? $project->images : ['resources/images/home/home-image-8.jpg'],
                    'title' => $project->title,
                    'category' => $project->category,
                    'pdf' => $project->featured_image ?? '',
                ];
            })->toArray();
            
        } catch (\Exception $e) {
            // Fallback data if database fails
            $portfolioItems = [
                [
                    'images' => ['resources/images/home/home-image-ppt-5.jpg'],
                    'title' => 'Villa Oasis',
                    'category' => 'Residential',
                    'pdf' => '',
                ]
            ];
            $heroTitle = 'Designing Your Dream Space';
            $heroSubtitle = 'Professional architecture and interior design services';
            $heroImage = 'resources/images/home/home-image-2.jpg';
            $heroImages = [$heroImage];
            $aboutTitle = 'WHO WE ARE';
            $aboutDescription = 'A full end-to-end construction company dedicated to bringing your vision to life from the ground up.';
            $services = collect(); // Empty collection for fallback
            $servicesTitle = 'What We Do';
            $servicesSubtitle = 'Our Full-Service Approach';
            $servicesButtonText = 'VIEW FULL SERVICE LIST';
            $contactInfo = (object) [
                'section_title' => 'Let\'s Build Something Remarkable',
                'section_description' => 'Have a project in mind? We\'d love to hear about it. Reach out for collaborations, inquiries, or just to say hello.',
                'contact_title' => 'Get in Touch',
                'email' => 'hello@yourstudio.com',
                'phone' => '+62 838-9630-0585',
                'address' => 'Jln. Raya Pagerageung, Tasikmalaya, ST 12345',
                'response_time' => 'We aim to reply within 24 business hours.'
            ];
        }
        
        // Swiper content - now uses database images (dynamic slides)
        $swiperContent = [];
        $i = 1;
        
        // Get all slides from database - cek sampai 20 slide
        while ($i <= 20) {
            $heroImage = AboutHero::get("hero_image_$i");
            $title = AboutHero::get("slide_title_$i");
            $description = AboutHero::get("slide_description_$i");
            
            // Hanya tambahkan slide jika ada gambar (slide aktif)
            if ($heroImage) {
                $swiperContent[] = [
                    'image' => $heroImage,
                    'headline' => $title ?: "Slide $i Title",
                    'description' => $description ?: "Description for slide $i",
                ];
            }
            
            $i++;
        }
        
        // Fallback jika tidak ada gambar di database
        if (empty($swiperContent)) {
            $swiperContent = [
                [
                    'image' => 'resources/images/home/home-banner-9.jpg',
                    'headline' => 'Based in Jakarta, Shaping Southeast Asia',
                    'description' => 'A collective of architects, designers, and urban thinkers based in Jakarta, working across Indonesia and Southeast Asia.',
                ]
            ];
        }
        
        $imgPapan = [
            'resources/images/home/papan-image-1.jpg',
            'resources/images/home/papan-image-2.jpg',
            'resources/images/home/papan-image-3.jpg',
            'resources/images/home/papan-image-4.jpg',
        ];
        
        $imagesAbout = [
            'home-image-9.jpg',
            'home-banner-9.jpg',
            'home-banner-10.jpg',
            'home-image-ppt-3.jpg',
        ];
        
        $labels = ['Concept Design', 'Architecture', 'Construction', 'Interior'];
        
        return view('home.index', compact(
            'portfolioItems', 'swiperContent', 'labels', 'imagesAbout', 'imgPapan',
            'heroTitle', 'heroSubtitle', 'heroImage', 'heroImages', 'aboutTitle', 'aboutDescription',
            'services', 'servicesTitle', 'servicesSubtitle', 'servicesButtonText', 'contactInfo'
        ));
    }
    
    public function dashboard()
    {
        // Statistics
        $stats = [
            'projects' => Project::count(),
            'services' => Service::count(),
            'messages' => Message::count(),
            'unread_messages' => Message::where('is_read', false)->count(),
        ];
        
        // Recent data
        $recent_projects = Project::latest()->take(5)->get();
        $recent_messages = Message::latest()->take(5)->get();
        
        // Monthly data for current month
        $monthly_projects = Project::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
        $monthly_messages = Message::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
        
        // Chart data - last 6 months
        $months = [];
        $monthlyProjects = [];
        $monthlyMessages = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = $date->format('M Y');
            
            $monthlyProjects[] = Project::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
            
            $monthlyMessages[] = Message::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
        }
        
        // Year data - last 12 months
        $yearLabels = [];
        $yearProjects = [];
        $yearMessages = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $yearLabels[] = $date->format('M');
            
            $yearProjects[] = Project::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
            
            $yearMessages[] = Message::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
        }
        
        $chart_data = [
            'months' => [
                'labels' => $months,
                'projects' => $monthlyProjects,
                'messages' => $monthlyMessages
            ],
            'year' => [
                'labels' => $yearLabels,
                'projects' => $yearProjects,
                'messages' => $yearMessages
            ]
        ];
        
        return view('admin.dashboard', compact(
            'stats', 'recent_projects', 'recent_messages', 
            'monthly_projects', 'monthly_messages', 'chart_data'
        ));
    }
}