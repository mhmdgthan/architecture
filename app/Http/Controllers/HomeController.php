<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
            // PORTFOLIO CONTENT SECTION
                $portfolioItems = [
                    [
                       'images' => [
            'resources/images/home/home-image-ppt-5.jpg',
            'resources/images/home/home-image-ppt-6.jpg',
            'resources/images/home/home-image-ppt-7.jpg',
            'resources/images/home/home-image-ppt-8.jpg',
        ],
                        'title' => 'Villa Oasis',
                        'category' => 'Residential',
                        'pdf' => 'assets/pdf/home/pinisi.pdf',
                    ],
                    [
                       'images' => [
            'resources/images/home/home-image-8.jpg',
            'resources/images/home/home-image-9.jpg',
            'resources/images/home/home-image-7.jpg',
            'resources/images/home/home-image-6.jpg',
        ],
                        'title' => 'Urban Hub Jakarta',
                        'category' => 'Urbanism',
                        'pdf' => 'assets/pdf/home/EFFECT DRAWING OF HAIYUEFU VILLA 2023.07.13.pdf',
                    ],
                    [
                        'images' => [
                        'resources/images/home/facade-home-1.jpg',
                        'resources/images/home/facade-home-2.jpg',
                        'resources/images/home/facade-home-3.jpg',
                        'resources/images/home/facade-home-4.jpg',
                    ],
                        'title' => 'EBONY GOLF - PIK',
                        'category' => 'Modern House',
                        'pdf' => 'assets/pdf/home/FACADE EBONY.pdf',
                    ],
                    // [
                    //     'image' => 'resources/images/home/home-image-3.jpg',
                    //     'title' => 'Co-Working Space',
                    //     'category' => 'Interior',
                    // ],
                    // [
                    //     'image' => 'resources/images/home/home-image-ppt-3.jpg',
                    //     'title' => 'Cultural Pavilion',
                    //     'category' => 'Public',
                    // ],
                    // [
                    //     'image' => 'resources/images/home/home-image-5.jpg',
                    //     'title' => 'Mountain Retreat',
                    //     'category' => 'Residential',
                    // ],
                ];
                // CUSTOM CARD PORTFOLIO
                $imgPapan =[
                    'resources/images/home/papan-image-1.jpg',
                    'resources/images/home/papan-image-2.jpg',
                    'resources/images/home/papan-image-3.jpg',
                    'resources/images/home/papan-image-4.jpg',
                ];

                // CAROUSEL BANNER CONTENT
                  $swiperContent = [
                    [
                        'image' => 'resources/images/home/home-banner-9.jpg',
                        'headline' => 'Design with purpose, built for people',
                        'description' =>
                            ' We believe architecture shapes lives. Since 2010, we’ve created spaces that inspire, connect, and endure.',
                    ],
                    [
                        'image' => 'resources/images/home/home-banner-10.jpg',
                        'headline' => 'Based in Jakarta, Shaping Southeast Asia',
                        'description' => 'A collective of architects, designers, and urban thinkers based in Jakarta,
                    working across
                    Indonesia and Southeast Asia.',
                    ],
                    [
                        'image' => 'resources/images/home/home-banner-7.jpg',
                        'headline' => 'Where Local Meets Global Design.',
                        'description' => 'We blend local context with global innovation to create spaces that are sustainable, inclusive, and
                    timeless.',
                    ],
                ];
                // ABOUT CONTENT
                 $imagesAbout = [
                            'home-image-9.jpg',
                            'home-banner-9.jpg',
                            'home-banner-10.jpg',
                            'home-image-ppt-3.jpg',
                        ];
                $labels = ['Concept Design', 'Architecture', 'Construction', 'Interior'];
                // TEAM DESIGN CONTENT
                $team = [
                [
                    'name' => 'Ikhwan Fathur Razi Ramdani',
                    'role' => 'Lead Architect & Founder',
                    'bio' =>
                        'With over 8 years of experience across Southeast Asia, I design spaces that balance innovation, sustainability, and cultural context. My work has been recognized for its social impact and climate resilience.',
                    'image' => 'assets/img/home/home-banner-2.jpg',
                    'image2' => 'resources/images/home/home-banner-2.jpg',
                    'credentials' => ['Garuda Certified', 'Hon. Mention, Sosro Entrep.', 'SMK Plus YSB Alumnus'],
                ],
                [
                    'name' => 'Rina Wulandari',
                    'role' => 'Senior Interior Designer',
                    'bio' =>
                        'Passionate about creating functional, beautiful interiors that enhance well-being. Specializes in hospitality and residential design.',
                    'image' => 'assets/img/home/home-banner-3.jpg',
                    'image2' => 'resources/images/home/home-banner-3.jpg',
                    'credentials' => ['Interior Design Diploma', '2023 Design Award Winner'],
                ],
                [
                    'name' => 'Dika Pratama',
                    'role' => 'Urban Planner',
                    'bio' =>
                        'Focuses on sustainable city strategies and public space activation. Believes great cities are built from the ground up — literally and socially.',
                    'image' => 'assets/img/home/home-banner-4.jpg',
                    'image2' => 'resources/images/home/home-banner-4.jpg',
                    'credentials' => ['MSc Urban Planning', 'Community Engagement Specialist'],
                ],
                [
                    'name' => 'Dika Pratama',
                    'role' => 'Urban Planner',
                    'bio' =>
                        'Focuses on sustainable city strategies and public space activation. Believes great cities are built from the ground up — literally and socially.',
                    'image' => 'assets/img/home/home-banner-5.jpg',
                    'image2' => 'resources/images/home/home-banner-5.jpg',
                    'credentials' => ['MSc Urban Planning', 'Community Engagement Specialist'],
                ],
                [
                    'name' => 'Dika Pratama',
                    'role' => 'Urban Planner',
                    'bio' =>
                        'Focuses on sustainable city strategies and public space activation. Believes great cities are built from the ground up — literally and socially.',
                    'image' => 'assets/img/home/home-banner-6.jpg',
                    'image2' => 'resources/images/home/home-banner-6.jpg',
                    'credentials' => ['MSc Urban Planning', 'Community Engagement Specialist'],
                ],
                [
                    'name' => 'Dika Pratama',
                    'role' => 'Urban Planner',
                    'bio' =>
                        'Focuses on sustainable city strategies and public space activation. Believes great cities are built from the ground up — literally and socially.',
                    'image' => 'assets/img/home/home-banner-7.jpg',
                    'image2' => 'resources/images/home/home-banner-7.jpg',
                    'credentials' => ['MSc Urban Planning', 'Community Engagement Specialist'],
                ],
                [
                    'name' => 'Dika Pratama',
                    'role' => 'Urban Planner',
                    'bio' =>
                        'Focuses on sustainable city strategies and public space activation. Believes great cities are built from the ground up — literally and socially.',
                    'image' => 'assets/img/home/home-banner-8.jpg',
                    'image2' => 'resources/images/home/home-banner-8.jpg',
                    'credentials' => ['MSc Urban Planning', 'Community Engagement Specialist'],
                ],
                [
                    'name' => 'Dika Pratama',
                    'role' => 'Urban Planner',
                    'bio' =>
                        'Focuses on sustainable city strategies and public space activation. Believes great cities are built from the ground up — literally and socially.',
                    'image' => 'assets/img/home/home-banner-9.jpg',
                    'image2' => 'resources/images/home/home-banner-9.jpg',
                    'credentials' => ['MSc Urban Planning', 'Community Engagement Specialist'],
                ],
            ];
            
        return view('home.index', compact('portfolioItems','swiperContent','labels','imagesAbout','team','imgPapan'));
    }
}
