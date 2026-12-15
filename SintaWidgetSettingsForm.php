<?php

/** @file plugins/blocks/sintaWidget/SintaWidgetSettingsForm.php */

namespace APP\plugins\blocks\sintaWidget;

use APP\template\TemplateManager;
use PKP\form\Form;
use PKP\form\validation\FormValidatorCSRF;
use PKP\form\validation\FormValidatorInSet;
use PKP\form\validation\FormValidatorPost;
use PKP\form\validation\FormValidatorRegExp;

class SintaWidgetSettingsForm extends Form
{
    public $_contextId;
    public $_plugin;

    public function __construct($plugin, $contextId)
    {
        $this->_plugin = $plugin;
        $this->_contextId = (int) $contextId;
        parent::__construct($plugin->getTemplateResource('settingsModern.tpl'));

        $this->addCheck(new FormValidatorRegExp($this, 'sintaId', 'optional', 'plugins.block.sintaWidget.settings.sintaId.invalid', '/^[0-9]{1,12}$/'));
        $this->addCheck(new FormValidatorInSet($this, 'cacheHours', 'required', 'plugins.block.sintaWidget.settings.cacheHours.required', ['1', '3', '6', '12', '24', '48', '168']));
        $this->addCheck(new FormValidatorInSet($this, 'templateStyle', 'required', 'plugins.block.sintaWidget.settings.templateStyle.required', ['accreditation', 'compact', 'horizontal', 'vertical']));
        $this->addCheck(new FormValidatorPost($this));
        $this->addCheck(new FormValidatorCSRF($this));
    }

    public function initData()
    {
        $cacheHours = (int) $this->_plugin->getSetting($this->_contextId, 'cacheHours');
        $templateStyle = $this->_plugin->getSetting($this->_contextId, 'templateStyle');
        $this->_data = [
            'sintaId' => $this->_plugin->getSetting($this->_contextId, 'sintaId'),
            'cacheHours' => in_array($cacheHours, [1, 3, 6, 12, 24, 48, 168], true) ? $cacheHours : 6,
            'templateStyle' => in_array($templateStyle, ['accreditation', 'compact', 'horizontal', 'vertical'], true) ? $templateStyle : 'accreditation',
        ];
    }

    public function readInputData()
    {
        $this->readUserVars(['sintaId', 'cacheHours', 'templateStyle']);
    }

    public function fetch($request, $template = null, $display = false)
    {
        $templateMgr = TemplateManager::getManager($request);
        $templateMgr->assign([
            'pluginName' => $this->_plugin->getName(),
            'cacheHourOptions' => [1, 3, 6, 12, 24, 48, 168],
        ]);
        return parent::fetch($request, $template, $display);
    }

    public function execute(...$functionArgs)
    {
        $sintaId = trim((string) $this->getData('sintaId'));
        $this->_plugin->updateSetting($this->_contextId, 'sintaId', $sintaId, 'string');
        $this->_plugin->updateSetting($this->_contextId, 'cacheHours', (int) $this->getData('cacheHours'), 'int');
        $this->_plugin->updateSetting($this->_contextId, 'templateStyle', $this->getData('templateStyle'), 'string');

        parent::execute(...$functionArgs);
    }
}

if (!PKP_STRICT_MODE) {
    class_alias('\\APP\\plugins\\blocks\\sintaWidget\\SintaWidgetSettingsForm', '\\SintaWidgetSettingsForm');
}
