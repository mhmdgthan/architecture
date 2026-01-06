document.addEventListener('DOMContentLoaded', function () {
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    const header = document.querySelector('header');
    const closeIcon = document.querySelectorAll('hamburger-line');

    let isMenuOpen = false;

    mobileMenuButton.addEventListener('click', function () {
        isMenuOpen = !isMenuOpen;

        if (!isMenuOpen) {
            mobileMenu.classList.remove('hidden');
            mobileMenu.classList.add('block');
            mobileMenuButton.setAttribute('aria-expanded', 'true');
            header.classList.remove('h-screen', 'bg-white');
        } else {
            header.classList.add('h-screen', 'bg-white');
            mobileMenu.classList.remove('block');
            mobileMenu.classList.add('hidden');
            mobileMenuButton.setAttribute('aria-expanded', 'false');
        }
    });

    document.addEventListener('click', function (e) {
        if (
            isMenuOpen &&
            !mobileMenuButton.contains(e.target) &&
            !mobileMenu.contains(e.target)
        ) {
            isMenuOpen = false;
            mobileMenu.classList.add('hidden');
            mobileMenu.classList.remove('block');
            hamburgerIcon.classList.remove('hidden');
            closeIcon.classList.add('hidden');
            mobileMenuButton.setAttribute('aria-expanded', 'false');
            html.classList.remove('overflow-hidden');
        }
    });
});

// HAMBURGER ANIMATION
document.addEventListener('DOMContentLoaded', function () {
    const menuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');

    menuButton.addEventListener('click', function () {
        menuButton.classList.toggle('active');

        const isExpanded = menuButton.getAttribute('aria-expanded') === 'true';
        menuButton.setAttribute('aria-expanded', !isExpanded);

        if (mobileMenu) {
            mobileMenu.classList.toggle('hidden');
        }
    });
});

// CHANGE COLOR HEADER EVERYTIME SCROLL INTO NEW SECTION
document.addEventListener('DOMContentLoaded', function () {
    const hamburgerLines = document.querySelectorAll('.hamburger-line');
    const scrollIndicator = document.querySelectorAll('.scroll-indicator');
    const colorZones = document.querySelectorAll('[data-hamburger-color]');
    const mobileMenuButton = document.getElementById('mobile-menu-button');

    if (!hamburgerLines.length || !colorZones.length) {
        console.warn('Hamburger lines or color zones not found');
        return;
    }

    let isMenuOpen = false;
    let activeZone = colorZones[0];
    let observer = null;

    const initialColor = colorZones[0]?.dataset.hamburgerColor || 'white';
    hamburgerLines.forEach((line) => {
        line.classList.remove('!bg-white', '!bg-black');
        line.classList.add(`!bg-${initialColor}`);
    });

    function createObserver() {
        return new IntersectionObserver(
            (entries) => {
                if (isMenuOpen) return; //

                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        activeZone = entry.target;
                    }
                });

                const color = activeZone.dataset.hamburgerColor || 'white';
                hamburgerLines.forEach((line) => {
                    line.classList.remove('!bg-white', '!bg-black');
                    line.classList.add(`!bg-${color}`);
                });
            },
            {
                threshold: [0],
                rootMargin: '-50% 0px -50% 0px',
            },
        );
    }

    observer = createObserver();
    colorZones.forEach((zone) => observer.observe(zone));

    if (mobileMenuButton) {
        mobileMenuButton.addEventListener('click', function () {
            isMenuOpen = !isMenuOpen;

            if (isMenuOpen) {
                hamburgerLines.forEach((line) => {
                    line.classList.remove('!bg-white', '!bg-black');
                    line.classList.add('!bg-black');
                });
            } else {
                const color = activeZone.dataset.hamburgerColor || 'white';
                hamburgerLines.forEach((line) => {
                    line.classList.remove('!bg-white', '!bg-black');
                    line.classList.add(`!bg-${color}`);
                });
            }
        });
    }

    // INITIAL COLOR
    const firstZone = colorZones[0];
    if (firstZone) {
        const color = firstZone.dataset.hamburgerColor || 'white';
        hamburgerLines.forEach((line) => {
            line.classList.add(`!bg-${color}`);
        });
    }
});
