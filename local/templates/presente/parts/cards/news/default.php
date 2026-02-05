<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
/**
 * Карточка новости - версия default
 *
 * Используется в слайдерах и списках новостей
 *
 * Ожидаемые переменные:
 * @var array $arItem - данные новости
 *   - ID
 *   - NAME
 *   - DETAIL_PAGE_URL
 *   - IMAGE
 *   - CATEGORY (опционально) - название категории
 *   - CATEGORY_CODE (опционально) - код категории
 *   - DATE (опционально) - дата публикации
 */

$itemId = $arItem['ID'] ?? 0;
$itemName = $arItem['NAME'] ?? '';
$itemUrl = $arItem['DETAIL_PAGE_URL'] ?? '#';
$itemImage = $arItem['IMAGE'] ?? '';
$itemCategory = $arItem['CATEGORY'] ?? '';
$itemDate = $arItem['DATE'] ?? '';
?>

<article class="news-card" itemscope itemtype="https://schema.org/NewsArticle">
    <a href="<?= htmlspecialchars($itemUrl) ?>" class="news-card__link">
        <div class="news-card__image-wrapper">
            <img
                src="<?= htmlspecialchars($itemImage) ?>"
                alt="<?= htmlspecialchars($itemName) ?>"
                class="news-card__image"
                itemprop="image"
                loading="lazy"
            >
        </div>
        <h3 class="news-card__title" itemprop="headline"><?= htmlspecialchars($itemName) ?></h3>
    </a>
    <?php if ($itemDate): ?>
        <meta itemprop="datePublished" content="<?= htmlspecialchars($itemDate) ?>">
    <?php endif; ?>
</article>
