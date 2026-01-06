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

// SECTION INDICATORS
document.addEventListener('DOMContentLoaded', function () {
    const sections = [];
    const indicators = [];
    const btnIndicator = [];

    for (let i = 1; i <= 7; i++) {
        const section = document.getElementById(`section-${i}`);
        const indicator = document.getElementById(`indicator-${i}`);
        const indicatorsBtn = document.getElementById(`indicator-btn-${i}`);
        if (section && indicator && indicatorsBtn) {
            sections.push(section);
            indicators.push(indicator);
            btnIndicator.push(indicatorsBtn);
        }
    }

    function updateActiveIndicator() {
        const scrollTop = window.scrollY + 100;
        let activeIndex = 0;

        for (let i = 0; i < sections.length; i++) {
            const sectionTop = sections[i].offsetTop;
            const sectionHeight = sections[i].offsetHeight;

            if (
                scrollTop >= sectionTop &&
                scrollTop < sectionTop + sectionHeight
            ) {
                activeIndex = i;
                break;
            }
        }

        btnIndicator.forEach((btn) => {
            btn.classList.remove('bg-white', 'border-black');
            btn.classList.add('border-gray-500');
        });

        const activeBtn = btnIndicator[activeIndex];
        activeBtn.classList.add('bg-white', 'border-black');
        activeBtn.classList.remove('border-gray-500');
    }

    indicators.forEach((indicator, index) => {
        indicator.addEventListener('click', function () {
            const targetSection = sections[index];
            if (targetSection) {
                window.scrollTo({
                    top: targetSection.offsetTop,
                    behavior: 'smooth',
                });
            }
        });
    });

    window.addEventListener('scroll', updateActiveIndicator);

    updateActiveIndicator();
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
