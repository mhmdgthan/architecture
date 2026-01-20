document.addEventListener('DOMContentLoaded', function () {
    const glide = new Glide('#myGlide', {
        type: 'carousel',
        perView: 1,
        gap: 0,
        autoplay: 5000,
        hoverpause: true,
        bound: true,
        animationDuration: 600,
        animationTimingFunc: 'ease-in-out',
    });

    // Just mount without parameters when using CDN
    glide.mount();
});
