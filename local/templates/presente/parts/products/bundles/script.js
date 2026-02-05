/**
 * Выгодно в комплекте - инициализация Swiper
 */
document.addEventListener('DOMContentLoaded', function() {
    const bundlesContainer = document.querySelector('.bundles-slider__container');

    if (bundlesContainer && typeof Swiper !== 'undefined') {
        new Swiper('.bundles-slider__container', {
            slidesPerView: 1.2,
            spaceBetween: 12,
            navigation: {
                prevEl: '.bundles-slider__arrow--prev',
                nextEl: '.bundles-slider__arrow--next',
            },
            breakpoints: {
                480: {
                    slidesPerView: 2,
                    spaceBetween: 12,
                },
                768: {
                    slidesPerView: 3,
                    spaceBetween: 16,
                },
                1024: {
                    slidesPerView: 4,
                    spaceBetween: 16,
                },
                1280: {
                    slidesPerView: 5,
                    spaceBetween: 16,
                },
            },
        });
    }
});
