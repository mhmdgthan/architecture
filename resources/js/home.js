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
