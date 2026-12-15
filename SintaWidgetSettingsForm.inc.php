<?php
/**
 * @file plugins/blocks/sintaWidget/SintaWidgetSettingsForm.inc.php
 */

import('lib.pkp.classes.form.Form');
class SintaWidgetSettingsForm extends Form {
    /** @var int */
    var $_contextId;

    /** @var SintaWidgetBlockPlugin */
    var $_plugin;

    function __construct($plugin, $contextId) {
        $this->_plugin = $plugin;
        $this->_contextId = (int) $contextId;

        parent::__construct($plugin->getSintaWidgetTemplateResource('settings.tpl'));

        $this->addCheck(
            new FormValidatorRegExp(
                $this,
                'sintaId',
                'optional',
                'plugins.block.sintaWidget.settings.sintaId.invalid',
                '/^[0-9]{1,12}$/'
            )
        );

        $this->addCheck(new FormValidatorInSet(
            $this,
            'cacheHours',
            'required',
            'plugins.block.sintaWidget.settings.cacheHours.required',
            array('1', '3', '6', '12', '24', '48', '168')
        ));
        $this->addCheck(new FormValidatorInSet(
            $this,
            'templateStyle',
            'required',
            'plugins.block.sintaWidget.settings.templateStyle.required',
            array('accreditation', 'compact', 'horizontal', 'vertical')
        ));

        $this->addCheck(new FormValidatorPost($this));
        $this->addCheck(new FormValidatorCSRF($this));
    }

    function initData() {
        $cacheHours = (int) $this->_plugin->getSetting($this->_contextId, 'cacheHours');
        $this->_data = array(
            'sintaId' => $this->_plugin->getSetting($this->_contextId, 'sintaId'),
            'cacheHours' => in_array($cacheHours, array(1, 3, 6, 12, 24, 48, 168)) ? $cacheHours : 6,
            'templateStyle' => in_array($this->_plugin->getSetting($this->_contextId, 'templateStyle'), array('accreditation', 'compact', 'horizontal', 'vertical'))
                ? $this->_plugin->getSetting($this->_contextId, 'templateStyle')
                : 'accreditation',
        );
    }

    function readInputData() {
        $this->readUserVars(array('sintaId', 'cacheHours', 'templateStyle'));
    }

    /**
     * @copydoc Form::execute()
     */
    function execute(...$functionArgs) {
        $sintaId = trim((string) $this->getData('sintaId'));
        $cacheHours = (int) $this->getData('cacheHours');
        $templateStyle = $this->getData('templateStyle');

        $this->_plugin->updateSetting($this->_contextId, 'sintaId', $sintaId, 'string');
        $this->_plugin->updateSetting($this->_contextId, 'cacheHours', $cacheHours, 'int');
        $this->_plugin->updateSetting($this->_contextId, 'templateStyle', $templateStyle, 'string');

        parent::execute(...$functionArgs);
    }

    /**
     * @copydoc Form::fetch()
     */
    function fetch($request, $template = null, $display = false) {
        $templateMgr = TemplateManager::getManager($request);
        $templateMgr->assign(array(
            'pluginName' => $this->_plugin->getName(),
            'cacheHourOptions' => array(1, 3, 6, 12, 24, 48, 168),
        ));
        return parent::fetch($request, $template, $display);
    }
}
