/**
 * Категории - Swiper слайдер
 */
document.addEventListener('DOMContentLoaded', function() {
    const categoriesSliderEl = document.querySelector('.categories-slider__container');
    if (!categoriesSliderEl) return;

    // Инициализация Swiper
    new Swiper('.categories-slider__container', {
        slidesPerView: 'auto',
        spaceBetween: 12,
        navigation: {
            nextEl: '.categories-slider__arrow--next',
            prevEl: '.categories-slider__arrow--prev',
        },
        breakpoints: {
            768: {
                spaceBetween: 16,
            },
            1024: {
                spaceBetween: 20,
            },
        },
    });
});
