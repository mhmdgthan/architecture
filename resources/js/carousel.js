document.addEventListener('DOMContentLoaded', () => {
    new Glide('#myGlide', {
        type: 'carousel',
        perView: 1,
        gap: 0,
        autoplay: 5000,
        // Make it truly responsive
        breakpoints: {
            // Optional: if you ever show >1 slide
            768: { perView: 1 },
            1024: { perView: 1 },
        },
    }).mount();
});
