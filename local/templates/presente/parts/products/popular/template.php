<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
/**
 * Блок "Популярные товары" (popular)
 * Слайдер с табами и карточками товаров
 */

// Путь к карточке товара
$cardPath = $_SERVER['DOCUMENT_ROOT'] . SITE_TEMPLATE_PATH . '/parts/cards/product/default.php';

// Категории для табов (активный по умолчанию - sale)
$arCategories = [
    ['CODE' => 'popular', 'NAME' => 'Популярные'],
    ['CODE' => 'new', 'NAME' => 'Новинки'],
    ['CODE' => 'sale', 'NAME' => 'Со скидкой', 'ACTIVE' => true],
    ['CODE' => 'hits', 'NAME' => 'Хиты продаж'],
];

// Тестовые данные товаров (в реальном проекте - из БД)
$arProducts = [
    [
        'ID' => 1,
        'NAME' => 'Свитер оверсайз, мятный, принт Original',
        'DETAIL_PAGE_URL' => '/catalog/product/1/',
        'PRICE' => 1669,
        'BRAND' => 'KARACHTEX',
        'IMAGE' => 'https://images.unsplash.com/photo-1583743814966-8936f5b7be1a?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'RATING' => 5.0,
        'REVIEWS_COUNT' => 12,
        'BADGE' => 'Товар дня',
        'BADGE_TYPE' => 'new',
        'CATEGORY_CODE' => 'popular',
    ],
    [
        'ID' => 2,
        'NAME' => 'Брюки женские, Базовая коллекция, розовые',
        'DETAIL_PAGE_URL' => '/catalog/product/2/',
        'PRICE' => 2020,
        'BRAND' => 'RM SHOPPING',
        'IMAGE' => 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'RATING' => 4.8,
        'REVIEWS_COUNT' => 8,
        'BADGE' => 'Новинка',
        'BADGE_TYPE' => 'new',
        'CATEGORY_CODE' => 'new',
    ],
    [
        'ID' => 3,
        'NAME' => 'Свитер осень-зима 2026, теплый',
        'DETAIL_PAGE_URL' => '/catalog/product/3/',
        'PRICE' => 644,
        'OLD_PRICE' => 1498,
        'BRAND' => 'SKOS',
        'IMAGE' => 'https://images.unsplash.com/photo-1564257631407-4deb1f99d992?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'BADGE' => '-57%',
        'BADGE_TYPE' => 'sale',
        'CATEGORY_CODE' => 'sale',
    ],
    [
        'ID' => 4,
        'NAME' => 'Свитер MUTED из натуральной шерсти',
        'DETAIL_PAGE_URL' => '/catalog/product/4/',
        'PRICE' => 2204,
        'BRAND' => 'MUTED',
        'IMAGE' => 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'RATING' => 4.9,
        'REVIEWS_COUNT' => 24,
        'CATEGORY_CODE' => 'popular',
    ],
    [
        'ID' => 5,
        'NAME' => 'Куртка демисезонная, бежевая',
        'DETAIL_PAGE_URL' => '/catalog/product/5/',
        'PRICE' => 4500,
        'BRAND' => 'ZARA',
        'IMAGE' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'RATING' => 4.7,
        'REVIEWS_COUNT' => 56,
        'CATEGORY_CODE' => 'hits',
    ],
    [
        'ID' => 6,
        'NAME' => 'Кроссовки Air Red Limited Edition',
        'DETAIL_PAGE_URL' => '/catalog/product/6/',
        'PRICE' => 12990,
        'OLD_PRICE' => 15200,
        'BRAND' => 'NIKE',
        'IMAGE' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'RATING' => 5.0,
        'REVIEWS_COUNT' => 102,
        'BADGE' => '-15%',
        'BADGE_TYPE' => 'sale',
        'CATEGORY_CODE' => 'sale',
    ],
    [
        'ID' => 7,
        'NAME' => 'Джинсы 501 Original Fit, классика',
        'DETAIL_PAGE_URL' => '/catalog/product/7/',
        'PRICE' => 8900,
        'BRAND' => "LEVI'S",
        'IMAGE' => 'https://images.unsplash.com/photo-1434389677669-e08b4cac3105?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'RATING' => 4.6,
        'REVIEWS_COUNT' => 45,
        'CATEGORY_CODE' => 'hits',
    ],
    [
        'ID' => 8,
        'NAME' => 'Платье летнее с цветочным принтом',
        'DETAIL_PAGE_URL' => '/catalog/product/8/',
        'PRICE' => 3299,
        'BRAND' => 'H&M',
        'IMAGE' => 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'BADGE' => 'Новинка',
        'BADGE_TYPE' => 'new',
        'CATEGORY_CODE' => 'new',
    ],
    [
        'ID' => 9,
        'NAME' => 'Рубашка мужская классическая белая',
        'DETAIL_PAGE_URL' => '/catalog/product/9/',
        'PRICE' => 1890,
        'OLD_PRICE' => 2500,
        'BRAND' => 'MASSIMO DUTTI',
        'IMAGE' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'BADGE' => '-24%',
        'BADGE_TYPE' => 'sale',
        'CATEGORY_CODE' => 'sale',
    ],
    [
        'ID' => 10,
        'NAME' => 'Пальто шерстяное оверсайз',
        'DETAIL_PAGE_URL' => '/catalog/product/10/',
        'PRICE' => 15900,
        'BRAND' => 'MAX MARA',
        'IMAGE' => 'https://images.unsplash.com/photo-1544022613-e87ca75a784a?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'RATING' => 4.9,
        'REVIEWS_COUNT' => 87,
        'CATEGORY_CODE' => 'popular',
    ],
    [
        'ID' => 11,
        'NAME' => 'Футболка базовая черная',
        'DETAIL_PAGE_URL' => '/catalog/product/11/',
        'PRICE' => 799,
        'BRAND' => 'UNIQLO',
        'IMAGE' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'RATING' => 4.5,
        'REVIEWS_COUNT' => 234,
        'CATEGORY_CODE' => 'hits',
    ],
    [
        'ID' => 12,
        'NAME' => 'Кроссовки спортивные для бега',
        'DETAIL_PAGE_URL' => '/catalog/product/12/',
        'PRICE' => 8490,
        'BRAND' => 'ADIDAS',
        'IMAGE' => 'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'BADGE' => 'Новинка',
        'BADGE_TYPE' => 'new',
        'CATEGORY_CODE' => 'new',
    ],
    [
        'ID' => 13,
        'NAME' => 'Худи с капюшоном серое',
        'DETAIL_PAGE_URL' => '/catalog/product/13/',
        'PRICE' => 2990,
        'OLD_PRICE' => 4500,
        'BRAND' => 'PULL&BEAR',
        'IMAGE' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'BADGE' => '-33%',
        'BADGE_TYPE' => 'sale',
        'CATEGORY_CODE' => 'sale',
    ],
    [
        'ID' => 14,
        'NAME' => 'Сумка кожаная через плечо',
        'DETAIL_PAGE_URL' => '/catalog/product/14/',
        'PRICE' => 6790,
        'BRAND' => 'COACH',
        'IMAGE' => 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'RATING' => 4.8,
        'REVIEWS_COUNT' => 156,
        'CATEGORY_CODE' => 'popular',
    ],
    [
        'ID' => 15,
        'NAME' => 'Шорты джинсовые женские',
        'DETAIL_PAGE_URL' => '/catalog/product/15/',
        'PRICE' => 1590,
        'OLD_PRICE' => 2390,
        'BRAND' => 'BERSHKA',
        'IMAGE' => 'https://images.unsplash.com/photo-1591195853828-11db59a44f6b?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'BADGE' => '-33%',
        'BADGE_TYPE' => 'sale',
        'CATEGORY_CODE' => 'sale',
    ],
    [
        'ID' => 16,
        'NAME' => 'Блузка шелковая с бантом',
        'DETAIL_PAGE_URL' => '/catalog/product/16/',
        'PRICE' => 4290,
        'BRAND' => 'MANGO',
        'IMAGE' => 'https://images.unsplash.com/photo-1564257631407-4deb1f99d992?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'BADGE' => 'Новинка',
        'BADGE_TYPE' => 'new',
        'CATEGORY_CODE' => 'new',
    ],
    [
        'ID' => 17,
        'NAME' => 'Кеды классические белые',
        'DETAIL_PAGE_URL' => '/catalog/product/17/',
        'PRICE' => 5990,
        'BRAND' => 'CONVERSE',
        'IMAGE' => 'https://images.unsplash.com/photo-1463100099107-aa0980c362e6?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'RATING' => 4.9,
        'REVIEWS_COUNT' => 312,
        'CATEGORY_CODE' => 'hits',
    ],
    [
        'ID' => 18,
        'NAME' => 'Жилет стёганый утеплённый',
        'DETAIL_PAGE_URL' => '/catalog/product/18/',
        'PRICE' => 3490,
        'OLD_PRICE' => 4990,
        'BRAND' => 'COLUMBIA',
        'IMAGE' => 'https://images.unsplash.com/photo-1544022613-e87ca75a784a?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'BADGE' => '-30%',
        'BADGE_TYPE' => 'sale',
        'CATEGORY_CODE' => 'sale',
    ],
    [
        'ID' => 19,
        'NAME' => 'Юбка миди плиссированная',
        'DETAIL_PAGE_URL' => '/catalog/product/19/',
        'PRICE' => 2790,
        'BRAND' => 'COS',
        'IMAGE' => 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'RATING' => 4.7,
        'REVIEWS_COUNT' => 89,
        'CATEGORY_CODE' => 'popular',
    ],
    [
        'ID' => 20,
        'NAME' => 'Рюкзак городской водонепроницаемый',
        'DETAIL_PAGE_URL' => '/catalog/product/20/',
        'PRICE' => 4590,
        'BRAND' => 'THE NORTH FACE',
        'IMAGE' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'RATING' => 4.8,
        'REVIEWS_COUNT' => 178,
        'CATEGORY_CODE' => 'hits',
    ],
    [
        'ID' => 21,
        'NAME' => 'Костюм спортивный женский',
        'DETAIL_PAGE_URL' => '/catalog/product/21/',
        'PRICE' => 5490,
        'BRAND' => 'PUMA',
        'IMAGE' => 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'BADGE' => 'Новинка',
        'BADGE_TYPE' => 'new',
        'CATEGORY_CODE' => 'new',
    ],
    [
        'ID' => 22,
        'NAME' => 'Ботинки зимние на меху',
        'DETAIL_PAGE_URL' => '/catalog/product/22/',
        'PRICE' => 8990,
        'OLD_PRICE' => 12900,
        'BRAND' => 'TIMBERLAND',
        'IMAGE' => 'https://images.unsplash.com/photo-1542840410-3092f99611a3?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'BADGE' => '-30%',
        'BADGE_TYPE' => 'sale',
        'CATEGORY_CODE' => 'sale',
    ],
    [
        'ID' => 23,
        'NAME' => 'Свитшот оверсайз с принтом',
        'DETAIL_PAGE_URL' => '/catalog/product/23/',
        'PRICE' => 2490,
        'BRAND' => 'STRADIVARIUS',
        'IMAGE' => 'https://images.unsplash.com/photo-1578587018452-892bacefd3f2?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'RATING' => 4.6,
        'REVIEWS_COUNT' => 67,
        'CATEGORY_CODE' => 'popular',
    ],
    [
        'ID' => 24,
        'NAME' => 'Джоггеры спортивные мужские',
        'DETAIL_PAGE_URL' => '/catalog/product/24/',
        'PRICE' => 3290,
        'BRAND' => 'NIKE',
        'IMAGE' => 'https://images.unsplash.com/photo-1552902865-b72c031ac5ea?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'RATING' => 4.9,
        'REVIEWS_COUNT' => 445,
        'CATEGORY_CODE' => 'hits',
    ],
    [
        'ID' => 25,
        'NAME' => 'Топ спортивный для фитнеса',
        'DETAIL_PAGE_URL' => '/catalog/product/25/',
        'PRICE' => 1890,
        'BRAND' => 'REEBOK',
        'IMAGE' => 'https://images.unsplash.com/photo-1571945153237-4929e783af4a?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'BADGE' => 'Новинка',
        'BADGE_TYPE' => 'new',
        'CATEGORY_CODE' => 'new',
    ],
    [
        'ID' => 26,
        'NAME' => 'Пуховик длинный зимний',
        'DETAIL_PAGE_URL' => '/catalog/product/26/',
        'PRICE' => 14900,
        'OLD_PRICE' => 19900,
        'BRAND' => 'CANADA GOOSE',
        'IMAGE' => 'https://images.unsplash.com/photo-1539533113208-f6df8cc8b543?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'BADGE' => '-25%',
        'BADGE_TYPE' => 'sale',
        'CATEGORY_CODE' => 'sale',
    ],
    [
        'ID' => 27,
        'NAME' => 'Очки солнцезащитные авиаторы',
        'DETAIL_PAGE_URL' => '/catalog/product/27/',
        'PRICE' => 12500,
        'BRAND' => 'RAY-BAN',
        'IMAGE' => 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'RATING' => 5.0,
        'REVIEWS_COUNT' => 523,
        'CATEGORY_CODE' => 'popular',
    ],
    [
        'ID' => 28,
        'NAME' => 'Часы наручные классические',
        'DETAIL_PAGE_URL' => '/catalog/product/28/',
        'PRICE' => 18900,
        'BRAND' => 'FOSSIL',
        'IMAGE' => 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?ixlib=rb-1.2.1&auto=format&fit=crop&w=400&q=80',
        'RATING' => 4.8,
        'REVIEWS_COUNT' => 267,
        'CATEGORY_CODE' => 'hits',
    ],
];
?>

<!-- ПОПУЛЯРНЫЕ ТОВАРЫ -->
<section class="products-slider">
    <!-- Табы -->
    <div class="products-slider__tabs">
        <?php foreach ($arCategories as $arCategory): ?>
            <button
                class="products-slider__tab<?= !empty($arCategory['ACTIVE']) ? ' products-slider__tab--active' : '' ?>"
                data-category="<?= $arCategory['CODE'] ?>"
            >
                <?= $arCategory['NAME'] ?>
            </button>
        <?php endforeach; ?>
    </div>

    <div class="products-slider__wrapper">
        <!-- Swiper -->
        <div class="swiper products-slider__container">
            <div class="swiper-wrapper">
                <?php foreach ($arProducts as $arProduct): ?>
                    <div class="swiper-slide" data-category="<?= $arProduct['CATEGORY_CODE'] ?>">
                        <?php include $cardPath; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Стрелки навигации -->
        <button class="slider-arrow slider-arrow--outside slider-arrow--prev products-slider__arrow products-slider__arrow--prev" aria-label="Назад">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
        </button>
        <button class="slider-arrow slider-arrow--outside slider-arrow--next products-slider__arrow products-slider__arrow--next" aria-label="Вперёд">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </button>
    </div>
</section>
