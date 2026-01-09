@extends('layouts.app')

@section('main_content')
    <section class="overflow-x-hidden" id="section-1">
        <div class="relative overflow-hidden" data-hamburger-color="white">
            <a href="#">
                {{-- REFACTOR: Menggunakan Vite::asset --}}
                <img src="{{ Vite::asset('resources/images/home/home-image-2.jpg') }}" alt=""
                    class="w-full aspect-auto object-cover h-screen transform transition-transform animate-zoom-in absolute inset-0 -z-10">
                <div class="w-full h-screen flex flex-col justify-center text-center items-center px-4 sm:px-6 md:px-10">
                    <div class="heading-main-banner transform transition-transform animate-zoom-out gap-2">
                        <h1
                            class="text-4xl sm:text-5xl md:text-6xl uppercase text-white font-normal tracking-normal text-shadow-[2px_2px_4px_rgba(0,0,0,0.5)]">
                            Let us build you</h1>
                        <h1
                            class="text-4xl sm:text-5xl md:text-6xl uppercase text-white font-normal tracking-normal text-shadow-[2px_2px_4px_rgba(0,0,0,0.5)]">
                            a better home</h1>
                    </div>
                    <div class="group text-center my-6 animate-fade-in opacity-0 tracking-widest">
                        <a href="#"
                            class="px-4 py-2 font-medium bg-black/70 bg-opacity-75 backdrop-blur-sm hover:bg-white/80 bg-white-80 text-white group-hover:text-black transition-all">
                            GET IN TOUCH
                        </a>
                    </div>
                    <div class="desc-main-banner hidden md:block animate-fade-in opacity-0">
                        <p
                            class="text-xs sm:text-sm tracking-widest font-inter text-white text-shadow-[2px_2px_4px_rgba(0,0,0,0.5)]">
                            Spaces built from your vision</p>
                    </div>
                </div>
            </a>
        </div>
    </section>
    <section id="section-2" class="pt-15 px-6 bg-white font-sans" data-hamburger-color="black">
        <div class="text-center mb-16 flex flex-col items-center" data-aos="zoom-in">
            <h2 class="text-4xl sm:text-5xl font-bold mb-2 sm:mb-4 font-sans">WHO WE ARE</h2>
            <p class=" sm:w-150 md:w-200 pt-5 text-center">A full end-to-end construction company dedicated to bringing your
                vision to life from the ground up.
            </p>
        </div>
        <div class="max-w-6xl md:flex justify-center mx-auto items-center mb-24 font-inter">
            @php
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
            @endphp
            <div class="glide " id="myGlide" data-aos="zoom-in-up">
                <div class="glide__track" data-glide-el="track">
                    <ul class="glide__slides">
                        @foreach ($swiperContent as $imgContent)
                            <li class="glide__slide p-6 text-center relative">
                                {{-- REFACTOR: Menggunakan Vite::asset --}}
                                <img src="{{ Vite::asset($imgContent['image']) }}" alt=""
                                    class="w-full h-130 object-cover shadow-xl/30">
                                <div class="absolute inset-0 flex justify-center items-center sm:items-end p-12">
                                    <div class="text-white text-center sm:text-left text-shadow-lg/70 w-50 sm:w-full">
                                        <div class="text-white text-shadow-lg/70">
                                            <h3 class="text-lg sm:text-2xl font-bold text-white count">
                                                {{ $imgContent['headline'] }}
                                            </h3>
                                            <p class="text-sm opacity-90 hidden sm:block  text-gray-300">
                                                {{ $imgContent['description'] }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
    </section>

    <section id="section-3" class="py-20 px-6 relative" data-hamburger-color="white"
        style="background-image: url({{ Vite::asset('resources/images/home/home-image-8.jpg') }})">
        <div class="absolute inset-0 bg-black opacity-60"></div>
        <div class="max-w-6xl mx-auto brightness-100">
            <h2 class="text-5xl text-white font-medium text-center mb-20" data-aos="zoom-in">Selected Works</h2>
            @php
                $portfolioItems = [
                    [
                        'image' => 'resources/images/home/home-image-ppt-5.jpg',
                        'title' => 'Villa Oasis',
                        'category' => 'Residential',
                        'pdf' => 'assets/pdf/home/pinisi.pptx',
                    ],
                    [
                        'image' => 'resources/images/home/home-image-8.jpg',
                        'title' => 'Urban Hub Jakarta',
                        'category' => 'Urbanism',
                        'pdf' => 'assets/pdf/home/EFFECT DRAWING OF HAIYUEFU VILLA 2023.07.13.pdf',
                    ],
                    // [
                    //     'image' => 'resources/images/home/home-image-ppt-8.jpg',
                    //     'title' => 'Green Office Tower',
                    //     'category' => 'Commercial',
                    // ],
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
            @endphp
            <!-- RESPONSIVE DESIGN -->
            <div
                class="md:hidden overflow-x-auto overflow-y-hidden whitespace-nowrap scroll-smooth scrollbar-hide pb-4 px-4">
                @foreach ($portfolioItems as $item)
                    <a href="{{ asset($item['pdf']) }}" target="_blank" class="group inline-block w-[85vw] mr-4 shrink-0"
                        data-aos="flip-left" data-aos-easing="ease-out-cubic" data-aos-duration="1000">
                        <div class="relative overflow-hidden aspect-2/1 rounded-lg">
                            <img src="{{ Vite::asset($item['image']) }}" alt="{{ $item['title'] }}"
                                class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-linear-to-t from-black/40 to-transparent"></div>
                            <div class="absolute inset-0 flex items-end p-6">
                                <div class="text-white text-shadow-lg/70">
                                    <h3 class="text-xl font-medium">{{ $item['title'] }}</h3>
                                    <p class="text-sm opacity-90">{{ $item['category'] }}</p>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
            <!-- lg:grid-cols-3 -->
            <div class="hidden md:grid grid-cols-2 gap-5">
                @foreach ($portfolioItems as $item)
                    <a href="{{ asset($item['pdf']) }}" target="_blank" class="group block" data-aos="flip-left"
                        data-aos-easing="ease-out-cubic" data-aos-duration="1000">
                        <div class="relative overflow-hidden aspect-2/1">
                            <img src="{{ Vite::asset($item['image']) }}" alt="{{ $item['title'] }}"
                                class="w-full h-full object-cover object-center transition-transform duration-700 scale-102 group-hover:scale-110">
                            <div
                                class="absolute inset-0 bg-linear-to-t from-black/40 to-transparent 
                    transition-all duration-300 
                    group-hover:opacity-0 pointer-events-none">
                            </div>
                            <div
                                class="absolute inset-0 flex items-end p-6 opacity-0 group-hover:opacity-100 transition-all">
                                <div class="text-white text-shadow-lg/70">
                                    <h3 class="text-xl font-medium">{{ $item['title'] }}</h3>
                                    <p class="text-sm opacity-90">{{ $item['category'] }}</p>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="text-center mt-15 tracking-widest flex justify-center">
                <a href="#"
                    class="px-4 flex gap-2 max-w-fit items-center py-2 font-medium bg-black/70 bg-opacity-75 backdrop-blur-sm hover:bg-white/80 bg-white-80 text-white hover:text-black transition-all duration-300">
                    <h1>VIEW ALL PROJECTS</h1>
                    {{-- REFACTOR: Icon --}}
                    <img src="{{ Vite::asset('resources/images/icon/arrow-right-light.svg') }}" alt=""
                        class="w-4 sm:w-6">
                </a>
            </div>
        </div>
    </section>

    <section id="section-4" class="py-30 px-6 bg-gray-50" data-hamburger-color="black">
        <h2 class="uppercase text-5xl text-center font-medium text-black mb-35" data-aos="zoom-in">What We Do</h2>
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold mb-6">Our Full-Service Approach</h2>
                <ul class="space-y-4">
                    <li class="flex flex-col mb-6" data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="100">
                        <div class="flex items-start">
                            <span class="text-black font-medium mr-3 mt-1">•</span>
                            <strong class="text-lg">Concept Design</strong>
                        </div>
                        <p class="mt-1 text-gray-600 pl-6">
                            Brainstorming and visualizing your ideas from sketches to 3D.
                        </p>
                    </li>

                    <li class="flex flex-col mb-6" data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="500">
                        <div class="flex items-start">
                            <span class="text-black font-medium mr-3 mt-1">•</span>
                            <strong class="text-lg">Architecture </strong>
                        </div>
                        <p class="mt-1 text-gray-600 pl-6">
                            Transform your ideas into well-planned, functional, and visually appealing designs as the base
                            of your vision.
                        </p>
                    </li>

                    <li class="flex flex-col mb-6" data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="1000">
                        <div class="flex items-start">
                            <span class="text-black font-medium mr-3 mt-1">•</span>
                            <strong class="text-lg">Interior </strong>
                        </div>
                        <p class="mt-1 text-gray-600 pl-6">
                            We craft harmonious and comfortable living spaces. From concept themes to constructing the
                            furniture.
                        </p>
                    </li>

                    <li class="flex flex-col mb-6" data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="1500">
                        <div class="flex items-start">
                            <span class="text-black font-medium mr-3 mt-1">•</span>
                            <strong class="text-lg">Construction </strong>
                        </div>
                        <p class="mt-1 text-gray-600 pl-6">
                            Our construction team will bring your vision to life with precision and quality control.
                        </p>
                    </li>
                    <li class="flex flex-col mb-6" data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="1500">
                        <div class="flex items-start">
                            <span class="text-black font-medium mr-3 mt-1">•</span>
                            <strong class="text-lg">After Sales </strong>
                        </div>
                        <p class="mt-1 text-gray-600 pl-6">
                            We provide reliable after-sales support, including maintenance checks, repairs, or replacements.
                        </p>
                    </li>
                </ul>
            </div>
            <div data-aos="zoom-in-up" data-aos-duration="1000">
                <div class="grid grid-cols-2 grid-rows-2 gap-4">
                    @php
                        $images = [
                            'home-image-9.jpg',
                            'home-banner-9.jpg',
                            'home-banner-10.jpg',
                            'home-image-ppt-3.jpg',
                        ];
                        $labels = ['Concept Design', 'Architecture', 'Construction', 'Interior'];
                    @endphp

                    @foreach ($images as $img)
                        <div class="relative overflow-hidden shadow-lg aspect-3/3 group">
                            {{-- REFACTOR: Menggunakan Vite::asset --}}
                            <img src="{{ Vite::asset('resources/images/home/' . $img) }}" alt=""
                                class="w-full h-full object-cover transition-transform duration-500 hover:scale-105 brightness-80">
                            <div
                                class="absolute top-3 left-3 bg-white/90 text-black text-xs font-medium px-2 py-1 rounded">
                                {{ $labels[$loop->index] }}
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </div>
        <div class="flex justify-center">
            <a href="#"
                class="px-4 mt-10 flex gap-2 max-w-fit items-center py-2 font-medium bg-black/80 bg-opacity-75 backdrop-blur-sm hover:bg-black text-white/80 hover:text-white transition-all duration-300">
                <h1>VIEW FULL SERVICE LIST</h1>
                {{-- REFACTOR: Icon --}}
                <img src="{{ Vite::asset('resources/images/icon/arrow-right-light.svg') }}" alt=""
                    class="w-4 sm:w-6">
            </a>
        </div>
    </section>
    <!-- HIDE FOR NOW -->
    <!-- <section id="section-5" class="py-30 px-6 bg-white relative"
                                                                                                                                                                                                    style="background-image: url({{ Vite::asset('resources/images/home/home-banner-11.jpg') }})"
                                                                                                                                                                                                    data-hamburger-color="white">
                                                                                                                                                                                                    <div class="absolute inset-0 bg-black opacity-60"></div>
                                                                                                                                                                                                    <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center brightness-100">
                                                                                                                                                                                                        <div class="relative" data-aos="fade-up" data-aos-duration="1000">
                                                                                                                                                                                                            {{-- REFACTOR: Menggunakan Vite::asset --}}
                                                                                                                                                                                                            <img src="{{ Vite::asset('resources/images/home/home-banner-11.jpg') }}"
                                                                                                                                                                                                                alt="Ikhwan Fathur Razi Ramdani, Lead Architect" class="shadow-xl w-full object-cover aspect-square">
                                                                                                                                                                                                        </div>
                                                                                                                                                                                                        <div data-aos="fade-down" data-aos-duration="1000">
                                                                                                                                                                                                            <h2 class="text-3xl text-white font-bold mb-4">Ikhwan Fathur Razi Ramdani</h2>
                                                                                                                                                                                                            <p class="text-gray-200 text-lg mb-2">Lead Architect & Founder</p>

                                                                                                                                                                                                            <p class="mb-4 text-gray-300 text-shadow-lg/30">
                                                                                                                                                                                                                With over 8 years of experience across Southeast Asia, I design spaces that balance innovation,
                                                                                                                                                                                                                sustainability, and cultural context. My work has been recognized for its social impact and climate
                                                                                                                                                                                                                resilience.
                                                                                                                                                                                                            </p>

                                                                                                                                                                                                            <p class="mb-6 text-gray-300 text-shadow-lg/30">
                                                                                                                                                                                                                I believe architecture should serve people first — creating environments that inspire community,
                                                                                                                                                                                                                well-being, and joy.
                                                                                                                                                                                                            </p>

                                                                                                                                                                                                            <div class="flex flex-wrap gap-2 mb-6">
                                                                                                                                                                                                                <span class="bg-gray-100 px-3 py-1 rounded-full text-sm">Garuda Certified</span>
                                                                                                                                                                                                                <span class="bg-gray-100 px-3 py-1 rounded-full text-sm">Hon. Mention, Sosro Entrep.</span>
                                                                                                                                                                                                                <span class="bg-gray-100 px-3 py-1 rounded-full text-sm">SMK Plus YSB Alumnus</span>
                                                                                                                                                                                                            </div>

                                                                                                                                                                                                            <a href="/about"
                                                                                                                                                                                                                class="inline-flex items-center text-white font-medium border-b border-white hover:opacity-70">
                                                                                                                                                                                                                Read Full Story →
                                                                                                                                                                                                            </a>
                                                                                                                                                                                                        </div>
                                                                                                                                                                                                    </div>
                                                                                                                                                                                                </section> -->
    <!-- HIDE FOR NOW -->
    <!-- <section id="section-6" class="py-30 px-6 bg-white" data-hamburger-color="black">
                                                                                                                                                                                                                    @php
                                                                                                                                                                                                                        $team = [
                                                                                                                                                                                                                            [
                                                                                                                                                                                                                                'name' =>
                                                                                                                                                                                                                                    'Ikhwan Fathur Razi Ramdani',
                                                                                                                                                                                                                                'role' =>
                                                                                                                                                                                                                                    'Lead Architect & Founder',
                                                                                                                                                                                                                                'bio' =>
                                                                                                                                                                                                                                    'With over 8 years of experience across Southeast Asia, I design spaces that balance innovation, sustainability, and cultural context. My work has been recognized for its social impact and climate resilience.',
                                                                                                                                                                                                                                'image' =>
                                                                                                                                                                                                                                    'assets/img/home/home-banner-2.jpg',
                                                                                                                                                                                                                                'image2' =>
                                                                                                                                                                                                                                    'resources/images/home/home-banner-2.jpg',
                                                                                                                                                                                                                                'credentials' => [
                                                                                                                                                                                                                                    'Garuda Certified',
                                                                                                                                                                                                                                    'Hon. Mention, Sosro Entrep.',
                                                                                                                                                                                                                                    'SMK Plus YSB Alumnus',
                                                                                                                                                                                                                                ],
                                                                                                                                                                                                                            ],
                                                                                                                                                                                                                            [
                                                                                                                                                                                                                                'name' =>
                                                                                                                                                                                                                                    'Rina Wulandari',
                                                                                                                                                                                                                                'role' =>
                                                                                                                                                                                                                                    'Senior Interior Designer',
                                                                                                                                                                                                                                'bio' =>
                                                                                                                                                                                                                                    'Passionate about creating functional, beautiful interiors that enhance well-being. Specializes in hospitality and residential design.',
                                                                                                                                                                                                                                'image' =>
                                                                                                                                                                                                                                    'assets/img/home/home-banner-3.jpg',
                                                                                                                                                                                                                                'image2' =>
                                                                                                                                                                                                                                    'resources/images/home/home-banner-3.jpg',
                                                                                                                                                                                                                                'credentials' => [
                                                                                                                                                                                                                                    'Interior Design Diploma',
                                                                                                                                                                                                                                    '2023 Design Award Winner',
                                                                                                                                                                                                                                ],
                                                                                                                                                                                                                            ],
                                                                                                                                                                                                                            [
                                                                                                                                                                                                                                'name' =>
                                                                                                                                                                                                                                    'Dika Pratama',
                                                                                                                                                                                                                                'role' =>
                                                                                                                                                                                                                                    'Urban Planner',
                                                                                                                                                                                                                                'bio' =>
                                                                                                                                                                                                                                    'Focuses on sustainable city strategies and public space activation. Believes great cities are built from the ground up — literally and socially.',
                                                                                                                                                                                                                                'image' =>
                                                                                                                                                                                                                                    'assets/img/home/home-banner-4.jpg',
                                                                                                                                                                                                                                'image2' =>
                                                                                                                                                                                                                                    'resources/images/home/home-banner-4.jpg',
                                                                                                                                                                                                                                'credentials' => [
                                                                                                                                                                                                                                    'MSc Urban Planning',
                                                                                                                                                                                                                                    'Community Engagement Specialist',
                                                                                                                                                                                                                                ],
                                                                                                                                                                                                                            ],
                                                                                                                                                                                                                            [
                                                                                                                                                                                                                                'name' =>
                                                                                                                                                                                                                                    'Dika Pratama',
                                                                                                                                                                                                                                'role' =>
                                                                                                                                                                                                                                    'Urban Planner',
                                                                                                                                                                                                                                'bio' =>
                                                                                                                                                                                                                                    'Focuses on sustainable city strategies and public space activation. Believes great cities are built from the ground up — literally and socially.',
                                                                                                                                                                                                                                'image' =>
                                                                                                                                                                                                                                    'assets/img/home/home-banner-5.jpg',
                                                                                                                                                                                                                                'image2' =>
                                                                                                                                                                                                                                    'resources/images/home/home-banner-5.jpg',
                                                                                                                                                                                                                                'credentials' => [
                                                                                                                                                                                                                                    'MSc Urban Planning',
                                                                                                                                                                                                                                    'Community Engagement Specialist',
                                                                                                                                                                                                                                ],
                                                                                                                                                                                                                            ],
                                                                                                                                                                                                                            [
                                                                                                                                                                                                                                'name' =>
                                                                                                                                                                                                                                    'Dika Pratama',
                                                                                                                                                                                                                                'role' =>
                                                                                                                                                                                                                                    'Urban Planner',
                                                                                                                                                                                                                                'bio' =>
                                                                                                                                                                                                                                    'Focuses on sustainable city strategies and public space activation. Believes great cities are built from the ground up — literally and socially.',
                                                                                                                                                                                                                                'image' =>
                                                                                                                                                                                                                                    'assets/img/home/home-banner-6.jpg',
                                                                                                                                                                                                                                'image2' =>
                                                                                                                                                                                                                                    'resources/images/home/home-banner-6.jpg',
                                                                                                                                                                                                                                'credentials' => [
                                                                                                                                                                                                                                    'MSc Urban Planning',
                                                                                                                                                                                                                                    'Community Engagement Specialist',
                                                                                                                                                                                                                                ],
                                                                                                                                                                                                                            ],
                                                                                                                                                                                                                            [
                                                                                                                                                                                                                                'name' =>
                                                                                                                                                                                                                                    'Dika Pratama',
                                                                                                                                                                                                                                'role' =>
                                                                                                                                                                                                                                    'Urban Planner',
                                                                                                                                                                                                                                'bio' =>
                                                                                                                                                                                                                                    'Focuses on sustainable city strategies and public space activation. Believes great cities are built from the ground up — literally and socially.',
                                                                                                                                                                                                                                'image' =>
                                                                                                                                                                                                                                    'assets/img/home/home-banner-7.jpg',
                                                                                                                                                                                                                                'image2' =>
                                                                                                                                                                                                                                    'resources/images/home/home-banner-7.jpg',
                                                                                                                                                                                                                                'credentials' => [
                                                                                                                                                                                                                                    'MSc Urban Planning',
                                                                                                                                                                                                                                    'Community Engagement Specialist',
                                                                                                                                                                                                                                ],
                                                                                                                                                                                                                            ],
                                                                                                                                                                                                                            [
                                                                                                                                                                                                                                'name' =>
                                                                                                                                                                                                                                    'Dika Pratama',
                                                                                                                                                                                                                                'role' =>
                                                                                                                                                                                                                                    'Urban Planner',
                                                                                                                                                                                                                                'bio' =>
                                                                                                                                                                                                                                    'Focuses on sustainable city strategies and public space activation. Believes great cities are built from the ground up — literally and socially.',
                                                                                                                                                                                                                                'image' =>
                                                                                                                                                                                                                                    'assets/img/home/home-banner-8.jpg',
                                                                                                                                                                                                                                'image2' =>
                                                                                                                                                                                                                                    'resources/images/home/home-banner-8.jpg',
                                                                                                                                                                                                                                'credentials' => [
                                                                                                                                                                                                                                    'MSc Urban Planning',
                                                                                                                                                                                                                                    'Community Engagement Specialist',
                                                                                                                                                                                                                                ],
                                                                                                                                                                                                                            ],
                                                                                                                                                                                                                            [
                                                                                                                                                                                                                                'name' =>
                                                                                                                                                                                                                                    'Dika Pratama',
                                                                                                                                                                                                                                'role' =>
                                                                                                                                                                                                                                    'Urban Planner',
                                                                                                                                                                                                                                'bio' =>
                                                                                                                                                                                                                                    'Focuses on sustainable city strategies and public space activation. Believes great cities are built from the ground up — literally and socially.',
                                                                                                                                                                                                                                'image' =>
                                                                                                                                                                                                                                    'assets/img/home/home-banner-9.jpg',
                                                                                                                                                                                                                                'image2' =>
                                                                                                                                                                                                                                    'resources/images/home/home-banner-9.jpg',
                                                                                                                                                                                                                                'credentials' => [
                                                                                                                                                                                                                                    'MSc Urban Planning',
                                                                                                                                                                                                                                    'Community Engagement Specialist',
                                                                                                                                                                                                                                ],
                                                                                                                                                                                                                            ],
                                                                                                                                                                                                                        ];
                                                                                                                                                                                                                    @endphp

                                                                                                                                                                                                                                                                                                                        <div class="max-w-6xl mx-auto">
                                                                                                                                                                                                                                                                                                                            <h2 class="text-4xl font-medium text-center mb-10">Our Design Team</h2>
                                                                                                                                                                                                                                                                                                                            <p class="text-gray-600 text-center max-w-2xl mx-auto mb-16">
                                                                                                                                                                                                                                                                                                                                Meet the passionate architects, designers, and thinkers behind our work—driving innovation, sustainability,
                                                                                                                                                                                                                                                                                                                                and human-centered design across every project.
                                                                                                                                                                                                                                                                                                                            </p>
                                                                                                                                                                                                                                                                                                                            <div
                                                                                                                                                                                                                                                                                                                                class="md:hidden overflow-x-auto overflow-y-hidden whitespace-nowrap scroll-smooth scrollbar-hide pb-4 px-4">
                                                                                                                                                                                                                                                                                                                                @foreach ($team as $index => $member)
    <div class="group cursor-pointer team-card group inline-block w-[85vw] mr-4 shrink-0"
                                                                                                                                                                                                                                                                                                                                        data-member-index="{{ $index }}">
                                                                                                                                                                                                                                                                                                                                        <div class="relative overflow-hidden shadow-lg aspect-square">
                                                                                                                                                                                                                                                                                                                                            {{-- REFACTOR: Menggunakan Vite::asset --}}
                                                                                                                                                                                                                                                                                                                                            <img src="{{ Vite::asset($member['image2']) }}" alt="{{ $member['name'] }}"
                                                                                                                                                                                                                                                                                                                                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                                                                                                                                                                                                                                                                                                                            <div
                                                                                                                                                                                                                                                                                                                                                class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-opacity flex items-end p-4">
                                                                                                                                                                                                                                                                                                                                                <div class="text-white">
                                                                                                                                                                                                                                                                                                                                                    <h3 class="text-xl font-medium">{{ $member['name'] }}</h3>
                                                                                                                                                                                                                                                                                                                                                    <p class="text-sm opacity-90">{{ $member['role'] }}</p>
                                                                                                                                                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                                                                                                                                    </div>
    @endforeach
                                                                                                                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                                                                                                                            <div class="hidden md:grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                                                                                                                                                                                                                                                                                                                                @foreach ($team as $index => $member)
    <div class="group cursor-pointer team-card" data-member-index="{{ $index }}">
                                                                                                                                                                                                                                                                                                                                        <div class="relative overflow-hidden shadow-lg aspect-square" data-aos="zoom-in"
                                                                                                                                                                                                                                                                                                                                            data-aos-duration="500">
                                                                                                                                                                                                                                                                                                                                            {{-- REFACTOR: Menggunakan Vite::asset --}}
                                                                                                                                                                                                                                                                                                                                            <img src="{{ Vite::asset($member['image2']) }}" alt="{{ $member['name'] }}"
                                                                                                                                                                                                                                                                                                                                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                                                                                                                                                                                                                                                                                                                            <div
                                                                                                                                                                                                                                                                                                                                                class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-opacity flex items-end p-4">
                                                                                                                                                                                                                                                                                                                                                <div class="text-white">
                                                                                                                                                                                                                                                                                                                                                    <h3 class="text-xl font-medium">{{ $member['name'] }}</h3>
                                                                                                                                                                                                                                                                                                                                                    <p class="text-sm opacity-90">{{ $member['role'] }}</p>
                                                                                                                                                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                                                                                                                                    </div>
    @endforeach
                                                                                                                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                                                                                                                            <div id="team-data" class="hidden" data-team="{{ json_encode($team) }}"></div>
                                                                                                                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                </section> -->

    <section id="section-7"
        class="relative text-white py-10 px-10 lg:px-20 md:h-screen flex flex-col justify-center bg-no-repeat bg-cover bg-center"
        style="background-image: url({{ Vite::asset('resources/images/home/home-image-6.jpg') }})"
        data-hamburger-color="white">
        <div class="absolute inset-0 bg-black opacity-25"></div>
        <div class="max-w-6xl mx-auto brightness-100">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-medium mb-4">Let’s Build Something Remarkable</h2>
                <p class="text-gray-300 max-w-2xl mx-auto">
                    Have a project in mind? We’d love to hear about it. Reach out for collaborations, inquiries, or just to
                    say hello.
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-12">
                <div>
                    <h3 class="text-xl font-bold mb-6">Get in Touch</h3>

                    <div class="space-y-4 mb-8">
                        <div class="flex items-center gap-1">
                            <i class="ph-light ph-envelope text-2xl"></i>
                            <a href="mailto:hello@yourstudio.com" class="hover:underline">hello@yourstudio.com</a>
                        </div>

                        <div class="flex items-center gap-1">
                            <i class="ph-light ph-phone text-2xl"></i>
                            <a href="tel:+6283896300585" class="hover:underline">+62 838-9630-0585</a>
                        </div>

                        <div class="flex items-center gap-1">
                            <i class="ph-light ph-map-pin text-2xl"></i>
                            <span>Jln. Raya Pagerageung, Tasikmalaya, ST 12345</span>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4">
                        <p class="text-sm text-gray-700">
                            <strong>Response Time:</strong> We aim to reply within 24 business hours.
                        </p>
                    </div>
                </div>

                <div>
                    <form action="#" method="POST" class="space-y-4">
                        <div>
                            <label for="name" class="block text-sm font-medium mb-1">Name</label>
                            <input type="text" id="name" name="name" required
                                class="w-full px-4 py-2 border border-gray-300 focus:ring-1 focus:ring-black focus:outline-none">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium mb-1">Email</label>
                            <input type="email" id="email" name="email" required
                                class="w-full px-4 py-2 border border-gray-300 focus:ring-1 focus:ring-black focus:outline-none">
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-medium mb-1">Message</label>
                            <textarea id="message" name="message" rows="4" required
                                class="w-full px-4 py-2 border border-gray-300 focus:ring-1 focus:ring-black focus:outline-none"></textarea>
                        </div>
                        <button type="submit"
                            class="w-full bg-black text-white py-3 px-6 font-medium hover:bg-gray-800 transition-colors">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <dialog id="teamModal" class="p-0 shadow-xl left-50 phone:left-60 sm:left-85 top-120 md:left-110">
        <div class="relative">
            <img id="modalImage" src="" alt="" class="w-full h-56 object-cover">
            <button id="closeModal"
                class="absolute top-3 right-3 text-white w-10 h-10 outline-none flex items-center justify-center transition-colors">
                ✕
            </button>
        </div>
        <div class="p-6">
            <p id="modalName" class="text-xl font-bold"></p>
            <p id="modalRole" class="text-gray-600 mb-3"></p>
            <p id="modalBio" class="text-gray-800 mb-4 leading-relaxed"></p>
            <div id="modalCredentials" class="flex flex-wrap gap-2"></div>
        </div>
    </dialog>
@endsection

