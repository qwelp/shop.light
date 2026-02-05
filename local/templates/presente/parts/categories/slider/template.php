<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
/**
 * Блок "Категории" (categories slider)
 * Горизонтальный слайдер с иконками категорий
 */

// Тестовые данные категорий (в реальном проекте - из БД)
// Изображения с прозрачным фоном (PNG) с pngimg.com
$arCategories = [
    [
        'ID' => 1,
        'NAME' => 'Смартфоны',
        'LINK' => '/smartphones/',
        'IMAGE' => 'https://pngimg.com/d/smartphone_PNG8528.png',
    ],
    [
        'ID' => 2,
        'NAME' => 'Ноутбуки',
        'LINK' => '/laptops/',
        'IMAGE' => 'https://pngimg.com/d/laptop_PNG101764.png',
    ],
    [
        'ID' => 3,
        'NAME' => 'Телевизоры',
        'LINK' => '/tv/',
        'IMAGE' => 'https://pngimg.com/d/tv_PNG39253.png',
    ],
    [
        'ID' => 4,
        'NAME' => 'Холодильники',
        'LINK' => '/refrigerators/',
        'IMAGE' => 'https://pngimg.com/d/refrigerator_PNG9050.png',
    ],
    [
        'ID' => 5,
        'NAME' => 'Стиральные машины',
        'LINK' => '/washing-machines/',
        'IMAGE' => 'https://pngimg.com/d/washing_machine_PNG101466.png',
    ],
    [
        'ID' => 6,
        'NAME' => 'Наушники',
        'LINK' => '/headphones/',
        'IMAGE' => 'https://pngimg.com/d/headphones_PNG101980.png',
    ],
    [
        'ID' => 7,
        'NAME' => 'Планшеты',
        'LINK' => '/tablets/',
        'IMAGE' => 'https://pngimg.com/d/tablet_PNG8576.png',
    ],
    [
        'ID' => 8,
        'NAME' => 'Фотоаппараты',
        'LINK' => '/cameras/',
        'IMAGE' => 'https://pngimg.com/d/photo_camera_PNG7831.png',
    ],
    [
        'ID' => 9,
        'NAME' => 'Умные часы',
        'LINK' => '/smartwatches/',
        'IMAGE' => 'https://pngimg.com/d/watches_PNG9906.png',
    ],
    [
        'ID' => 10,
        'NAME' => 'Игровые консоли',
        'LINK' => '/gaming/',
        'IMAGE' => 'https://pngimg.com/d/sony_playstation_PNG17545.png',
    ],
    [
        'ID' => 11,
        'NAME' => 'Пылесосы',
        'LINK' => '/vacuum/',
        'IMAGE' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/0/05/Robot_vacuum_cleaner.jpg/240px-Robot_vacuum_cleaner.jpg',
    ],
    [
        'ID' => 12,
        'NAME' => 'Кофемашины',
        'LINK' => '/coffee/',
        'IMAGE' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/c/c5/Nespresso_Lattissima.jpg/180px-Nespresso_Lattissima.jpg',
    ],
];
?>

<!-- КАТЕГОРИИ -->
<section class="categories-slider">
    <div class="categories-slider__wrapper">
        <!-- Swiper -->
        <div class="swiper categories-slider__container">
            <div class="swiper-wrapper">
                <?php foreach ($arCategories as $arCategory): ?>
                    <div class="swiper-slide">
                        <a href="<?= $arCategory['LINK'] ?>" class="category-card">
                            <div class="category-card__image">
                                <img src="<?= $arCategory['IMAGE'] ?>" alt="<?= htmlspecialchars($arCategory['NAME']) ?>" loading="lazy">
                            </div>
                            <span class="category-card__name"><?= htmlspecialchars($arCategory['NAME']) ?></span>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Стрелки навигации -->
        <button class="slider-arrow slider-arrow--outside slider-arrow--prev categories-slider__arrow categories-slider__arrow--prev" aria-label="Назад">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
        </button>
        <button class="slider-arrow slider-arrow--outside slider-arrow--next categories-slider__arrow categories-slider__arrow--next" aria-label="Вперёд">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </button>
    </div>
</section>
