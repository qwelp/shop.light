<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
/**
 * Блок "Выгодно в комплекте" (bundles slider)
 * Горизонтальный слайдер с карточками комплектов товаров
 */

// Тестовые данные комплектов (в реальном проекте - из БД)
$arBundles = [
    [
        'ID' => 1,
        'NAME' => 'Смарт-часы Apple Watch Series 9',
        'LINK' => '/catalog/smartwatch/apple-watch-series-9/',
        'IMAGE' => '/tmp/images/clocks.jpg',
        'PRICE' => 15399,
        'OLD_PRICE' => null,
        'LABEL' => 'Выгодно в комплекте',
    ],
    [
        'ID' => 2,
        'NAME' => 'MacBook Air 13" M2',
        'LINK' => '/catalog/notebooks/macbook-air-m2/',
        'IMAGE' => '/tmp/images/nout.jpg',
        'PRICE' => 44999,
        'OLD_PRICE' => null,
        'LABEL' => 'Выгодно в комплекте',
    ],
    [
        'ID' => 3,
        'NAME' => 'iPhone 15 Pro 256GB',
        'LINK' => '/catalog/phones/iphone-15-pro/',
        'IMAGE' => '/tmp/images/proc.jpg',
        'PRICE' => 33499,
        'OLD_PRICE' => null,
        'LABEL' => 'Выгодно в комплекте',
    ],
    [
        'ID' => 4,
        'NAME' => 'iPad Pro 11" M2',
        'LINK' => '/catalog/tablets/ipad-pro-11/',
        'IMAGE' => '/tmp/images/st.png',
        'PRICE' => 39999,
        'OLD_PRICE' => 46999,
        'LABEL' => 'Еще 3 дня скидка',
    ],
    [
        'ID' => 5,
        'NAME' => 'Apple Studio Display 27"',
        'LINK' => '/catalog/monitors/apple-studio-display/',
        'IMAGE' => 'https://store.storeimages.cdn-apple.com/4982/as-images.apple.com/is/studio-display-gallery-1-202203?wid=200&hei=200&fmt=png-alpha',
        'PRICE' => 15999,
        'OLD_PRICE' => null,
        'LABEL' => 'Еще 3 дня скидка',
    ],
    [
        'ID' => 6,
        'NAME' => 'Mac Mini M2 Pro',
        'LINK' => '/catalog/computers/mac-mini-m2/',
        'IMAGE' => 'https://store.storeimages.cdn-apple.com/4982/as-images.apple.com/is/mac-mini-hero-202301?wid=200&hei=200&fmt=png-alpha',
        'PRICE' => 62999,
        'OLD_PRICE' => 69999,
        'LABEL' => 'Хит продаж',
    ],
    [
        'ID' => 7,
        'NAME' => 'AirPods Pro 2',
        'LINK' => '/catalog/audio/airpods-pro-2/',
        'IMAGE' => 'https://store.storeimages.cdn-apple.com/4982/as-images.apple.com/is/MQD83?wid=200&hei=200&fmt=png-alpha',
        'PRICE' => 18499,
        'OLD_PRICE' => null,
        'LABEL' => 'Выгодно в комплекте',
    ],
    [
        'ID' => 8,
        'NAME' => 'Magic Keyboard с Touch ID',
        'LINK' => '/catalog/keyboards/magic-keyboard/',
        'IMAGE' => 'https://store.storeimages.cdn-apple.com/4982/as-images.apple.com/is/MK2C3?wid=200&hei=200&fmt=png-alpha',
        'PRICE' => 12990,
        'OLD_PRICE' => 14990,
        'LABEL' => 'Скидка 13%',
    ],
    [
        'ID' => 9,
        'NAME' => 'AirPods Max Silver',
        'LINK' => '/catalog/headphones/airpods-max/',
        'IMAGE' => 'https://store.storeimages.cdn-apple.com/4982/as-images.apple.com/is/airpods-max-select-silver-202011?wid=200&hei=200&fmt=png-alpha',
        'PRICE' => 29999,
        'OLD_PRICE' => 34999,
        'LABEL' => 'Выгодно в комплекте',
    ],
    [
        'ID' => 10,
        'NAME' => 'HomePod mini Orange',
        'LINK' => '/catalog/audio/homepod-mini/',
        'IMAGE' => 'https://store.storeimages.cdn-apple.com/4982/as-images.apple.com/is/homepod-mini-select-orange-202110?wid=200&hei=200&fmt=png-alpha',
        'PRICE' => 15499,
        'OLD_PRICE' => null,
        'LABEL' => 'Новинка',
    ],
];

// Форматирование цены (проверка на существование функции для избежания конфликтов)
if (!function_exists('formatBundlesSliderPrice')) {
    function formatBundlesSliderPrice($price) {
        return number_format($price, 0, '', ' ') . ' ₽';
    }
}
?>

<!-- ВЫГОДНО В КОМПЛЕКТЕ -->
<section class="bundles-slider">
    <div class="bundles-slider__wrapper">
        <!-- Swiper -->
        <div class="swiper bundles-slider__container">
            <div class="swiper-wrapper">
                <?php foreach ($arBundles as $arBundle): ?>
                    <div class="swiper-slide">
                        <a href="<?= htmlspecialchars($arBundle['LINK']) ?>" class="bundles-slider__card">
                            <div class="bundles-slider__content">
                                <div class="bundles-slider__badge"><?= htmlspecialchars($arBundle['LABEL']) ?></div>
                                <div class="bundles-slider__title"><?= htmlspecialchars($arBundle['NAME']) ?></div>
                                <div class="bundles-slider__price-row">
                                    <span class="bundles-slider__price"><?= formatBundlesSliderPrice($arBundle['PRICE']) ?></span>
                                    <?php if (!empty($arBundle['OLD_PRICE'])): ?>
                                        <span class="bundles-slider__price bundles-slider__price--old"><?= formatBundlesSliderPrice($arBundle['OLD_PRICE']) ?></span>
                                    <?php endif; ?>
                                </div>
                                <span class="bundles-slider__btn">Подробнее</span>
                            </div>
                            <div class="bundles-slider__image">
                                <img src="<?= htmlspecialchars($arBundle['IMAGE']) ?>" alt="<?= htmlspecialchars($arBundle['NAME']) ?>" loading="lazy">
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Стрелки навигации -->
        <button class="slider-arrow slider-arrow--outside slider-arrow--prev bundles-slider__arrow bundles-slider__arrow--prev" aria-label="Назад">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
        </button>
        <button class="slider-arrow slider-arrow--outside slider-arrow--next bundles-slider__arrow bundles-slider__arrow--next" aria-label="Вперёд">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </button>
    </div>
</section>
