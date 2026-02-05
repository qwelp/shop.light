<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Page\Asset;

/**
 * Настройка шапки шаблона
 * Доступные варианты: default (добавляйте новые файлы в папку headers/)
 */
$headerType = 'default';

// Подключение стилей через Asset API
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . '/normalize.css');
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . '/template_styles.css');
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . '/ui-components.css');
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . '/themes/dark.css');
Asset::getInstance()->addString('<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">');

// Шаблоны
Asset::getInstance()->addCss('/local/templates/presente/parts/cards/product/style.css');
Asset::getInstance()->addCss('/local/templates/presente/parts/cards/news/style.css');

// Подключение скриптов через Asset API
Asset::getInstance()->addString('<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>');
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . '/script.js');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <?php $APPLICATION->ShowHead(); ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php $APPLICATION->ShowTitle(); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="page">
<?php $APPLICATION->ShowPanel(); ?>

<?php
// Подключение выбранной шапки
$headerFile = __DIR__ . '/parts/headers/' . $headerType . '.php';
if (file_exists($headerFile)) {
    include $headerFile;
} else {
    include __DIR__ . '/parts/headers/default.php';
}
?>

<!-- ОСНОВНОЙ КОНТЕНТ -->
<main class="main container">
