// ANIMATION ON SCROLL
document.addEventListener('DOMContentLoaded', function () {
    const observerOptions = {
        threshold: 0.3,
        rootMargin: '0px',
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
            } else {
                entry.target.classList.remove('active');
                void entry.target.offsetWidth;
            }
        });
    }, observerOptions);
    const animatedSections = document.querySelectorAll('.animate-on-scroll');
    animatedSections.forEach((section) => {
        observer.observe(section);
    });
});

// COUNT ON PAGE RELOAD
document.addEventListener('DOMContentLoaded', function () {
    const counters = document.querySelectorAll('.count');
    const animatedCounters = new Set();

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const counter = entry.target;
                    const target = parseInt(counter.textContent, 10);

                    if (isNaN(target) || animatedCounters.has(counter)) return;

                    animatedCounters.add(counter);

                    let start = 0;
                    const duration = 1000; // ms
                    const startTime = performance.now();

                    function animate(currentTime) {
                        const elapsed = currentTime - startTime;
                        const progress = Math.min(elapsed / duration, 1);
                        const ease = 0.5 - 0.5 * Math.cos(progress * Math.PI);
                        start = Math.ceil(target * ease);
                        counter.textContent = start;

                        if (progress < 1) {
                            requestAnimationFrame(animate);
                        }
                    }

                    requestAnimationFrame(animate);
                    observer.unobserve(counter);
                }
            });
        },
        {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px',
        },
    );

    // Observe all counters
    counters.forEach((counter) => {
        observer.observe(counter);
    });
});

// REPLACE FADING IMAGE AUTOMATICALLY
document.addEventListener('DOMContentLoaded', function () {
    // Initialize all portfolio sliders
    const sliders = document.querySelectorAll('.portfolio-slider');

    sliders.forEach((slider, sliderIndex) => {
        const images = slider.querySelectorAll('.portfolio-image');
        let currentIndex = 0;
        const totalImages = images.length;
        const intervalTime = 5000;
        const fadeTime = 1000;

        if (totalImages <= 1) return; // Skip if only one image

        // Fade helper function
        function fadeElement(element, isVisible, duration) {
            return new Promise((resolve) => {
                const targetOpacity = isVisible ? 1 : 0;
                const currentOpacity =
                    parseFloat(getComputedStyle(element).opacity) ||
                    (isVisible ? 0 : 1);

                if (currentOpacity === targetOpacity) {
                    resolve();
                    return;
                }

                const startTime = performance.now();
                const change = targetOpacity - currentOpacity;

                function animate(currentTime) {
                    const elapsed = currentTime - startTime;
                    const progress = Math.min(elapsed / duration, 1);
                    const easeProgress =
                        progress < 0.5
                            ? 2 * progress * progress
                            : 1 - Math.pow(-2 * progress + 2, 2) / 2;

                    element.style.opacity =
                        currentOpacity + change * easeProgress;

                    if (progress < 1) {
                        requestAnimationFrame(animate);
                    } else {
                        if (!isVisible) element.style.display = 'none';
                        resolve();
                    }
                }

                if (isVisible) element.style.display = 'block';
                requestAnimationFrame(animate);
            });
        }

        async function changeImage() {
            await fadeElement(images[currentIndex], false, fadeTime);
            currentIndex = (currentIndex + 1) % totalImages;
            await fadeElement(images[currentIndex], true, fadeTime);
        }

        // Start auto-rotation for this slider
        const interval = setInterval(changeImage, intervalTime);

        // Optional: Pause on hover
        slider.addEventListener('mouseenter', () => clearInterval(interval));
        slider.addEventListener('mouseleave', () => {
            clearInterval(interval);
            setInterval(changeImage, intervalTime);
        });
    });
});
