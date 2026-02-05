/**
 * Популярные товары - Swiper слайдер с табами
 */
document.addEventListener('DOMContentLoaded', function() {
    const productsSliderEl = document.querySelector('.products-slider__container');
    if (!productsSliderEl) return;

    // Инициализация Swiper
    const productsSwiper = new Swiper('.products-slider__container', {
        slidesPerView: 2,
        spaceBetween: 20,
        navigation: {
            nextEl: '.products-slider__arrow--next',
            prevEl: '.products-slider__arrow--prev',
        },
        breakpoints: {
            480: {
                slidesPerView: 2.2,
            },
            768: {
                slidesPerView: 4,
            },
            992: {
                slidesPerView: 5,
            },
            1200: {
                slidesPerView: 6,
            },
        },
    });

    // Табы
    const tabs = document.querySelectorAll('.products-slider__tab');
    const slides = document.querySelectorAll('.products-slider__container .swiper-slide');

    // Функция фильтрации
    function filterByCategory(category) {
        slides.forEach(function(slide) {
            const slideCategory = slide.getAttribute('data-category');
            if (category === 'all' || slideCategory === category) {
                slide.style.display = '';
            } else {
                slide.style.display = 'none';
            }
        });
        productsSwiper.update();
        productsSwiper.slideTo(0);
    }

    // Обработчик кликов по табам
    tabs.forEach(function(tab) {
        tab.addEventListener('click', function() {
            const category = this.getAttribute('data-category');

            // Активный таб
            tabs.forEach(function(t) {
                t.classList.remove('products-slider__tab--active');
            });
            this.classList.add('products-slider__tab--active');

            // Фильтрация слайдов
            filterByCategory(category);
        });
    });

    // Применить фильтр для активного таба при загрузке
    const activeTab = document.querySelector('.products-slider__tab--active');
    if (activeTab) {
        filterByCategory(activeTab.getAttribute('data-category'));
    }
});
