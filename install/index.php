<?php

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;

Loc::loadMessages(__FILE__);

class a_balykov_toolkit extends CModule
{
    public function __construct()
    {
        include __DIR__ . '/version.php';

        $this->MODULE_ID = 'a.balykov.toolkit';

        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];

        $this->MODULE_NAME = 'A.Balykov Toolkit';
        $this->MODULE_DESCRIPTION = 'Developer toolkit for 1C-Bitrix';

        $this->PARTNER_NAME = 'Anton Balykov';
        $this->PARTNER_URI = 'https://github.com/AntonBalykov';
    }

    public function DoInstall()
    {
        ModuleManager::registerModule($this->MODULE_ID);
    }

    public function DoUninstall()
    {
        ModuleManager::unRegisterModule($this->MODULE_ID);
    }
}