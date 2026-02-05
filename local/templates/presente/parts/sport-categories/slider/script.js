/**
 * Виды спорта - Swiper слайдер
 */
document.addEventListener('DOMContentLoaded', function() {
    const sportCategoriesEl = document.querySelector('.sport-categories__container');
    if (!sportCategoriesEl) return;

    // Инициализация Swiper
    new Swiper('.sport-categories__container', {
        slidesPerView: 'auto',
        spaceBetween: 12,
        navigation: {
            nextEl: '.sport-categories__arrow--next',
            prevEl: '.sport-categories__arrow--prev',
        },
        pagination: {
            el: '.sport-categories__pagination',
            clickable: true,
        },
        breakpoints: {
            480: {
                spaceBetween: 14,
            },
            768: {
                spaceBetween: 16,
            },
            1024: {
                spaceBetween: 20,
            },
        },
    });
});
