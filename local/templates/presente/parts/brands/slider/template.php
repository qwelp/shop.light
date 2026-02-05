<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
/**
 * Блок "Бренды" (brands-slider)
 * Слайдер с логотипами брендов
 */

// Тестовые данные брендов (в реальном проекте - из БД)
$arBrands = [
    [
        'ID' => 1,
        'NAME' => 'Ardor Gaming',
        'URL' => '/brands/ardor-gaming/',
        'LOGO_SVG' => '<svg viewBox="0 0 105 24" fill="currentColor"><text x="0" y="18" font-family="Arial Black, sans-serif" font-size="14" font-weight="900" fill="#DC2626">ARDOR</text><text x="55" y="18" font-family="Arial, sans-serif" font-size="10" fill="#6B7280">GAMING</text></svg>',
    ],
    [
        'ID' => 2,
        'NAME' => 'FinePower',
        'URL' => '/brands/finepower/',
        'LOGO_SVG' => '<svg viewBox="0 0 75 24" fill="currentColor"><text x="0" y="18" font-family="Arial, sans-serif" font-size="16" font-weight="500" font-style="italic">FinePower</text></svg>',
    ],
    [
        'ID' => 3,
        'NAME' => 'Eigen',
        'URL' => '/brands/eigen/',
        'LOGO_SVG' => '<svg viewBox="0 0 58 24" fill="currentColor"><text x="0" y="19" font-family="Arial Black, sans-serif" font-size="20" font-weight="900">eigen</text></svg>',
    ],
    [
        'ID' => 4,
        'NAME' => 'Apple',
        'URL' => '/brands/apple/',
        'LOGO_SVG' => '<svg viewBox="0 0 60 24" fill="currentColor"><path d="M18.5 1.3c-1.2 1.4-3.2 2.5-5.1 2.3-.2-1.9.7-4 1.8-5.2 1.2-1.4 3.4-2.4 5-2.4.2 2-.6 3.9-1.7 5.3zm1.7 2.7c-2.8-.2-5.2 1.6-6.5 1.6-1.4 0-3.4-1.5-5.7-1.5-2.9.1-5.6 1.7-7.1 4.3-3 5.3-.8 13.1 2.2 17.4 1.4 2.1 3.2 4.5 5.5 4.4 2.2-.1 3-1.4 5.7-1.4s3.4 1.4 5.7 1.4c2.4 0 3.9-2.1 5.3-4.2 1.7-2.4 2.3-4.7 2.4-4.8-.1 0-4.6-1.8-4.6-7 0-4.4 3.6-6.5 3.8-6.6-2.1-3.1-5.3-3.4-6.7-3.6z" transform="translate(0,4) scale(0.7)"/><text x="22" y="17" font-family="-apple-system, BlinkMacSystemFont, sans-serif" font-size="16">Apple</text></svg>',
    ],
    [
        'ID' => 5,
        'NAME' => 'Samsung',
        'URL' => '/brands/samsung/',
        'LOGO_SVG' => '<svg viewBox="0 0 105 24" fill="currentColor"><text x="0" y="17" font-family="Arial, sans-serif" font-size="18" font-weight="700" letter-spacing="2">SAMSUNG</text></svg>',
    ],
    [
        'ID' => 6,
        'NAME' => 'Xiaomi',
        'URL' => '/brands/xiaomi/',
        'LOGO_SVG' => '<svg viewBox="0 0 28 28" fill="#FF6900"><rect x="0" y="0" width="28" height="28" rx="7"/><text x="7" y="20" font-family="Arial, sans-serif" font-size="16" font-weight="700" fill="#fff">mi</text></svg>',
    ],
    [
        'ID' => 7,
        'NAME' => 'Haier',
        'URL' => '/brands/haier/',
        'LOGO_SVG' => '<svg viewBox="0 0 55 24" fill="#DC2626"><text x="0" y="19" font-family="Arial, sans-serif" font-size="22" font-weight="400">Haier</text></svg>',
    ],
    [
        'ID' => 8,
        'NAME' => 'Honor',
        'URL' => '/brands/honor/',
        'LOGO_SVG' => '<svg viewBox="0 0 78 24" fill="currentColor"><text x="0" y="18" font-family="Arial, sans-serif" font-size="18" font-weight="700" letter-spacing="1">HONOR</text></svg>',
    ],
    [
        'ID' => 9,
        'NAME' => 'LG',
        'URL' => '/brands/lg/',
        'LOGO_SVG' => '<svg viewBox="0 0 28 24" fill="#A50034"><circle cx="14" cy="12" r="11" fill="none" stroke="#A50034" stroke-width="2"/><text x="8" y="17" font-family="Arial, sans-serif" font-size="14" font-weight="700">LG</text></svg>',
    ],
    [
        'ID' => 10,
        'NAME' => 'Sony',
        'URL' => '/brands/sony/',
        'LOGO_SVG' => '<svg viewBox="0 0 65 24" fill="currentColor"><text x="0" y="18" font-family="Arial, sans-serif" font-size="20" font-weight="700" letter-spacing="2">SONY</text></svg>',
    ],
    [
        'ID' => 11,
        'NAME' => 'Bosch',
        'URL' => '/brands/bosch/',
        'LOGO_SVG' => '<svg viewBox="0 0 62 24" fill="#E20015"><text x="0" y="18" font-family="Arial, sans-serif" font-size="18" font-weight="700">BOSCH</text></svg>',
    ],
    [
        'ID' => 12,
        'NAME' => 'Philips',
        'URL' => '/brands/philips/',
        'LOGO_SVG' => '<svg viewBox="0 0 68 24" fill="currentColor"><text x="0" y="18" font-family="Arial, sans-serif" font-size="16" font-weight="700">PHILIPS</text></svg>',
    ],
];
?>

<!-- БРЕНДЫ -->
<section class="brands-slider">
    <div class="brands-slider__wrapper">
        <!-- Swiper -->
        <div class="swiper brands-slider__container">
            <div class="swiper-wrapper">
                <?php foreach ($arBrands as $arBrand): ?>
                    <div class="swiper-slide">
                        <a href="<?= $arBrand['URL'] ?>" class="brands-slider__item" title="<?= htmlspecialchars($arBrand['NAME']) ?>">
                            <?= $arBrand['LOGO_SVG'] ?>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Стрелки навигации -->
        <button class="slider-arrow slider-arrow--borderless brands-slider__arrow brands-slider__arrow--prev" aria-label="Назад">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
        </button>
        <button class="slider-arrow slider-arrow--borderless brands-slider__arrow brands-slider__arrow--next" aria-label="Вперёд">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
        </button>
    </div>
</section>
