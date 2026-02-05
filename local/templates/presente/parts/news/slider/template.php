<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
/**
 * Блок "Новости/Блоги/Обзоры" (news-slider)
 * Слайдер с табами и карточками новостей
 */

// Тестовые данные (в реальном проекте - из БД)
$arNews = [
    [
        'ID' => 1,
        'NAME' => 'Как не стать жертвой мошенников',
        'DETAIL_PAGE_URL' => '/news/1/',
        'IMAGE' => 'https://images.unsplash.com/photo-1563013544-824ae1b704d3?w=400&h=300&fit=crop',
        'CATEGORY' => 'Новости',
        'CATEGORY_CODE' => 'news',
    ],
    [
        'ID' => 2,
        'NAME' => 'Старт продаж! Наушники REDMI Buds 8 Lite',
        'DETAIL_PAGE_URL' => '/news/2/',
        'IMAGE' => 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=400&h=300&fit=crop',
        'CATEGORY' => 'Новости',
        'CATEGORY_CODE' => 'news',
    ],
    [
        'ID' => 3,
        'NAME' => 'Новинки! Смартфоны OPPO Reno 15 Series',
        'DETAIL_PAGE_URL' => '/news/3/',
        'IMAGE' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=400&h=300&fit=crop',
        'CATEGORY' => 'Обзоры',
        'CATEGORY_CODE' => 'reviews',
    ],
    [
        'ID' => 4,
        'NAME' => 'Старт продаж! Планшет Infinix XPAD Edge',
        'DETAIL_PAGE_URL' => '/news/4/',
        'IMAGE' => 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=400&h=300&fit=crop',
        'CATEGORY' => 'Новости',
        'CATEGORY_CODE' => 'news',
    ],
    [
        'ID' => 5,
        'NAME' => 'Новинка! Холодильник Eigen Stark R01B',
        'DETAIL_PAGE_URL' => '/news/5/',
        'IMAGE' => 'https://images.unsplash.com/photo-1571175443880-49e1d25b2bc5?w=400&h=300&fit=crop',
        'CATEGORY' => 'Обзоры',
        'CATEGORY_CODE' => 'reviews',
    ],
    [
        'ID' => 6,
        'NAME' => 'Новинка! Смартфон HONOR X8d',
        'DETAIL_PAGE_URL' => '/news/6/',
        'IMAGE' => 'https://images.unsplash.com/photo-1592899677977-9c10ca588bbd?w=400&h=300&fit=crop',
        'CATEGORY' => 'Новости',
        'CATEGORY_CODE' => 'news',
    ],
    [
        'ID' => 7,
        'NAME' => 'Лучшие гаджеты 2026 года',
        'DETAIL_PAGE_URL' => '/news/7/',
        'IMAGE' => 'https://images.unsplash.com/photo-1468495244123-6c6c332eeece?w=400&h=300&fit=crop',
        'CATEGORY' => 'Блоги',
        'CATEGORY_CODE' => 'blogs',
    ],
    [
        'ID' => 8,
        'NAME' => 'Как выбрать ноутбук для работы',
        'DETAIL_PAGE_URL' => '/news/8/',
        'IMAGE' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=400&h=300&fit=crop',
        'CATEGORY' => 'Блоги',
        'CATEGORY_CODE' => 'blogs',
    ],
    [
        'ID' => 9,
        'NAME' => 'Скидки до 50% на технику Samsung',
        'DETAIL_PAGE_URL' => '/news/9/',
        'IMAGE' => 'https://images.unsplash.com/photo-1610945415295-d9bbf067e59c?w=400&h=300&fit=crop',
        'CATEGORY' => 'Новости',
        'CATEGORY_CODE' => 'news',
    ],
    [
        'ID' => 10,
        'NAME' => 'Новые смарт-часы Xiaomi Mi Band 9',
        'DETAIL_PAGE_URL' => '/news/10/',
        'IMAGE' => 'https://images.unsplash.com/photo-1579586337278-3befd40fd17a?w=400&h=300&fit=crop',
        'CATEGORY' => 'Новости',
        'CATEGORY_CODE' => 'news',
    ],
    [
        'ID' => 11,
        'NAME' => 'Открытие нового магазина в ТЦ Мега',
        'DETAIL_PAGE_URL' => '/news/11/',
        'IMAGE' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=400&h=300&fit=crop',
        'CATEGORY' => 'Новости',
        'CATEGORY_CODE' => 'news',
    ],
    [
        'ID' => 12,
        'NAME' => 'Акция: бесплатная доставка от 5000₽',
        'DETAIL_PAGE_URL' => '/news/12/',
        'IMAGE' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=400&h=300&fit=crop',
        'CATEGORY' => 'Новости',
        'CATEGORY_CODE' => 'news',
    ],
    [
        'ID' => 13,
        'NAME' => 'Поступление игровых консолей PS5 Pro',
        'DETAIL_PAGE_URL' => '/news/13/',
        'IMAGE' => 'https://images.unsplash.com/photo-1606144042614-b2417e99c4e3?w=400&h=300&fit=crop',
        'CATEGORY' => 'Новости',
        'CATEGORY_CODE' => 'news',
    ],
    [
        'ID' => 14,
        'NAME' => 'Распродажа прошлогодних моделей',
        'DETAIL_PAGE_URL' => '/news/14/',
        'IMAGE' => 'https://images.unsplash.com/photo-1607083206869-4c7672e72a8a?w=400&h=300&fit=crop',
        'CATEGORY' => 'Новости',
        'CATEGORY_CODE' => 'news',
    ],
];

// Категории для табов (активный по умолчанию - news)
$arCategories = [
    ['CODE' => 'all', 'NAME' => 'Все'],
    ['CODE' => 'news', 'NAME' => 'Новости', 'ACTIVE' => true],
    ['CODE' => 'blogs', 'NAME' => 'Блоги'],
    ['CODE' => 'reviews', 'NAME' => 'Обзоры'],
];
?>

<?php
// Путь к карточке новости
$newsCardPath = $_SERVER['DOCUMENT_ROOT'] . SITE_TEMPLATE_PATH . '/parts/cards/news/default.php';
?>

<!-- НОВОСТИ / БЛОГИ / ОБЗОРЫ -->
<section class="news-slider">
    <!-- Табы -->
    <div class="news-slider__tabs">
        <?php foreach ($arCategories as $arCategory): ?>
            <button
                class="news-slider__tab<?= !empty($arCategory['ACTIVE']) ? ' news-slider__tab--active' : '' ?>"
                data-category="<?= $arCategory['CODE'] ?>"
            >
                <?= $arCategory['NAME'] ?>
            </button>
        <?php endforeach; ?>
    </div>

    <div class="news-slider__wrapper">
        <!-- Swiper -->
        <div class="swiper news-slider__container">
            <div class="swiper-wrapper">
                <?php foreach ($arNews as $arItem): ?>
                    <div class="swiper-slide" data-category="<?= $arItem['CATEGORY_CODE'] ?>">
                        <?php include $newsCardPath; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Стрелки навигации -->
        <button class="slider-arrow slider-arrow--outside slider-arrow--prev news-slider__arrow news-slider__arrow--prev" aria-label="Назад">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
        </button>
        <button class="slider-arrow slider-arrow--outside slider-arrow--next news-slider__arrow news-slider__arrow--next" aria-label="Вперёд">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </button>
    </div>
</section>
