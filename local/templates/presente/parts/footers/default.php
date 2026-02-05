<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
/**
 * Подвал по умолчанию (default)
 * Стиль: многоколоночный с меню, соцсетями и подпиской
 */
?>

<!-- ПОДВАЛ (FOOTER) -->
<footer class="footer footer--default">
    <div class="footer__container container">
        <!-- Верхняя часть футера -->
        <div class="footer__top">
            <div class="footer__columns">
                <div class="footer__column footer-column">
                    <?php $APPLICATION->IncludeComponent(
                        "bitrix:menu",
                        "footer_links",
                        [
                            "ROOT_MENU_TYPE" => "footerbuyers",
                            "MAX_LEVEL" => "1",
                            "CHILD_MENU_TYPE" => "",
                            "USE_EXT" => "N",
                            "MENU_CACHE_TYPE" => "A",
                            "MENU_CACHE_TIME" => "3600",
                            "MENU_CACHE_USE_GROUPS" => "N",
                            "MENU_CACHE_GET_VARS" => [],
                            "TITLE" => "Покупателям",
                        ],
                        false
                    ); ?>
                </div>
                <div class="footer__column footer-column">
                    <?php $APPLICATION->IncludeComponent(
                        "bitrix:menu",
                        "footer_links",
                        [
                            "ROOT_MENU_TYPE" => "footerhelp",
                            "MAX_LEVEL" => "1",
                            "CHILD_MENU_TYPE" => "",
                            "USE_EXT" => "N",
                            "MENU_CACHE_TYPE" => "A",
                            "MENU_CACHE_TIME" => "3600",
                            "MENU_CACHE_USE_GROUPS" => "N",
                            "MENU_CACHE_GET_VARS" => [],
                            "TITLE" => "Помощь",
                        ],
                        false
                    ); ?>
                </div>
                <div class="footer__column footer-column">
                    <?php $APPLICATION->IncludeComponent(
                        "bitrix:menu",
                        "footer_links",
                        [
                            "ROOT_MENU_TYPE" => "footercompany",
                            "MAX_LEVEL" => "1",
                            "CHILD_MENU_TYPE" => "",
                            "USE_EXT" => "N",
                            "MENU_CACHE_TYPE" => "A",
                            "MENU_CACHE_TIME" => "3600",
                            "MENU_CACHE_USE_GROUPS" => "N",
                            "MENU_CACHE_GET_VARS" => [],
                            "TITLE" => "Présente",
                        ],
                        false
                    ); ?>
                </div>
                <div class="footer__column footer-column">
                    <?php $APPLICATION->IncludeComponent(
                        "bitrix:menu",
                        "footer_links",
                        [
                            "ROOT_MENU_TYPE" => "footerdocuments",
                            "MAX_LEVEL" => "1",
                            "CHILD_MENU_TYPE" => "",
                            "USE_EXT" => "N",
                            "MENU_CACHE_TYPE" => "A",
                            "MENU_CACHE_TIME" => "3600",
                            "MENU_CACHE_USE_GROUPS" => "N",
                            "MENU_CACHE_GET_VARS" => [],
                            "TITLE" => "Документы",
                        ],
                        false
                    ); ?>
                </div>
            </div>
            <div class="footer__social social-block">
                <h4 class="social-block__title">Оставайтесь на связи</h4>
                <div class="social-block__icons">
                    <a href="#" class="social-block__link" aria-label="ВКонтакте">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M15.684 0H8.316C1.592 0 0 1.63 0 8.516v6.968C0 22.37 1.592 24 8.316 24h7.368C22.408 24 24 22.37 24 15.484V8.516C24 1.63 22.408 0 15.684 0zm3.692 17.58c-.528.056-.912-.132-2.126-1.344-1.296-1.294-1.872-1.458-2.208-1.458-.456 0-.586.132-.586.766v1.346c0 .54-.176.848-1.58.848-2.33 0-4.888-1.41-6.702-4.04-2.73-3.864-3.48-8.156-3.48-8.156-.056-.232.064-.472.484-.472h2.268c.428 0 .618.196.79.646.85 2.486 2.308 4.636 2.906 4.636.216 0 .316-.098.316-.628V7.07c-.056-1.848-1.07-2.002-1.07-2.666 0-.316.27-.642.698-.642h4.376c.594 0 .8.31.8.848v3.404c0 .372.164.496.274.496.222 0 .402-.124.808-.536 1.258-1.35 2.146-3.414 2.146-3.414.11-.234.39-.462.928-.462h2.268c.676 0 .824.34.678.804-.522 1.624-3.812 6.27-3.812 6.27-.294.502-.416.73.01.892 2.054.78 3.518 3.036 3.656 4.686.012.16-.07.456-.636.456h-2.168z"/></svg>
                    </a>
                    <a href="#" class="social-block__link" aria-label="Facebook">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
                    </a>
                    <a href="#" class="social-block__link" aria-label="YouTube">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"></path><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"></polygon></svg>
                    </a>
                    <a href="#" class="social-block__link" aria-label="Instagram">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Нижняя часть футера -->
        <div class="footer__bottom">
            <div class="footer__legal legal-block">
                <div class="legal-block__payments payment-icons">
                    <svg width="40" height="25" viewBox="0 0 40 25" fill="#ccc"><rect width="40" height="25" rx="2"/></svg>
                    <svg width="40" height="25" viewBox="0 0 40 25" fill="#ccc"><rect width="40" height="25" rx="2"/></svg>
                    <svg width="40" height="25" viewBox="0 0 40 25" fill="#ccc"><rect width="40" height="25" rx="2"/></svg>
                    <svg width="40" height="25" viewBox="0 0 40 25" fill="#ccc"><rect width="40" height="25" rx="2"/></svg>
                    <svg width="40" height="25" viewBox="0 0 40 25" fill="#ccc"><rect width="40" height="25" rx="2"/></svg>
                </div>
                <div class="legal-block__copyright">
                    <?php $APPLICATION->IncludeComponent(
                        "bitrix:main.include",
                        "",
                        [
                            "AREA_FILE_SHOW" => "file",
                            "PATH" => SITE_TEMPLATE_PATH . "/include_areas/footer_copyright.php",
                            "EDIT_TEMPLATE" => "",
                        ],
                        false
                    ); ?>
                </div>
            </div>
            <div class="footer__newsletter newsletter">
                <div class="newsletter__label">
                    <svg class="newsletter__icon" width="18" height="18" fill="var(--accent-red)" viewBox="0 0 24 24"><path d="M12 0L1.75 5.86 12 11.72 22.25 5.86 12 0zM1.75 8.14L11 13.43v10.32L1.75 18.46V8.14zm20.5 0V18.46l-9.25 5.29V13.43l9.25-5.29z"/></svg>
                    <span class="newsletter__text">Подписка на рассылку</span>
                </div>
                <form class="newsletter__form" action="/subscribe/" method="post">
                    <input type="email" name="email" placeholder="Ваш email" class="newsletter__input">
                    <button type="submit" class="newsletter__submit" aria-label="Подписаться">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</footer>
