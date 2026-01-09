<header class="fixed w-full z-10 top-0 left-0 right-0 bg-transparent transition-all ease-in-out duration-500">
    <div class=" px-5 md:px-10">
        <nav class="z-20">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex items-center">
                    <img id="logo-navbar" src="{{ Vite::asset('resources/images/header/logo.png') }}" alt="Logo"
                        class="h-10 w-auto brightness-0 invert">
                </div>

                <!-- Hamburger Button -->
                <div class="flex items-center">
                    <button id="mobile-menu-button" type="button"
                        class="inline-flex items-center cursor-pointer justify-center p-2 focus:outline-none transition-all duration-300"
                        aria-controls="mobile-menu" aria-expanded="false">
                        <span class="sr-only">Open main menu</span>

                        <div class="hamburger-menu w-8 h-6 lg:w-10 lg:h-7 flex flex-col justify-between">
                            <span
                                class="hamburger-line w-full h-0.5 bg-white transition-all duration-300 ease-in-out"></span>
                            <span
                                class="hamburger-line w-full h-0.5 bg-white transition-all duration-300 ease-in-out"></span>
                            <span
                                class="hamburger-line w-full h-0.5 bg-white transition-all duration-300 ease-in-out"></span>
                        </div>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div class="hidden justify-center" id="mobile-menu">
                <div class="bg-opacity-95 h-130 px-4 pt-4 pb-6 space-y-10 flex flex-col justify-center items-center">
                    <div class="group relative inline-block">
                        <a href="#"
                            class="relative pb-1 text-black font-medium text-4xl transition duration-300 ">
                            Home
                            <span
                                class="absolute bottom-0 left-0 h-1 w-full origin-bottom-right scale-x-0 transform bg-black transition-transform duration-300 ease-out group-hover:origin-bottom-left group-hover:scale-x-100"></span>
                        </a>
                    </div>
                    <div class="group relative inline-block">
                        <a href="#"
                            class="relative pb-1 text-black font-medium text-4xl transition duration-300 ">
                            Portfolio
                            <span
                                class="absolute bottom-0 left-0 h-1 w-full origin-bottom-right scale-x-0 transform bg-black transition-transform duration-300 ease-out group-hover:origin-bottom-left group-hover:scale-x-100"></span>
                        </a>
                    </div>
                    <div class="group relative inline-block">
                        <a href="#"
                            class="relative pb-1 text-black font-medium text-4xl transition duration-300 ">
                            Job Scope
                            <span
                                class="absolute bottom-0 left-0 h-1 w-full origin-bottom-right scale-x-0 transform bg-black transition-transform duration-300 ease-out group-hover:origin-bottom-left group-hover:scale-x-100"></span>
                        </a>
                    </div>
                    <div class="group relative inline-block">
                        <a href="#"
                            class="relative pb-1 text-black font-medium text-4xl transition duration-300 ">
                            Profile Architect
                            <span
                                class="absolute bottom-0 left-0 h-1 w-full origin-bottom-right scale-x-0 transform bg-black transition-transform duration-300 ease-out group-hover:origin-bottom-left group-hover:scale-x-100"></span>
                        </a>
                    </div>
                    <div class="group relative inline-block">
                        <a href="#"
                            class="relative pb-1 text-black font-medium text-4xl transition duration-300 ">
                            Designer
                            <span
                                class="absolute bottom-0 left-0 h-1 w-full origin-bottom-right scale-x-0 transform bg-black transition-transform duration-300 ease-out group-hover:origin-bottom-left group-hover:scale-x-100"></span>
                        </a>
                    </div>
                    <div class="group relative inline-block">
                        <a href="#"
                            class="relative pb-1 text-black font-medium text-4xl transition duration-300 ">
                            Contact us
                            <span
                                class="absolute bottom-0 left-0 h-1 w-full origin-bottom-right scale-x-0 transform bg-black transition-transform duration-300 ease-out group-hover:origin-bottom-left group-hover:scale-x-100"></span>
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </div>
</header>

