<?
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/header.php');
$APPLICATION->SetTitle('Главная');
?>

<?php
/**
 * Блок промо баннера + товар дня
 * Доступные варианты: promo (добавляйте новые папки в parts/banners/)
 */
$bannerType = 'promo';
$bannerPath = SITE_TEMPLATE_PATH . '/parts/banners/' . $bannerType;
$bannerDir = $_SERVER['DOCUMENT_ROOT'] . $bannerPath;

if (is_dir($bannerDir)) {
    if (file_exists($bannerDir . '/style.css')) {
        $APPLICATION->SetAdditionalCSS($bannerPath . '/style.css');
    }
    if (file_exists($bannerDir . '/template.php')) {
        include $bannerDir . '/template.php';
    }
    if (file_exists($bannerDir . '/script.js')) {
        $APPLICATION->AddHeadScript($bannerPath . '/script.js');
    }
}
?>

<?php

$partPath = SITE_TEMPLATE_PATH . '/parts/categories/slider';
$partDir = $_SERVER['DOCUMENT_ROOT'] . $partPath;

if (is_dir($partDir)) {
    if (file_exists($partDir . '/style.css')) {
        $APPLICATION->SetAdditionalCSS($partPath . '/style.css');
    }
    if (file_exists($partDir . '/template.php')) {
        include $partDir . '/template.php';
    }
    if (file_exists($partDir . '/script.js')) {
        $APPLICATION->AddHeadScript($partPath . '/script.js');
    }
}
?>

<?php
/**
 * Карточка товара (общие стили)
 */
$productCardPath = SITE_TEMPLATE_PATH . '/parts/cards/product';
$productCardDir = $_SERVER['DOCUMENT_ROOT'] . $productCardPath;
if (file_exists($productCardDir . '/style.css')) {
    $APPLICATION->SetAdditionalCSS($productCardPath . '/style.css');
}
?>

<?php
/**
 * Блок популярных товаров
 * Доступные варианты: popular (добавляйте новые папки в parts/products/)
 */
$popularProductsType = 'popular';
$popularProductsPath = SITE_TEMPLATE_PATH . '/parts/products/' . $popularProductsType;
$popularProductsDir = $_SERVER['DOCUMENT_ROOT'] . $popularProductsPath;

if (is_dir($popularProductsDir)) {
    if (file_exists($popularProductsDir . '/style.css')) {
        $APPLICATION->SetAdditionalCSS($popularProductsPath . '/style.css');
    }
    if (file_exists($popularProductsDir . '/template.php')) {
        include $popularProductsDir . '/template.php';
    }
    if (file_exists($popularProductsDir . '/script.js')) {
        $APPLICATION->AddHeadScript($popularProductsPath . '/script.js');
    }
}
?>

<?php

$partPath = SITE_TEMPLATE_PATH . '/parts/brands/grid';
$partDir = $_SERVER['DOCUMENT_ROOT'] . $partPath;

if (is_dir($partDir)) {
    if (file_exists($partDir . '/style.css')) {
        $APPLICATION->SetAdditionalCSS($partPath . '/style.css');
    }
    if (file_exists($partDir . '/template.php')) {
        include $partDir . '/template.php';
    }
}

?>

<?php
$partType = 'slider';
$partPath = SITE_TEMPLATE_PATH . '/parts/sport-categories/' . $partType;
$partDir = $_SERVER['DOCUMENT_ROOT'] . $partPath;

if (is_dir($partDir)) {
    if (file_exists($partDir . '/style.css')) {
        $APPLICATION->SetAdditionalCSS($partPath . '/style.css');
    }
    if (file_exists($partDir . '/template.php')) {
        include $partDir . '/template.php';
    }
    if (file_exists($partDir . '/script.js')) {
        $APPLICATION->AddHeadScript($partPath . '/script.js');
    }
}

?>

<?php
/*$partPath = SITE_TEMPLATE_PATH . '/parts/brands/slider';
$partDir = $_SERVER['DOCUMENT_ROOT'] . $partPath;

if (is_dir($partDir)) {
    if (file_exists($partDir . '/style.css')) {
        $APPLICATION->SetAdditionalCSS($partPath . '/style.css');
    }
    if (file_exists($partDir . '/template.php')) {
        include $partDir . '/template.php';
    }
    if (file_exists($partDir . '/script.js')) {
        $APPLICATION->AddHeadScript($partPath . '/script.js');
    }
}*/
?>

<?php
$partPath = SITE_TEMPLATE_PATH . '/parts/products/bundles';
$partDir = $_SERVER['DOCUMENT_ROOT'] . $partPath;

if (is_dir($partDir)) {
    if (file_exists($partDir . '/style.css')) {
        $APPLICATION->SetAdditionalCSS($partPath . '/style.css');
    }
    if (file_exists($partDir . '/template.php')) {
        include $partDir . '/template.php';
    }
    if (file_exists($partDir . '/script.js')) {
        $APPLICATION->AddHeadScript($partPath . '/script.js');
    }
}
?>

<?php
$partPath = SITE_TEMPLATE_PATH . '/parts/news/slider';
$partDir = $_SERVER['DOCUMENT_ROOT'] . $partPath;

if (is_dir($partDir)) {
    if (file_exists($partDir . '/style.css')) {
        $APPLICATION->SetAdditionalCSS($partPath . '/style.css');
    }
    if (file_exists($partDir . '/template.php')) {
        include $partDir . '/template.php';
    }
    if (file_exists($partDir . '/script.js')) {
        $APPLICATION->AddHeadScript($partPath . '/script.js');
    }
}
?>

<?
require($_SERVER['DOCUMENT_ROOT'].'/bitrix/footer.php');
?>
