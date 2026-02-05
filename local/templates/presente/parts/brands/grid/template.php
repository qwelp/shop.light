<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
/**
 * Блок "Популярные бренды" (brands grid)
 * Сетка с логотипами брендов и заголовком слева
 */

// Тестовые данные брендов (в реальном проекте - из БД)
$arBrands = [
    ['ID' => 1, 'NAME' => 'Apple', 'LINK' => '/brands/apple/', 'LOGO' => 'apple'],
    ['ID' => 2, 'NAME' => 'Bosch', 'LINK' => '/brands/bosch/', 'LOGO' => 'bosch'],
    ['ID' => 3, 'NAME' => 'Dreame', 'LINK' => '/brands/dreame/', 'LOGO' => 'dreame'],
    ['ID' => 4, 'NAME' => 'Haier', 'LINK' => '/brands/haier/', 'LOGO' => 'haier'],
    ['ID' => 5, 'NAME' => 'Samsung', 'LINK' => '/brands/samsung/', 'LOGO' => 'samsung'],
    ['ID' => 6, 'NAME' => 'Xiaomi', 'LINK' => '/brands/xiaomi/', 'LOGO' => 'xiaomi'],
    ['ID' => 7, 'NAME' => 'Aqara', 'LINK' => '/brands/aqara/', 'LOGO' => 'aqara'],
    ['ID' => 8, 'NAME' => 'Cactus', 'LINK' => '/brands/cactus/', 'LOGO' => 'cactus'],
    ['ID' => 9, 'NAME' => 'Electrolux', 'LINK' => '/brands/electrolux/', 'LOGO' => 'electrolux'],
    ['ID' => 10, 'NAME' => 'Honor', 'LINK' => '/brands/honor/', 'LOGO' => 'honor'],
    ['ID' => 11, 'NAME' => 'TCL', 'LINK' => '/brands/tcl/', 'LOGO' => 'tcl'],
    ['ID' => 12, 'NAME' => 'LG', 'LINK' => '/brands/lg/', 'LOGO' => 'lg'],
];
?>

<!-- ПОПУЛЯРНЫЕ БРЕНДЫ -->
<section class="brands-grid">
    <div class="brands-grid__header">
        <h2 class="brands-grid__title">Популярные<br>бренды</h2>
        <a href="/brands/" class="brands-grid__link">Все бренды →</a>
    </div>
    <div class="brands-grid__list">
        <?php foreach ($arBrands as $arBrand): ?>
            <a href="<?= $arBrand['LINK'] ?>" class="brands-grid__item" title="<?= htmlspecialchars($arBrand['NAME']) ?>">
                <?php echo getBrandLogo($arBrand['LOGO']); ?>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<?php
/**
 * Возвращает SVG логотип бренда
 */
function getBrandLogo($brand) {
    $logos = [
        'apple' => '<svg viewBox="0 0 384 512" fill="currentColor"><path d="M318.7 268.7c-.2-36.7 16.4-64.4 50-84.8-18.8-26.9-47.2-41.7-84.7-44.6-35.5-2.8-74.3 20.7-88.5 20.7-15 0-49.4-19.7-76.4-19.7C63.3 141.2 4 184.8 4 273.5q0 39.3 14.4 81.2c12.8 36.7 59 126.7 107.2 125.2 25.2-.6 43-17.9 75.8-17.9 31.8 0 48.3 17.9 76.4 17.9 48.6-.7 90.4-82.5 102.6-119.3-65.2-30.7-61.7-90-61.7-91.9zm-56.6-164.2c27.3-32.4 24.8-61.9 24-72.5-24.1 1.4-52 16.4-67.9 34.9-17.5 19.8-27.8 44.3-25.6 71.9 26.1 2 49.9-11.4 69.5-34.3z"/></svg>',
        'bosch' => '<svg viewBox="0 0 200 40" fill="currentColor"><text x="100" y="30" font-family="Arial Black, sans-serif" font-size="28" font-weight="900" text-anchor="middle">BOSCH</text></svg>',
        'dreame' => '<svg viewBox="0 0 200 40" fill="currentColor"><text x="100" y="30" font-family="Arial, sans-serif" font-size="24" font-weight="400" letter-spacing="2" text-anchor="middle">DREAME</text></svg>',
        'haier' => '<svg viewBox="0 0 200 40" fill="#E31937"><text x="100" y="32" font-family="Arial, sans-serif" font-size="30" font-weight="700" text-anchor="middle">Haier</text></svg>',
        'samsung' => '<svg viewBox="0 0 200 40" fill="currentColor"><text x="100" y="28" font-family="Arial, sans-serif" font-size="22" font-weight="700" letter-spacing="3" text-anchor="middle">SAMSUNG</text></svg>',
        'xiaomi' => '<svg viewBox="0 0 60 60" fill="#FF6900"><rect x="5" y="5" width="50" height="50" rx="10"/><text x="30" y="42" font-family="Arial, sans-serif" font-size="28" font-weight="700" fill="white" text-anchor="middle">mi</text></svg>',
        'aqara' => '<svg viewBox="0 0 200 40" fill="currentColor"><text x="100" y="30" font-family="Arial, sans-serif" font-size="28" font-weight="400" text-anchor="middle">Aqara</text></svg>',
        'cactus' => '<svg viewBox="0 0 200 40" fill="#4CAF50"><text x="100" y="30" font-family="Arial, sans-serif" font-size="24" font-style="italic" text-anchor="middle">cactus</text></svg>',
        'electrolux' => '<svg viewBox="0 0 200 40" fill="currentColor"><rect x="45" y="5" width="30" height="30" rx="2"/><text x="120" y="28" font-family="Arial, sans-serif" font-size="18" text-anchor="middle">Electrolux</text></svg>',
        'honor' => '<svg viewBox="0 0 200 40" fill="currentColor"><text x="100" y="30" font-family="Arial, sans-serif" font-size="26" font-weight="700" letter-spacing="1" text-anchor="middle">HONOR</text></svg>',
        'tcl' => '<svg viewBox="0 0 200 40" fill="#E31937"><text x="100" y="32" font-family="Arial Black, sans-serif" font-size="32" font-weight="900" text-anchor="middle">TCL</text></svg>',
        'lg' => '<svg viewBox="0 0 200 40" fill="#A50034"><text x="100" y="32" font-family="Arial, sans-serif" font-size="30" font-weight="700" text-anchor="middle">LG</text></svg>',
    ];
    return $logos[$brand] ?? '<span>' . ucfirst($brand) . '</span>';
}
?>
