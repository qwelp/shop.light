<?php
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;
use Bitrix\Main\Config\Option;

Loc::loadMessages(__FILE__);

class presente_site extends CModule
{
    public $MODULE_ID = 'presente.site';
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;
    public $MODULE_NAME;
    public $MODULE_DESCRIPTION;
    public $PARTNER_NAME;
    public $PARTNER_URI;

    public function __construct()
    {
        $arModuleVersion = [];
        include(__DIR__ . '/version.php');

        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
        $this->MODULE_NAME = Loc::getMessage('PRESENTE_SITE_MODULE_NAME');
        $this->MODULE_DESCRIPTION = Loc::getMessage('PRESENTE_SITE_MODULE_DESC');
        $this->PARTNER_NAME = Loc::getMessage('PRESENTE_SITE_PARTNER_NAME');
        $this->PARTNER_URI = 'https://presente.ru';
    }

    public function DoInstall()
    {
        ModuleManager::registerModule($this->MODULE_ID);
        $this->InstallDB();
    }

    public function DoUninstall()
    {
        $this->UnInstallDB();
        ModuleManager::unRegisterModule($this->MODULE_ID);
    }

    public function InstallDB()
    {
        $this->registerMenuTypes();
        return true;
    }

    public function UnInstallDB()
    {
        return true;
    }

    /**
     * Регистрация типов меню в настройках fileman
     */
    protected function registerMenuTypes()
    {
        $customMenuTypes = [
            'topbar' => 'Верхняя панель',
            'footerbuyers' => 'Футер: Покупателям',
            'footerhelp' => 'Футер: Помощь',
            'footercompany' => 'Футер: О компании',
            'footerdocuments' => 'Футер: Документы',
        ];

        $currentTypes = Option::get('fileman', 'menutypes', 'a:0:{}');
        $arMenuTypes = unserialize($currentTypes, ['allowed_classes' => false]);

        if (!is_array($arMenuTypes)) {
            $arMenuTypes = [];
        }

        foreach ($customMenuTypes as $type => $name) {
            if (!isset($arMenuTypes[$type])) {
                $arMenuTypes[$type] = $name;
            }
        }

        Option::set('fileman', 'menutypes', serialize($arMenuTypes));
    }
}
