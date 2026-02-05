<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
/**
 * Шапка по умолчанию (default)
 * Стиль: классический с верхней панелью и основной навигацией
 */
?>

<!-- ШАПКА -->
<header class="header header--default">
    <!-- Верхняя панель -->
    <div class="header__top-bar top-bar">
        <div class="top-bar__container container">
            <div class="top-bar__left">
                <div class="top-bar__location location">
                    <svg class="location__icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                        <circle cx="12" cy="10" r="3"></circle>
                    </svg>
                    <span class="location__city">Екатеринбург</span>
                </div>
                <button class="theme-toggle" id="theme-toggle" aria-label="Переключить тему">
                    <svg class="theme-toggle__icon theme-toggle__icon--light" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="5"></circle>
                        <line x1="12" y1="1" x2="12" y2="3"></line>
                        <line x1="12" y1="21" x2="12" y2="23"></line>
                        <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                        <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                        <line x1="1" y1="12" x2="3" y2="12"></line>
                        <line x1="21" y1="12" x2="23" y2="12"></line>
                        <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                        <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                    </svg>
                    <svg class="theme-toggle__icon theme-toggle__icon--dark" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                    </svg>
                </button>
            </div>
            <?php $APPLICATION->IncludeComponent(
                "bitrix:menu",
                "top_bar",
                [
                    "ROOT_MENU_TYPE" => "topbar",
                    "MAX_LEVEL" => "1",
                    "CHILD_MENU_TYPE" => "",
                    "USE_EXT" => "N",
                    "MENU_CACHE_TYPE" => "A",
                    "MENU_CACHE_TIME" => "3600",
                    "MENU_CACHE_USE_GROUPS" => "N",
                    "MENU_CACHE_GET_VARS" => [],
                ],
                false
            ); ?>
        </div>
    </div>

    <!-- Основная шапка -->
    <div class="header__main main-header">
        <div class="main-header__container container">

            <button class="main-header__burger burger" aria-label="Открыть меню">
                <span class="burger__line"></span>
                <span class="burger__line burger__line--short"></span>
                <span class="burger__line"></span>
            </button>

            <a href="/" class="main-header__logo logo">
                <div class="logo__icon">É</div>
                <div class="logo__text">présente</div>
            </a>

            <button class="main-header__catalog-btn catalog-btn">
                <span class="catalog-btn__icon">
                    <span class="catalog-btn__line"></span>
                    <span class="catalog-btn__line"></span>
                    <span class="catalog-btn__line"></span>
                </span>
                <span class="catalog-btn__text">Каталог</span>
            </button>

            <div class="main-header__search search">
                <form class="search__form" action="/search/" method="get">
                    <button type="submit" class="search__btn" aria-label="Найти">
                        <svg class="search__icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </button>
                    <input type="text" name="q" class="search__input" placeholder="Поиск по товарам...">
                </form>
            </div>

            <div class="main-header__actions user-actions">
                <button class="user-actions__mobile-search" aria-label="Поиск">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </button>

                <a href="/compare/" class="user-actions__item action-link action-link--compare">
                    <span class="action-link__icon-wrapper">
                        <svg class="action-link__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                            <polyline points="15 3 21 3 21 9"></polyline>
                            <line x1="10" y1="14" x2="21" y2="3"></line>
                        </svg>
                        <span class="action-link__badge" id="compare-count">0</span>
                    </span>
                    <span class="action-link__label">Сравнение</span>
                </a>

                <a href="/favorites/" class="user-actions__item action-link">
                    <span class="action-link__icon-wrapper">
                        <svg class="action-link__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                        </svg>
                        <span class="action-link__badge" id="favorites-count">0</span>
                    </span>
                    <span class="action-link__label">Избранное</span>
                </a>

                <a href="/cart/" class="user-actions__item action-link">
                    <span class="action-link__icon-wrapper">
                        <svg class="action-link__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                        <span class="action-link__badge" id="cart-count">0</span>
                    </span>
                    <span class="action-link__label">Корзина</span>
                </a>

                <a href="/personal/" class="user-actions__item action-link" aria-label="Войти в личный кабинет">
                    <span class="action-link__icon-wrapper">
                        <svg class="action-link__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                            <path d="M7 11V7a5 5 0 0 1 9.9-1"></path>
                        </svg>
                    </span>
                    <span class="action-link__label">Войти</span>
                </a>
            </div>
        </div>
    </div>
</header>
