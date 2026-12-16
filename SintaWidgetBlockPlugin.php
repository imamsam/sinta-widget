<?php

/**
 * @file plugins/blocks/sintaWidget/SintaWidgetBlockPlugin.php
 *
 * OJS 3.4+ namespaced implementation. The legacy implementation remains in
 * SintaWidgetBlockPlugin.inc.php for OJS 3.1-3.3.
 */

namespace APP\plugins\blocks\sintaWidget;

use APP\core\Application;
use PKP\core\JSONMessage;
use PKP\linkAction\LinkAction;
use PKP\linkAction\request\AjaxModal;
use PKP\plugins\BlockPlugin;

class SintaWidgetBlockPlugin extends BlockPlugin
{
    public function getContextSpecificPluginSettingsFile()
    {
        return $this->getPluginPath() . '/settings.xml';
    }

    public function getDisplayName()
    {
        return __('plugins.block.sintaWidget.displayName');
    }

    public function getDescription()
    {
        return __('plugins.block.sintaWidget.description');
    }

    public function getActions($request, $actionArgs)
    {
        $router = $request->getRouter();
        return array_merge(
            $this->getEnabled() ? [
                new LinkAction(
                    'settings',
                    new AjaxModal(
                        $router->url($request, null, null, 'manage', null, [
                            'verb' => 'settings',
                            'plugin' => $this->getName(),
                            'category' => 'blocks',
                        ]),
                        $this->getDisplayName()
                    ),
                    __('manager.plugins.settings'),
                    null
                ),
            ] : [],
            parent::getActions($request, $actionArgs)
        );
    }

    public function manage($args, $request)
    {
        if ($request->getUserVar('verb') !== 'settings') {
            return parent::manage($args, $request);
        }

        $context = $request->getContext();
        if (!$context) {
            return parent::manage($args, $request);
        }

        require_once($this->getPluginPath() . '/SintaWidgetSettingsForm.php');
        $form = new SintaWidgetSettingsForm($this, $context->getId());
        if ($request->getUserVar('save')) {
            $form->readInputData();
            if ($form->validate()) {
                $form->execute();
                return new JSONMessage(true);
            }
        } else {
            $form->initData();
        }

        return new JSONMessage(true, $form->fetch($request));
    }

    public function getContents($templateMgr, $request = null)
    {
        $request = $request ?: Application::get()->getRequest();
        $context = $request->getContext();
        if (!$context) {
            return '';
        }

        $contextId = (int) $context->getId();
        $sintaId = trim((string) $this->getSetting($contextId, 'sintaId'));
        if (!preg_match('/^[0-9]{1,12}$/', $sintaId)) {
            return '';
        }

        $cacheHours = (int) $this->getSetting($contextId, 'cacheHours');
        if ($cacheHours < 1 || $cacheHours > 168) {
            $cacheHours = 6;
        }

        require_once($this->getPluginPath() . '/classes/SintaScraper.inc.php');
        $data = (new \SintaScraper())->getJournalData($sintaId, $cacheHours);
        $rankClass = '';
        $rankNumber = '';
        $rankLabel = '';
        if (!empty($data['rank']) && preg_match('/^S([1-6])$/i', $data['rank'], $matches)) {
            $rankClass = 's' . $matches[1];
            $rankNumber = $matches[1];
            $rankLabel = 'SINTA ' . $matches[1];
        }

        $templateStyle = $this->getSetting($contextId, 'templateStyle');
        if (!in_array($templateStyle, ['accreditation', 'compact', 'horizontal', 'vertical'], true)) {
            $templateStyle = 'accreditation';
        }
        $publisher = $context->getData('publisherInstitution');
        $affiliation = !empty($data['affiliation']) && is_string($data['affiliation'])
            ? $data['affiliation']
            : (is_string($publisher) ? $publisher : '');

        $templateMgr->assign([
            'sintaWidgetData' => $data,
            'sintaWidgetTemplateStyle' => $templateStyle,
            'sintaWidgetRankClass' => $rankClass,
            'sintaWidgetRankNumber' => $rankNumber,
            'sintaWidgetRankLabel' => $rankLabel,
            'sintaWidgetAffiliation' => $affiliation,
            'sintaWidgetCssUrl' => rtrim($request->getBaseUrl(), '/') . '/plugins/blocks/sintaWidget/css/sinta-widget.css?v=10',
            'sintaWidgetLogoUrl' => rtrim($request->getBaseUrl(), '/') . '/plugins/blocks/sintaWidget/sinta.png',
        ]);
        return parent::getContents($templateMgr, $request);
    }
}

if (!PKP_STRICT_MODE) {
    class_alias('\\APP\\plugins\\blocks\\sintaWidget\\SintaWidgetBlockPlugin', '\\SintaWidgetBlockPlugin');
}
