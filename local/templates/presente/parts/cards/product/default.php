<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
/**
 * Карточка товара - версия default
 *
 * Используется в слайдерах и каталоге
 *
 * Ожидаемые переменные:
 * @var array $arProduct - данные товара
 *   - ID
 *   - NAME
 *   - DETAIL_PAGE_URL
 *   - PRICE
 *   - OLD_PRICE (опционально)
 *   - DISCOUNT_PERCENT (опционально)
 *   - BRAND (опционально)
 *   - IMAGE
 *   - RATING (опционально)
 *   - REVIEWS_COUNT (опционально)
 *   - BADGE (опционально) - текст бейджа
 *   - BADGE_TYPE (опционально) - тип бейджа: sale, new, hit
 */

$productId = $arProduct['ID'] ?? 0;
$productName = $arProduct['NAME'] ?? '';
$productUrl = $arProduct['DETAIL_PAGE_URL'] ?? '#';
$productPrice = $arProduct['PRICE'] ?? 0;
$productOldPrice = $arProduct['OLD_PRICE'] ?? null;
$productBrand = $arProduct['BRAND'] ?? '';
$productImage = $arProduct['IMAGE'] ?? '';
$productRating = $arProduct['RATING'] ?? null;
$productReviewsCount = $arProduct['REVIEWS_COUNT'] ?? 0;
$productBadge = $arProduct['BADGE'] ?? '';
$productBadgeType = $arProduct['BADGE_TYPE'] ?? 'sale';
?>

<article class="product-card" itemscope itemtype="https://schema.org/Product">
    <div class="product-card__image-wrapper">
        <?php if ($productBadge): ?>
            <span class="product-card__badge product-card__badge--<?= htmlspecialchars($productBadgeType) ?>"><?= htmlspecialchars($productBadge) ?></span>
        <?php endif; ?>
        <button class="product-card__favorite" type="button" aria-label="Добавить в избранное" data-product-id="<?= $productId ?>">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>
        </button>
        <a href="<?= htmlspecialchars($productUrl) ?>" class="product-card__image-link">
            <img src="<?= htmlspecialchars($productImage) ?>" class="product-card__image" alt="<?= htmlspecialchars($productName) ?>" itemprop="image" loading="lazy">
        </a>
    </div>
    <div class="product-card__info">
        <div class="product-card__price" itemprop="offers" itemscope itemtype="https://schema.org/Offer">
            <span class="product-card__price-current" itemprop="price" content="<?= $productPrice ?>"><?= number_format($productPrice, 0, '', ' ') ?> ₽</span>
            <?php if ($productOldPrice): ?>
                <span class="product-card__price-old"><?= number_format($productOldPrice, 0, '', ' ') ?></span>
            <?php endif; ?>
            <meta itemprop="priceCurrency" content="RUB">
            <link itemprop="availability" href="https://schema.org/InStock">
        </div>
        <?php if ($productBrand): ?>
            <div class="product-card__brand" itemprop="brand"><?= htmlspecialchars($productBrand) ?></div>
        <?php endif; ?>
        <h3 class="product-card__name">
            <a href="<?= htmlspecialchars($productUrl) ?>" class="product-card__name-link" itemprop="name"><?= htmlspecialchars($productName) ?></a>
        </h3>
    </div>
</article>
