@extends('layouts.app')

@section('main_content')
    {{-- SECTION 1: MAIN BANNER --}}
    <section class="overflow-x-hidden" id="section-1">
        <div class="relative overflow-hidden" data-hamburger-color="white">
            <a href="#">
                <img src="{{ Vite::asset('resources/images/home/home-main-banner.jpg') }}" alt=""
                    class="w-full h-full aspect-auto object-cover transform transition-transform animate-zoom-in absolute inset-0 -z-10">
                <div class="w-full h-200 flex flex-col justify-center text-center items-center px-4 sm:px-6 md:px-10">
                    <div class="heading-main-banner transform transition-transform animate-zoom-out gap-2">
                        <h1 class="text-4xl sm:text-5xl md:text-6xl uppercase text-white font-normal tracking-normal text-shadow-[2px_2px_4px_rgba(0,0,0,0.5)]">
                            DESIGN FOR A</h1>
                        <h1 class="text-4xl sm:text-5xl md:text-6xl uppercase text-white font-normal tracking-normal text-shadow-[2px_2px_4px_rgba(0,0,0,0.5)]">
                            CHANGING THE WORLD</h1>
                    </div>
                    <div class="group text-center my-6 animate-fade-in opacity-0 tracking-widest">
                        <a href="#" class="px-4 py-2 font-medium bg-black/70 bg-opacity-75 backdrop-blur-sm hover:bg-white/80 bg-white-80 text-white group-hover:text-black transition-all">
                            GET IN TOUCH
                        </a>
                    </div>
                </div>
            </a>
        </div>
    </section>

    {{-- SECTION 2: WHO WE ARE --}}
    <section id="section-2" class="py-15 px-6 bg-white font-sans" data-hamburger-color="black">
        <div class="text-center mb-16 flex flex-col items-center" data-aos="zoom-in">
            <h2 class="text-4xl sm:text-5xl font-bold mb-2 sm:mb-4 font-sans">WHO WE ARE</h2>
            <p class=" sm:w-150 md:w-200 pt-5 text-center">We are a collaborative studio of architects, designers, and urban thinkers based in Jakarta.</p>
        </div>

        <div class="max-w-6xl mx-auto items-center mb-24 font-inter">
            @php
                $swiperContent = [
                    [
                        'image' => 'resources/images/home/home-banner-9.jpg',
                        'headline' => 'Design with purpose, built for people',
                        'description' => 'We believe architecture shapes lives. Since 2010, we’ve created spaces that inspire, connect, and endure.',
                    ],
                    [
                        'image' => 'resources/images/home/home-banner-10.jpg',
                        'headline' => 'Based in Jakarta, Shaping Southeast Asia',
                        'description' => 'A collective of architects, designers, and urban thinkers based in Jakarta.',
                    ],
                    [
                        'image' => 'resources/images/home/home-banner-7.jpg',
                        'headline' => 'Where Local Meets Global Design.',
                        'description' => 'We blend local context with global innovation to create sustainable spaces.',
                    ],
                ];
            @endphp
            <div class="swiper-container two">
                <div class="swiper-wrapper">
                    @foreach ($swiperContent as $imgContent)
                        <div class="swiper-slide">
                            <div class="slider-image h-full relative">
                                <img src="{{ Vite::asset($imgContent['image']) }}" alt="" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-linear-to-t from-black/60 to-transparent"></div>
                                <div class="absolute inset-0 flex justify-center items-center sm:items-end p-6">
                                    <div class="text-white text-center sm:text-left text-shadow-lg/70 w-50 sm:w-full">
                                        <h3 class="text-lg sm:text-2xl font-bold">{{ $imgContent['headline'] }}</h3>
                                        <p class="text-sm opacity-90 hidden sm:block text-gray-300">{{ $imgContent['description'] }}</p>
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
                            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/><path d="M9 11h4m-2-2v4"/></svg>',
                            'title' => 'Research-Driven',
                            'desc' => 'Every project begins with deep context analysis—cultural, environmental, and social.',
                        ],
                        [
                            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2v2"/><path d="M12 17a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/></svg>',
                            'title' => 'Sustainable by Default',
                            'desc' => 'We prioritize low-carbon materials, passive design, and long-term adaptability.',
                        ],
                        [
                            'icon' => '<svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2"/><circle cx="9" cy="9" r="2"/></svg>',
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
                <div class="max-w-4xl mx-auto grid grid-cols-1 phone:grid-cols-2 md:grid-cols-2 md:grid-rows-2 gap-2 h-full">
                    <div class="col-span-2 cursor-pointer flex flex-col md:justify-end">
                        <a href="#" data-aos="fade-down">
                            <div class="relative overflow-hidden aspect-2/1">
                                <img src="{{ Vite::asset('resources/images/home/home-banner-6.jpg') }}" alt="" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-linear-to-t from-black/60 to-transparent"></div>
                                <div class="absolute inset-0 flex items-end justify-end p-6">
                                    <div class="text-white text-shadow-lg/70">
                                        <h3 class="text-2xl font-bold">47</h3>
                                        <p class="text-sm opacity-90 text-gray-300">Countries</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div>
                        <a href="#" class="group">
                            <div class="relative overflow-hidden aspect-5/5">
                                <img src="{{ Vite::asset('resources/images/home/home-banner-4.jpg') }}" alt="" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-linear-to-t from-black/60 to-transparent"></div>
                                <div class="absolute inset-0 flex items-end justify-end p-6">
                                    <div class="text-white text-shadow-lg/70">
                                        <h3 class="text-2xl font-bold">120+</h3>
                                        <p class="text-sm opacity-90 text-gray-300">Projects</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div>
                        <a href="#" class="group">
                            <div class="relative overflow-hidden aspect-5/5">
                                <img src="{{ Vite::asset('resources/images/home/home-banner-5.jpg') }}" alt="" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-linear-to-t from-black/60 to-transparent"></div>
                                <div class="absolute inset-0 flex items-end justify-end p-6">
                                    <div class="text-white text-shadow-lg/70">
                                        <h3 class="text-2xl font-bold">14</h3>
                                        <p class="text-sm opacity-90 text-gray-300">Awards</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION 3: SELECTED WORKS --}}
    <section id="section-3" class="py-20 px-6 relative" data-hamburger-color="white"
        style="background-image: url({{ Vite::asset('resources/images/home/home-banner-2.jpg') }})">
        <div class="absolute inset-0 bg-black opacity-60"></div>
        <div class="max-w-6xl mx-auto brightness-100 z-10 relative">
            <h2 class="text-5xl text-white font-medium text-center mb-20">Selected Works</h2>
            @php
                $portfolioItems = [
                    ['image' => 'resources/images/home/home-main-banner.jpg', 'title' => 'Villa Oasis', 'category' => 'Residential'],
                    ['image' => 'resources/images/home/home-banner-4.jpg', 'title' => 'Urban Hub Jakarta', 'category' => 'Urbanism'],
                    ['image' => 'resources/images/home/home-banner-5.jpg', 'title' => 'Green Office Tower', 'category' => 'Commercial'],
                    ['image' => 'resources/images/home/home-banner-6.jpg', 'title' => 'Co-Working Space', 'category' => 'Interior'],
                    ['image' => 'resources/images/home/home-banner-7.jpg', 'title' => 'Cultural Pavilion', 'category' => 'Public'],
                    ['image' => 'resources/images/home/home-banner-8.jpg', 'title' => 'Mountain Retreat', 'category' => 'Residential'],
                ];
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($portfolioItems as $item)
                    <a href="#" class="group block">
                        <div class="relative overflow-hidden aspect-2/1">
                            <img src="{{ Vite::asset($item['image']) }}" alt="{{ $item['title'] }}"
                                class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                            <div class="absolute inset-0 flex items-end p-6 opacity-0 group-hover:opacity-100 transition-all">
                                <div class="text-white">
                                    <h3 class="text-xl font-medium">{{ $item['title'] }}</h3>
                                    <p class="text-sm opacity-90">{{ $item['category'] }}</p>
                                </div>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="text-center mt-15 flex justify-center">
                <a href="#" class="px-4 flex gap-2 items-center py-2 bg-black/70 backdrop-blur-sm text-white hover:bg-white/80 hover:text-black transition-all">
                    <h1>VIEW ALL PROJECTS</h1>
                    <img src="{{ Vite::asset('resources/images/icon/arrow-right-light.svg') }}" alt="" class="w-4 sm:w-6">
                </a>
            </div>
        </div>
    </section>

    {{-- SECTION 4: WHAT WE DO --}}
    <section id="section-4" class="py-30 px-6 bg-gray-50" data-hamburger-color="black">
        <h2 class="text-5xl text-center font-medium mb-35">What We Do</h2>
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold mb-6">Our Full-Service Approach</h2>
                <ul class="space-y-4">
                    <li class="flex flex-col mb-6" data-aos="zoom-in">
                        <strong>Concept Design</strong>
                        <p class="text-gray-600">We begin with deep listening and research...</p>
                    </li>
                    {{-- Tambahkan list lainnya di sini --}}
                </ul>
            </div>
            <div data-aos="zoom-in-up">
                <div class="grid grid-cols-2 grid-rows-2 gap-4">
                    @php
                        $gridImages = ['home-banner-8.jpg', 'home-banner-9.jpg', 'home-banner-10.jpg', 'home-banner-11.jpg'];
                        $labels = ['Concept Design', 'Technical Dev', 'Construction', 'Evaluation'];
                    @endphp
                    @foreach ($gridImages as $img)
                        <div class="relative overflow-hidden aspect-square group">
                            <img src="{{ Vite::asset('resources/images/home/' . $img) }}" class="w-full h-full object-cover transition-transform duration-500 hover:scale-105">
                            <div class="absolute top-3 left-3 bg-white/90 text-black text-xs px-2 py-1 rounded">
                                {{ $labels[$loop->index] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- SECTION PROFILE --}}
    <section id="section-5" class="py-30 px-6 bg-white relative" style="background-image: url({{ Vite::asset('resources/images/home/home-banner-11.jpg') }})" data-hamburger-color="white">
        <div class="absolute inset-0 bg-black opacity-60"></div>
        <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-12 items-center relative z-10">
            <img src="{{ Vite::asset('resources/images/home/home-banner-11.jpg') }}" alt="Founder" class="shadow-xl w-full aspect-square object-cover">
            <div class="text-white">
                <h2 class="text-3xl font-bold mb-4">Ikhwan Fathur Razi Ramdani</h2>
                <p class="text-gray-200 mb-2">Lead Architect & Founder</p>
                <a href="/about" class="inline-flex items-center text-white border-b border-white hover:opacity-70">Read Full Story →</a>
            </div>
        </div>
    </section>

    {{-- SECTION TEAM --}}
    <section id="section-6" class="py-30 px-6 bg-white" data-hamburger-color="black">
        @php
            $team = [
                [
                    'name' => 'Ikhwan Fathur Razi Ramdani',
                    'role' => 'Lead Architect & Founder',
                    'image' => 'resources/images/home/home-banner-2.jpg',
                    'bio' => '8 years of experience across Southeast Asia...',
                    'credentials' => ['Garuda Certified', 'SMK Plus YSB Alumnus']
                ],
                [
                    'name' => 'Rina Wulandari',
                    'role' => 'Senior Interior Designer',
                    'image' => 'resources/images/home/home-banner-3.jpg',
                    'bio' => 'Passionate about creating functional interiors...',
                    'credentials' => ['Interior Design Diploma']
                ],
                // ... tambahkan member lainnya
            ];
        @endphp
        <div class="max-w-6xl mx-auto">
            <h2 class="text-4xl font-medium text-center mb-16">Our Design Team</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach ($team as $index => $member)
                    <div class="group cursor-pointer team-card" data-member-index="{{ $index }}">
                        <div class="relative overflow-hidden aspect-square">
                            <img src="{{ Vite::asset($member['image']) }}" alt="{{ $member['name'] }}"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-black/0 group-hover:bg-black/40 transition-opacity flex items-end p-4">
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

    {{-- SECTION CONTACT --}}
    <section id="section-7" class="relative text-white py-20 px-10 flex flex-col justify-center"
        style="background-image: url({{ Vite::asset('resources/images/home/home-banner-7.jpg') }})">
        <div class="absolute inset-0 bg-black opacity-60"></div>
        <div class="max-w-6xl mx-auto relative z-10 grid md:grid-cols-2 gap-12">
            <div>
                <h2 class="text-4xl font-medium mb-4">Let’s Build Something Remarkable</h2>
                <div class="space-y-4">
                    <p>hello@yourstudio.com</p>
                    <p>+62 838-9630-0585</p>
                </div>
            </div>
            <form action="#" class="space-y-4">
                <input type="text" placeholder="Name" class="w-full px-4 py-2 text-black focus:outline-none">
                <input type="email" placeholder="Email" class="w-full px-4 py-2 text-black focus:outline-none">
                <textarea placeholder="Message" rows="4" class="w-full px-4 py-2 text-black focus:outline-none"></textarea>
                <button class="w-full bg-black text-white py-3 hover:bg-gray-800 transition-colors">Send Message</button>
            </form>
        </div>
    </section>
@endsection