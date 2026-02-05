document.addEventListener('DOMContentLoaded', function() {
    // Переключение темы
    const themeToggle = document.getElementById('theme-toggle');
    const html = document.documentElement;

    // Проверяем сохранённую тему
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme) {
        html.setAttribute('data-theme', savedTheme);
    }

    if (themeToggle) {
        themeToggle.addEventListener('click', function() {
            const currentTheme = html.getAttribute('data-theme');
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

            let newTheme;
            if (currentTheme === 'dark') {
                newTheme = 'light';
            } else if (currentTheme === 'light') {
                newTheme = 'dark';
            } else {
                // Если тема не задана, переключаем от системной
                newTheme = prefersDark ? 'light' : 'dark';
            }

            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
        });
    }
    // Фильтры (мобильный сайдбар)
    const sidebar = document.querySelector('.sidebar');
    const filterToggle = document.querySelector('.mobile-filter-btn');
    const sidebarClose = document.querySelector('.sidebar__close-btn');

    if (filterToggle && sidebar) {
        filterToggle.addEventListener('click', function() {
            sidebar.classList.add('sidebar--active');
            document.body.style.overflow = 'hidden';
        });
    }

    if (sidebarClose && sidebar) {
        sidebarClose.addEventListener('click', function() {
            sidebar.classList.remove('sidebar--active');
            document.body.style.overflow = '';
        });
    }

    // Сортировка Dropdown
    const sortTrigger = document.querySelector('.sort-dropdown__trigger');
    const sortDropdown = document.querySelector('.sort-dropdown__list');

    if (sortTrigger && sortDropdown) {
        sortTrigger.addEventListener('click', function(e) {
            e.stopPropagation();
            sortDropdown.classList.toggle('sort-dropdown__list--active');
        });

        document.addEventListener('click', function(e) {
            if (!sortTrigger.contains(e.target)) {
                sortDropdown.classList.remove('sort-dropdown__list--active');
            }
        });

        // Выбор опции сортировки
        sortDropdown.querySelectorAll('.sort-dropdown__item').forEach(function(item) {
            item.addEventListener('click', function() {
                sortTrigger.innerHTML = item.textContent + ' <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>';
                sortDropdown.querySelectorAll('.sort-dropdown__item').forEach(function(l) {
                    l.classList.remove('sort-dropdown__item--selected');
                });
                item.classList.add('sort-dropdown__item--selected');
                sortDropdown.classList.remove('sort-dropdown__list--active');
            });
        });
    }

    // Аккордеон футера (мобильная версия)
    document.querySelectorAll('.footer-column__title').forEach(function(header) {
        header.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                header.parentElement.classList.toggle('footer__column--active');
            }
        });
    });

    // Чекбоксы фильтров
    document.querySelectorAll('.filter-list__item').forEach(function(item) {
        item.addEventListener('click', function() {
            const checkbox = item.querySelector('.checkbox');
            if (checkbox) {
                checkbox.classList.toggle('checkbox--checked');
            }
        });
    });

    // Удаление тегов фильтров
    document.querySelectorAll('.filter-tags__remove').forEach(function(btn) {
        btn.addEventListener('click', function() {
            btn.closest('.filter-tags__item').remove();
        });
    });

    // Бургер-меню
    const burgerBtn = document.querySelector('.burger');
    if (burgerBtn) {
        burgerBtn.addEventListener('click', function() {
            if (sidebar) {
                sidebar.classList.add('sidebar--active');
                document.body.style.overflow = 'hidden';
            }
        });
    }

    // Мобильный поиск
    const mobileSearchTrigger = document.querySelector('.user-actions__mobile-search');
    const searchWrapper = document.querySelector('.search');
    if (mobileSearchTrigger && searchWrapper) {
        mobileSearchTrigger.addEventListener('click', function() {
            searchWrapper.classList.toggle('search--mobile-active');
        });
    }

});
