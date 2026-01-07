@extends('layouts.app')

@section('main_content')
    <section class="overflow-x-hidden" id="section-1">
        <div class="relative overflow-hidden" data-hamburger-color="white">
            <a href="#">
                {{-- PERUBAHAN: asset() -> Vite::asset() & path ke resources --}}
                <img src="{{ Vite::asset('resources/images/home/home-main-banner.jpg') }}" alt=""
                    class="w-full h-full aspect-auto object-cover transform transition-transform animate-zoom-in absolute inset-0 -z-10">
                <div class="w-full h-200 flex flex-col justify-center text-center items-center px-4 sm:px-6 md:px-10">
                    <div class="heading-main-banner transform transition-transform animate-zoom-out gap-2">
                        <h1
                            class="text-4xl sm:text-5xl md:text-6xl uppercase text-white font-normal tracking-normal text-shadow-[2px_2px_4px_rgba(0,0,0,0.5)]">
                            DESIGN FOR A</h1>
                        <h1
                            class="text-4xl sm:text-5xl md:text-6xl uppercase text-white font-normal tracking-normal text-shadow-[2px_2px_4px_rgba(0,0,0,0.5)]">
                            CHANGING THE WORLD</h1>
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
                            We make architecture,
                            interiors, urbanism, and research</p>
                        <p
                            class="text-xs sm:text-sm tracking-widest font-inter text-white text-shadow-[2px_2px_4px_rgba(0,0,0,0.5)]">
                            that is innovative, social, green, realistic, and
                            remarkable.</p>
                    </div>
                </div>
            </a>
        </div>
    </section>
    <section id="section-2" class="py-15 px-6 bg-white font-sans" data-hamburger-color="black">
        <div class="text-center mb-16 flex flex-col items-center" data-aos="zoom-in">
            <h2 class="text-4xl sm:text-5xl font-bold mb-2 sm:mb-4 font-sans">WHO WE ARE</h2>
            <p class=" sm:w-150 md:w-200 pt-5 text-center">We are a collaborative studio of architects, designers, and urban
                thinkers
                based in
                Jakarta,
                working across
                Indonesia and Southeast Asia.

                Guided by research, sustainability, and deep respect for local context, we create spaces that are not only
                beautiful but meaningful—designed to serve people, communities, and the environment for generations to come.
            </p>
        </div>
        <div class="max-w-6xl mx-auto items-center mb-24 font-inter">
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
            <div class="swiper-container two">
                <div class="swiper-wrapper">
                    @foreach ($swiperContent as $imgContent)
                        <div class="swiper-slide">
                            <div class="slider-image h-full relative">
                                {{-- PERUBAHAN: Vite::asset() --}}
                                <img src="{{ Vite::asset($imgContent['image']) }}" alt=""
                                    class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-linear-to-t from-black/60 to-transparent"></div>
                                <div class="absolute inset-0 flex justify-center items-center sm:items-end p-6">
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
                            </div>
                        </div>
                    @endforeach
                    </div>
                <div class="swiper-pagination"></div>
            </div>
        </div>
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center mb-24 font-inter">
            <div class="max-w-6xl mx-auto font-inter">
                @php
                    $approachItems = [
                        [
                            'icon' =>
                                '<svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><path d="M9 11h4m-2-2v4"/></svg>',
                            'title' => 'Research-Driven',
                            'desc' =>
                                'Every project begins with deep context analysis—cultural, environmental, and social.',
                        ],
                        [
                            'icon' =>
                                '<svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2v2"/><path d="M3.34 7l1.4-.57a7 7 0 0 1 10.52 0l1.4.57"/><path d="M5.5 11a7 7 0 0 1 13 0"/><path d="M12 17a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/><path d="M8 13v1a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2v-1"/><path d="M8 17v1a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2v-1"/></svg>',
                            'title' => 'Sustainable by Default',
                            'desc' => 'We prioritize low-carbon materials, passive design, and long-term adaptability.',
                        ],
                        [
                            'icon' =>
                                '<svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/><circle cx="9" cy="9" r="2"/><path d="M21 19v-2a4 4 0 0 0-4-4h-1m-3 0a3 3 0 1 0-6 0"/><circle cx="15" cy="9" r="2"/></svg>',
                            'title' => 'Human-Centered',
                            'desc' => 'Spaces are for people. We co-design with communities to ensure real impact.',
                        ],
                    ];
                @endphp
                <div class="max-w-full w-59 sm:w-full">
                    <h2 class="text-3xl font-bold text-center mb-7">Our Approach</h2>
                    @foreach ($approachItems as $item)
                        <div class="text-center flex flex-col items-center p-6" data-aos="zoom-in">
                            <div class="w-16 h-16 mx-auto text-black flex justify-center">
                                {!! $item['icon'] !!}
                            </div>
                            <h3 class="text-2xl font-medium mb-2">{{ $item['title'] }}</h3>
                            <p class="text-gray-600 w-100">{{ $item['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="flex flex-col h-full">
                <h2 class="text-3xl font-bold text-center mb-10">Our Impact</h2>
                <div
                    class="max-w-4xl mx-auto grid grid-cols-1 phone:grid-cols-2 md:grid-cols-2 md:grid-rows-2 gap-2 h-full">
                    <div class="col-span-2 cursor-pointer flex flex-col md:justify-end">
                        <a href="#" data-aos="fade-down" data-aos-easing="ease-out-cubic" data-aos-duration="1000">
                            <div class="relative overflow-hidden aspect-2/1">
                                {{-- PERUBAHAN: Vite::asset() --}}
                                <img src="{{ Vite::asset('resources/images/home/home-banner-6.jpg') }}" alt=""
                                    class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-linear-to-t from-black/60 to-transparent"></div>
                                <div class="absolute inset-0 flex items-end justify-end p-6">
                                    <div class="text-white text-shadow-lg/70">
                                        <div class="text-white text-shadow-lg/70">
                                            <h3 class="text-2xl font-bold text-white count">
                                                47
                                            </h3>
                                            <p class="text-sm opacity-90 text-gray-300">
                                                Countries
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div data-aos="fade-top" data-aos-easing="ease-out-cubic" data-aos-duration="1000">
                        <a href="#" class="group mr-4">
                            <div class="relative overflow-hidden aspect-5/5">
                                {{-- PERUBAHAN: Vite::asset() --}}
                                <img src="{{ Vite::asset('resources/images/home/home-banner-4.jpg') }}" alt=""
                                    class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-linear-to-t from-black/60 to-transparent"></div>
                                <div class="absolute inset-0 flex items-end justify-end p-6">
                                    <div class="text-white text-shadow-lg/70">
                                        <div class="text-white text-shadow-lg/70">
                                            <h3 class="text-2xl font-bold text-white count">
                                                120+
                                            </h3>
                                            <p class="text-sm opacity-90 text-gray-300">
                                                Projects
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div data-aos="fade-top" data-aos-easing="ease-out-cubic" data-aos-duration="1000">
                        <a href="#" class="group mr-4 " data-aos="flip-left" data-aos-easing="ease-out-cubic"
                            data-aos-duration="1000">
                            <div class="relative overflow-hidden aspect-5/5">
                                {{-- PERUBAHAN: Vite::asset() --}}
                                <img src="{{ Vite::asset('resources/images/home/home-banner-5.jpg') }}" alt=""
                                    class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-linear-to-t from-black/60 to-transparent"></div>
                                <div class="absolute inset-0 flex items-end justify-end p-6">
                                    <div class="text-white text-shadow-lg/70">
                                        <h3 class="text-2xl font-bold text-white count">
                                            14
                                        </h3>
                                        <p class="text-sm opacity-90 text-gray-300">
                                            Awards
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>

    <section id="section-3" class="py-20 px-6 relative" data-hamburger-color="white"
        style="background-image: url({{ Vite::asset('resources/images/home/home-banner-2.jpg') }})">
        <div class="absolute inset-0 bg-black opacity-60"></div>
        <div class="max-w-6xl mx-auto brightness-100">
            <h2 class="text-5xl text-white font-medium text-center mb-20">Selected Works</h2>
            @php
                $portfolioItems = [
                    [
                        'image' => 'resources/images/home/home-main-banner.jpg',
                        'title' => 'Villa Oasis',
                        'category' => 'Residential',
                    ],
                    [
                        'image' => 'resources/images/home/home-banner-4.jpg',
                        'title' => 'Urban Hub Jakarta',
                        'category' => 'Urbanism',
                    ],
                    [
                        'image' => 'resources/images/home/home-banner-5.jpg',
                        'title' => 'Green Office Tower',
                        'category' => 'Commercial',
                    ],
                    [
                        'image' => 'resources/images/home/home-banner-6.jpg',
                        'title' => 'Co-Working Space',
                        'category' => 'Interior',
                    ],
                    [
                        'image' => 'resources/images/home/home-banner-7.jpg',
                        'title' => 'Cultural Pavilion',
                        'category' => 'Public',
                    ],
                    [
                        'image' => 'resources/images/home/home-banner-8.jpg',
                        'title' => 'Mountain Retreat',
                        'category' => 'Residential',
                    ],
                ];
            @endphp
            <div
                class="md:hidden overflow-x-auto overflow-y-hidden whitespace-nowrap scroll-smooth scrollbar-hide pb-4 px-4">
                @foreach ($portfolioItems as $item)
                    <a href="#" class="group inline-block w-[85vw] mr-4 shrink-0" data-aos="flip-left"
                        data-aos-easing="ease-out-cubic" data-aos-duration="1000">
                        <div class="relative overflow-hidden aspect-2/1 rounded-lg">
                            {{-- PERUBAHAN: Vite::asset() --}}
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
            <div class="hidden md:grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($portfolioItems as $item)
                    <a href="#" class="group block" data-aos="flip-left" data-aos-easing="ease-out-cubic"
                        data-aos-duration="1000">
                        <div class="relative overflow-hidden aspect-2/1">
                            {{-- PERUBAHAN: Vite::asset() --}}
                            <img src="{{ Vite::asset($item['image']) }}" alt="{{ $item['title'] }}"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            <div
                                class="absolute inset-0 bg-linear-to-t from-black/40 to-transparent 
                    transition-all duration-300 
                    group-hover:opacity-0">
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
                    {{-- PERUBAHAN: Vite::asset() untuk icon --}}
                    <img src="{{ Vite::asset('resources/images/icon/arrow-right-light.svg') }}" alt="" class="w-4 sm:w-6">
                </a>
            </div>
        </div>
    </section>

    <section id="section-4" class="py-30 px-6 bg-gray-50" data-hamburger-color="black">
        <h2 class="text-5xl text-center font-medium text-black mb-35">What We Do</h2>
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
                            We begin with deep listening and research to craft bold, context-sensitive concepts. Through
                            sketches, mood boards, and 3D models, we turn your vision into tangible possibilities.
                        </p>
                    </li>

                    <li class="flex flex-col mb-6" data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="500">
                        <div class="flex items-start">
                            <span class="text-black font-medium mr-3 mt-1">•</span>
                            <strong class="text-lg">Technical Development</strong>
                        </div>
                        <p class="mt-1 text-gray-600 pl-6">
                            Every detail matters. We produce precise construction drawings, specifications, and
                            documentation—ensuring your project meets regulatory standards while staying true to the design
                            intent.
                        </p>
                    </li>

                    <li class="flex flex-col mb-6" data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="1000">
                        <div class="flex items-start">
                            <span class="text-black font-medium mr-3 mt-1">•</span>
                            <strong class="text-lg">Construction Oversight</strong>
                        </div>
                        <p class="mt-1 text-gray-600 pl-6">
                            We partner with builders to protect your design during construction. Through regular site visits
                            and quality checks, we ensure materials, finishes, and execution align with the vision.
                        </p>
                    </li>

                    <li class="flex flex-col mb-6" data-aos="zoom-in" data-aos-duration="1000" data-aos-delay="1500">
                        <div class="flex items-start">
                            <span class="text-black font-medium mr-3 mt-1">•</span>
                            <strong class="text-lg">Post-Occupancy Evaluation</strong>
                        </div>
                        <p class="mt-1 text-gray-600 pl-6">
                            Our commitment doesn’t end at handover. We gather user feedback and performance data to refine
                            future projects—and help you get the most out of your new space.
                        </p>
                    </li>
                </ul>
            </div>
            <div data-aos="zoom-in-up" data-aos-duration="1000">
                <div class="grid grid-cols-2 grid-rows-2 gap-4">
                    @php
                        $images = [
                            'home-banner-8.jpg',
                            'home-banner-9.jpg',
                            'home-banner-10.jpg',
                            'home-banner-11.jpg',
                        ];
                        $labels = ['Concept Design', 'Technical Dev', 'Construction', 'Evaluation'];
                    @endphp

                    @foreach ($images as $img)
                        <div class="relative overflow-hidden shadow-lg aspect-3/3 group">
                            {{-- PERUBAHAN: Vite::asset() --}}
                            <img src="{{ Vite::asset('resources/images/home/' . $img) }}" alt=""
                                class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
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
                {{-- PERUBAHAN: Vite::asset() --}}
                <img src="{{ Vite::asset('resources/images/icon/arrow-right-light.svg') }}" alt="" class="w-4 sm:w-6">
            </a>
        </div>
    </section>
    <section id="section-5" class="py-30 px-6 bg-white relative"
        style="background-image: url({{ Vite::asset('resources/images/home/home-banner-11.jpg') }})" data-hamburger-color="white">
        <div class="absolute inset-0 bg-black opacity-60"></div>
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center brightness-100">
            <div class="relative" data-aos="fade-up" data-aos-duration="1000">
                {{-- PERUBAHAN: Vite::asset() --}}
                <img src="{{ Vite::asset('resources/images/home/home-banner-11.jpg') }}"
                    alt="Ikhwan Fathur Razi Ramdani, Lead Architect" class="shadow-xl w-full object-cover aspect-square">
            </div>
            <div data-aos="fade-down" data-aos-duration="1000">
                <h2 class="text-3xl text-white font-bold mb-4">Ikhwan Fathur Razi Ramdani</h2>
                <p class="text-gray-200 mb-2">Lead Architect & Founder</p>

                <p class="mb-4 text-gray-400">
                    With over 8 years of experience across Southeast Asia, I design spaces that balance innovation,
                    sustainability, and cultural context. My work has been recognized for its social impact and climate
                    resilience.
                </p>

                <p class="mb-6 text-gray-400">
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
    </section>

    <section id="section-6" class="py-30 px-6 bg-white" data-hamburger-color="black">
        @php
            $team = [
                [
                    'name' => 'Ikhwan Fathur Razi Ramdani',
                    'role' => 'Lead Architect & Founder',
                    'bio' =>
                        'With over 8 years of experience across Southeast Asia, I design spaces that balance innovation, sustainability, and cultural context. My work has been recognized for its social impact and climate resilience.',
                    'image' => 'resources/images/home/home-banner-2.jpg',
                    'credentials' => ['Garuda Certified', 'Hon. Mention, Sosro Entrep.', 'SMK Plus YSB Alumnus'],
                ],
                [
                    'name' => 'Rina Wulandari',
                    'role' => 'Senior Interior Designer',
                    'bio' =>
                        'Passionate about creating functional, beautiful interiors that enhance well-being. Specializes in hospitality and residential design.',
                    'image' => 'resources/images/home/home-banner-3.jpg',
                    'credentials' => ['Interior Design Diploma', '2023 Design Award Winner'],
                ],
                [
                    'name' => 'Dika Pratama',
                    'role' => 'Urban Planner',
                    'bio' =>
                        'Focuses on sustainable city strategies and public space activation. Believes great cities are built from the ground up — literally and socially.',
                    'image' => 'resources/images/home/home-banner-4.jpg',
                    'credentials' => ['MSc Urban Planning', 'Community Engagement Specialist'],
                ],
                [
                    'name' => 'Dika Pratama',
                    'role' => 'Urban Planner',
                    'bio' =>
                        'Focuses on sustainable city strategies and public space activation. Believes great cities are built from the ground up — literally and socially.',
                    'image' => 'resources/images/home/home-banner-5.jpg',
                    'credentials' => ['MSc Urban Planning', 'Community Engagement Specialist'],
                ],
                [
                    'name' => 'Dika Pratama',
                    'role' => 'Urban Planner',
                    'bio' =>
                        'Focuses on sustainable city strategies and public space activation. Believes great cities are built from the ground up — literally and socially.',
                    'image' => 'resources/images/home/home-banner-6.jpg',
                    'credentials' => ['MSc Urban Planning', 'Community Engagement Specialist'],
                ],
                [
                    'name' => 'Dika Pratama',
                    'role' => 'Urban Planner',
                    'bio' =>
                        'Focuses on sustainable city strategies and public space activation. Believes great cities are built from the ground up — literally and socially.',
                    'image' => 'resources/images/home/home-banner-7.jpg',
                    'credentials' => ['MSc Urban Planning', 'Community Engagement Specialist'],
                ],
                [
                    'name' => 'Dika Pratama',
                    'role' => 'Urban Planner',
                    'bio' =>
                        'Focuses on sustainable city strategies and public space activation. Believes great cities are built from the ground up — literally and socially.',
                    'image' => 'resources/images/home/home-banner-8.jpg',
                    'credentials' => ['MSc Urban Planning', 'Community Engagement Specialist'],
                ],
                [
                    'name' => 'Dika Pratama',
                    'role' => 'Urban Planner',
                    'bio' =>
                        'Focuses on sustainable city strategies and public space activation. Believes great cities are built from the ground up — literally and socially.',
                    'image' => 'resources/images/home/home-banner-9.jpg',
                    'credentials' => ['MSc Urban Planning', 'Community Engagement Specialist'],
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
                            {{-- PERUBAHAN: Vite::asset() --}}
                            <img src="{{ Vite::asset($member['image']) }}" alt="{{ $member['name'] }}"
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
                            {{-- PERUBAHAN: Vite::asset() --}}
                            <img src="{{ Vite::asset($member['image']) }}" alt="{{ $member['name'] }}"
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
    </section>

    <section id="section-7" class="relative text-white py-10 px-10 lg:px-20 md:h-screen flex flex-col justify-center"
        style="background-image: url({{ Vite::asset('resources/images/home/home-banner-7.jpg') }})" data-hamburger-color="white">
        <div class="absolute inset-0 bg-black opacity-60"></div>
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
    <dialog id="teamModal" class="p-0 shadow-xl phone:left-50 sm:left-85 top-120 md:left-110">
        <div class="relative">
            <img id="modalImage" src="" alt="" class="w-full h-56 object-cover">
            <button id="closeModal"
                class="absolute top-3 right-3 text-white w-10 h-10 outline-none flex items-center justify-center transition-colors">
                ✕
            </button>
        </div>
        <div class="p-6">
            <h3 id="modalName" class="text-xl font-bold"></h3>
            <p id="modalRole" class="text-gray-600 mb-3"></p>
            <p id="modalBio" class="text-gray-800 mb-4 leading-relaxed"></p>
            <div id="modalCredentials" class="flex flex-wrap gap-2"></div>
        </div>
    </dialog>
@endsection