<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
/**
 * Блок "Hero слайдер + Топ предложение"
 */
?>

<!-- HERO СЕКЦИЯ -->
<section class="hero">
    <div class="hero__grid">

        <!-- ЛЕВЫЙ СЛАЙДЕР -->
        <div class="hero-slider">
            <!-- Swiper -->
            <div class="swiper hero-slider__container">
                <div class="swiper-wrapper">
                    <!-- Слайд 1 -->
                    <div class="swiper-slide hero-slider__slide">
                        <div class="hero-slider__info">
                            <span class="hero-slider__label">Специальное предложение</span>
                            <h2 class="hero-slider__title">Обнови свой стиль со скидкой 30%</h2>
                            <a href="/catalog/" class="btn btn--primary hero-slider__btn">В каталог</a>
                        </div>
                        <img src="https://www.pngall.com/wp-content/uploads/2016/04/Backpack-PNG-File.png" class="hero-slider__img" alt="Кроссовки">
                    </div>
                    <!-- Слайд 2 -->
                    <div class="swiper-slide hero-slider__slide">
                        <div class="hero-slider__info">
                            <span class="hero-slider__label">Новое поступление</span>
                            <h2 class="hero-slider__title">Премиальные аксессуары для него</h2>
                            <a href="/catalog/new/" class="btn btn--primary hero-slider__btn">Смотреть новинки</a>
                        </div>
                        <img src="https://www.pngall.com/wp-content/uploads/2016/04/Backpack-PNG-File.png" class="hero-slider__img" alt="Рюкзак">
                    </div>
                </div>

                <!-- Пагинация (dots) -->
                <div class="swiper-pagination hero-slider__dots"></div>
            </div>

            <!-- Стрелки -->
            <button class="slider-arrow slider-arrow--lg slider-arrow--borderless slider-arrow--prev hero-slider__arrow hero-slider__arrow--prev" aria-label="Назад">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"></polyline></svg>
            </button>
            <button class="slider-arrow slider-arrow--lg slider-arrow--borderless slider-arrow--next hero-slider__arrow hero-slider__arrow--next" aria-label="Вперёд">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </button>
        </div>

        <!-- ПРАВЫЙ БЛОК: ТОП ПРЕДЛОЖЕНИЕ -->
        <aside class="deal-widget">
            <div class="deal-widget__header">
                <span class="deal-widget__title">ТОП ПРЕДЛОЖЕНИЕ</span>
                <span class="deal-widget__timer">04:12:55</span>
            </div>
            <div class="deal-widget__content">
                <div class="deal-widget__image">
                    <img src="https://cdn-icons-png.flaticon.com/512/2777/2777142.png" alt="Toolbox">
                </div>
                <div class="deal-widget__info">
                    <div class="deal-widget__discount">ВЫГОДА 39%</div>
                    <div class="deal-widget__price">3 520 ₽ <span class="deal-widget__price--old">5 750</span></div>
                    <p class="deal-widget__name">Набор профессионального инструмента GOODKING (82 предмета)</p>
                </div>
            </div>
            <button class="btn btn--primary btn--full-width deal-widget__btn">Купить сейчас</button>
        </aside>

    </div>
</section>
