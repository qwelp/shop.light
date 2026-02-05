<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

/**
 * Настройка подвала шаблона
 * Доступные варианты: default (добавляйте новые файлы в папку footers/)
 */
$footerType = 'default';
?>
</main>

<?php
// Подключение выбранного подвала
$footerFile = __DIR__ . '/parts/footers/' . $footerType . '.php';
if (file_exists($footerFile)) {
    include $footerFile;
} else {
    include __DIR__ . '/parts/footers/default.php';
}
?>

<!-- DEV: Переключатель ширины сайта (удалить после тестирования) -->
<div id="dev-width-switcher" style="
    position: fixed;
    bottom: 20px;
    right: 20px;
    background: var(--bg-body, #fff);
    border: 1px solid var(--border-color, #e5e7eb);
    border-radius: 8px;
    padding: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    z-index: 9999;
    font-family: system-ui, sans-serif;
    font-size: 13px;
">
    <div style="font-weight: 600; margin-bottom: 8px; color: var(--text-main, #1f2937);">Ширина сайта</div>
    <div style="display: flex; flex-direction: column; gap: 4px;">
        <label style="display: flex; align-items: center; gap: 6px; cursor: pointer; color: var(--text-main, #1f2937);">
            <input type="radio" name="dev-width" value="1696" onchange="setContainerWidth(this.value)"> 1696px
        </label>
        <label style="display: flex; align-items: center; gap: 6px; cursor: pointer; color: var(--text-main, #1f2937);">
            <input type="radio" name="dev-width" value="1464" onchange="setContainerWidth(this.value)"> 1464px
        </label>
        <label style="display: flex; align-items: center; gap: 6px; cursor: pointer; color: var(--text-main, #1f2937);">
            <input type="radio" name="dev-width" value="1296" onchange="setContainerWidth(this.value)"> 1296px
        </label>
    </div>
</div>
<script>
function setContainerWidth(width) {
    document.documentElement.style.setProperty('--container-width', width + 'px');
    localStorage.setItem('dev-container-width', width);
}
(function() {
    var saved = localStorage.getItem('dev-container-width');
    if (saved) {
        document.documentElement.style.setProperty('--container-width', saved + 'px');
        var radio = document.querySelector('input[name="dev-width"][value="' + saved + '"]');
        if (radio) radio.checked = true;
    } else {
        var defaultRadio = document.querySelector('input[name="dev-width"][value="1464"]');
        if (defaultRadio) defaultRadio.checked = true;
    }
})();
</script>
<!-- /DEV: Переключатель ширины сайта -->

</body>
</html>
