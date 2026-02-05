/**
 * Новости слайдер с табами - Swiper
 */
document.addEventListener('DOMContentLoaded', function() {
    const newsSliderEl = document.querySelector('.news-slider__container');
    if (!newsSliderEl) return;

    // Инициализация Swiper
    const newsSwiper = new Swiper('.news-slider__container', {
        slidesPerView: 1.5,
        spaceBetween: 16,
        navigation: {
            nextEl: '.news-slider__arrow--next',
            prevEl: '.news-slider__arrow--prev',
        },
        breakpoints: {
            480: {
                slidesPerView: 2.2,
            },
            768: {
                slidesPerView: 3,
                spaceBetween: 20,
            },
            992: {
                slidesPerView: 4,
            },
            1200: {
                slidesPerView: 5,
            },
            1400: {
                slidesPerView: 6,
            },
        },
    });

    // Табы
    const tabs = document.querySelectorAll('.news-slider__tab');
    const slides = document.querySelectorAll('.news-slider__container .swiper-slide');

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
        newsSwiper.update();
        newsSwiper.slideTo(0);
    }

    // Обработчик кликов по табам
    tabs.forEach(function(tab) {
        tab.addEventListener('click', function() {
            const category = this.getAttribute('data-category');

            // Активный таб
            tabs.forEach(function(t) {
                t.classList.remove('news-slider__tab--active');
            });
            this.classList.add('news-slider__tab--active');

            // Фильтрация слайдов
            filterByCategory(category);
        });
    });

    // Применить фильтр для активного таба при загрузке
    const activeTab = document.querySelector('.news-slider__tab--active');
    if (activeTab) {
        filterByCategory(activeTab.getAttribute('data-category'));
    }
});
