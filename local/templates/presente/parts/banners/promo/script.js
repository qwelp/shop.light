/**
 * Hero баннер - Swiper слайдер
 */
document.addEventListener('DOMContentLoaded', function() {
    const heroSwiperEl = document.querySelector('.hero-slider__container');
    if (!heroSwiperEl) return;

    new Swiper('.hero-slider__container', {
        loop: true,
        pagination: {
            el: '.hero-slider__dots',
            clickable: true,
            bulletClass: 'hero-slider__dot',
            bulletActiveClass: 'hero-slider__dot--active',
        },
        navigation: {
            nextEl: '.hero-slider__arrow--next',
            prevEl: '.hero-slider__arrow--prev',
        },
    });
});
