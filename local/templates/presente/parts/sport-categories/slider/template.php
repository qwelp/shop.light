<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
/**
 * Блок "Виды спорта" (sport categories slider)
 * Горизонтальный слайдер с карточками категорий и скидками
 */

// Тестовые данные категорий (в реальном проекте - из БД)
$arCategories = [
    [
        'ID' => 1,
        'NAME' => 'Беговые лыжи',
        'LINK' => '/sport/cross-country-ski/',
        'IMAGE' => 'https://pngimg.com/d/skiing_PNG57.png',
        'DISCOUNT' => 50,
        'BG_COLOR' => '#FEE2E2', // светло-красный
    ],
    [
        'ID' => 2,
        'NAME' => 'Коньки',
        'LINK' => '/sport/skates/',
        'IMAGE' => 'https://pngimg.com/uploads/ice_skates/ice_skates_PNG26.png',
        'DISCOUNT' => 30,
        'BG_COLOR' => '#F3E8FF', // светло-фиолетовый
    ],
    [
        'ID' => 3,
        'NAME' => 'Горные лыжи',
        'LINK' => '/sport/alpine-ski/',
        'IMAGE' => 'https://pngimg.com/uploads/skiing/skiing_PNG39.png',
        'DISCOUNT' => 50,
        'BG_COLOR' => '#DBEAFE', // светло-синий
    ],
    [
        'ID' => 4,
        'NAME' => 'Сноубординг',
        'LINK' => '/sport/snowboard/',
        'IMAGE' => 'https://pngimg.com/d/snowboard_PNG102705.png',
        'DISCOUNT' => 50,
        'BG_COLOR' => '#FCE7F3', // светло-розовый
    ],
    [
        'ID' => 5,
        'NAME' => 'Хоккей',
        'LINK' => '/sport/hockey/',
        'IMAGE' => 'https://pngimg.com/d/hockey_PNG67.png',
        'DISCOUNT' => 30,
        'BG_COLOR' => '#E0E7FF', // светло-индиго
    ],
    [
        'ID' => 6,
        'NAME' => 'Санки и снегокаты',
        'LINK' => '/sport/sleds/',
        'IMAGE' => 'https://pngimg.com/d/sled_PNG25.png',
        'DISCOUNT' => 30,
        'BG_COLOR' => '#CCFBF1', // светло-бирюзовый
    ],
    [
        'ID' => 7,
        'NAME' => 'Тренажеры и фитнес',
        'LINK' => '/sport/fitness/',
        'IMAGE' => 'https://pngimg.com/d/dumbbell_PNG16382.png',
        'DISCOUNT' => 70,
        'BG_COLOR' => '#DBEAFE', // светло-синий
    ],
    [
        'ID' => 8,
        'NAME' => 'Велосипеды',
        'LINK' => '/sport/bikes/',
        'IMAGE' => 'https://pngimg.com/d/bicycle_PNG5367.png',
        'DISCOUNT' => 40,
        'BG_COLOR' => '#FEF3C7', // светло-желтый
    ],
    [
        'ID' => 9,
        'NAME' => 'Ролики',
        'LINK' => '/sport/rollers/',
        'IMAGE' => 'https://pngimg.com/d/roller_skates_PNG16.png',
        'DISCOUNT' => 25,
        'BG_COLOR' => '#D1FAE5', // светло-зеленый
    ],
    [
        'ID' => 10,
        'NAME' => 'Самокаты',
        'LINK' => '/sport/scooters/',
        'IMAGE' => 'https://pngimg.com/d/scooter_PNG11341.png',
        'DISCOUNT' => 35,
        'BG_COLOR' => '#FED7AA', // светло-оранжевый
    ],
];
?>

<!-- ВИДЫ СПОРТА -->
<section class="sport-categories">
        <h2 class="section-title">Виды спорта</h2>

        <div class="sport-categories__wrapper">
            <!-- Swiper -->
            <div class="swiper sport-categories__container">
                <div class="swiper-wrapper">
                    <?php foreach ($arCategories as $arCategory): ?>
                        <div class="swiper-slide">
                            <a href="<?= $arCategory['LINK'] ?>" class="sport-card" style="--card-bg: <?= $arCategory['BG_COLOR'] ?>">
                                <span class="sport-card__name"><?= htmlspecialchars($arCategory['NAME']) ?></span>
                                <div class="sport-card__image">
                                    <img src="<?= $arCategory['IMAGE'] ?>" alt="<?= htmlspecialchars($arCategory['NAME']) ?>" loading="lazy">
                                </div>
                                <?php if (!empty($arCategory['DISCOUNT'])): ?>
                                    <span class="sport-card__discount">
                                        <span class="sport-card__discount-prefix">до</span>
                                        -<?= $arCategory['DISCOUNT'] ?>%
                                    </span>
                                <?php endif; ?>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Стрелки навигации -->
            <button class="slider-arrow slider-arrow--outside slider-arrow--prev sport-categories__arrow sport-categories__arrow--prev" aria-label="Назад">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
            </button>
            <button class="slider-arrow slider-arrow--outside slider-arrow--next sport-categories__arrow sport-categories__arrow--next" aria-label="Вперёд">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </button>
        </div>

        <!-- Пагинация (точки) -->
        <div class="sport-categories__pagination"></div>
</section>
