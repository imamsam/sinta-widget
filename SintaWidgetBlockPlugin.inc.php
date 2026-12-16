<?php
/**
 * @file plugins/blocks/sintaWidget/SintaWidgetBlockPlugin.inc.php
 *
 * SINTA Journal Widget for OJS 3.3.
 *
 * This plugin retrieves journal profiles from the Anycast SINTA API and
 * caches the result locally.
 */

import('lib.pkp.classes.plugins.BlockPlugin');
import('lib.pkp.classes.core.JSONMessage');
class SintaWidgetBlockPlugin extends BlockPlugin {
    /**
     * Build a plugin template resource for both legacy OJS 3.1 and OJS 3.2+.
     */
    function getSintaWidgetTemplateResource($template) {
        if (method_exists($this, 'getTemplateResource')) {
            return $this->getTemplateResource($template);
        }
        // OJS 3.1 registers the plugin directory rather than its templates directory.
        return $this->getTemplateResourceName() . ':templates/' . $template;
    }
    /**
     * Install journal-specific defaults when a journal is created.
     *
     * @return string
     */
    function getContextSpecificPluginSettingsFile() {
        return $this->getPluginPath() . '/settings.xml';
    }

    /** @copydoc Plugin::getDisplayName() */
    function getDisplayName() {
        return __('plugins.block.sintaWidget.displayName');
    }

    /** @copydoc Plugin::getDescription() */
    function getDescription() {
        return __('plugins.block.sintaWidget.description');
    }

    /** @copydoc Plugin::getActions() */
    function getActions($request, $actionArgs) {
        $router = $request->getRouter();
        import('lib.pkp.classes.linkAction.request.AjaxModal');

        return array_merge(
            $this->getEnabled() ? array(
                new LinkAction(
                    'settings',
                    new AjaxModal(
                        $router->url($request, null, null, 'manage', null, array(
                            'verb' => 'settings',
                            'plugin' => $this->getName(),
                            'category' => 'blocks',
                        )),
                        $this->getDisplayName()
                    ),
                    __('manager.plugins.settings'),
                    null
                ),
            ) : array(),
            parent::getActions($request, $actionArgs)
        );
    }

    /**
     * OJS 3.3 invokes plugin management actions as manage($args, $request).
     * The action verb is supplied as a request variable, not as a method
     * argument. Keeping this signature prevents the plugin manager's AJAX
     * modal from failing with an argument-count error.
     */
    function manage($args, $request) {
        switch ($request->getUserVar('verb')) {
            case 'settings':
                $context = method_exists($request, 'getContext') ? $request->getContext() : $request->getJournal();
                if (!$context) {
                    return parent::manage($args, $request);
                }

                AppLocale::requireComponents(LOCALE_COMPONENT_APP_COMMON, LOCALE_COMPONENT_PKP_MANAGER);
                $this->import('SintaWidgetSettingsForm');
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

        return parent::manage($args, $request);
    }

    function getContents($templateMgr, $request = null) {
        if (!$request) {
            $request = Application::get()->getRequest();
        }

        $context = method_exists($request, 'getContext') ? $request->getContext() : $request->getJournal();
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

        // This is the only runtime path which can request the Anycast API.
        // Plugin discovery, enablement, and Settings never call this method.
        $this->import('classes.SintaScraper');
        $scraper = new SintaScraper();
        $data = $scraper->getJournalData($sintaId, $cacheHours);

        $templateStyle = $this->getSetting($contextId, 'templateStyle');
        if (!in_array($templateStyle, array('accreditation', 'compact', 'horizontal', 'vertical'))) {
            $templateStyle = 'accreditation';
        }

        $rankClass = '';
        $rankNumber = '';
        $rankLabel = '';
        if (!empty($data['rank']) && preg_match('/^S([1-6])$/i', $data['rank'], $matches)) {
            $rankClass = 's' . $matches[1];
            $rankNumber = $matches[1];
            $rankLabel = 'SINTA ' . $matches[1];
        }

        // Older OJS journal installations can store publisherInstitution as a
        // scalar rather than a localized array. Do not call getLocalizedData()
        // on it: that would make the entire sidebar fail under PHP 8.
        $publisher = method_exists($context, 'getData')
            ? $context->getData('publisherInstitution')
            : $context->getSetting('publisherInstitution');
        if (!is_string($publisher)) {
            $publisher = '';
        }
        $affiliation = !empty($data['affiliation']) && is_string($data['affiliation'])
            ? $data['affiliation']
            : $publisher;

        $templateMgr->assign(array(
            'sintaWidgetData' => $data,
            'sintaWidgetTemplateStyle' => $templateStyle,
            'sintaWidgetRankClass' => $rankClass,
            'sintaWidgetRankNumber' => $rankNumber,
            'sintaWidgetRankLabel' => $rankLabel,
            'sintaWidgetAffiliation' => $affiliation,
            'sintaWidgetCssUrl' => rtrim($request->getBaseUrl(), '/') . '/plugins/blocks/sintaWidget/css/sinta-widget.css?v=10',
            'sintaWidgetLogoUrl' => rtrim($request->getBaseUrl(), '/') . '/plugins/blocks/sintaWidget/sinta.png',
        ));

        return $templateMgr->fetch($this->getSintaWidgetTemplateResource($this->getBlockTemplateFilename()));
    }
}
