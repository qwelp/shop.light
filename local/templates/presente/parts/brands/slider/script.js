/**
 * Бренды - Swiper слайдер
 */
document.addEventListener('DOMContentLoaded', function() {
    const brandsSliderEl = document.querySelector('.brands-slider__container');
    if (!brandsSliderEl) return;

    // Инициализация Swiper
    new Swiper('.brands-slider__container', {
        slidesPerView: 'auto',
        spaceBetween: 8,
        loop: true,
        speed: 400,
        navigation: {
            nextEl: '.brands-slider__arrow--next',
            prevEl: '.brands-slider__arrow--prev',
        },
        breakpoints: {
            480: {
                spaceBetween: 12,
            },
            768: {
                spaceBetween: 16,
            },
        },
    });
});
