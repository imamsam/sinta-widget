<?php
/**
 * @file plugins/blocks/sintaWidget/index.php
 * @brief Wrapper for the SINTA Widget block plugin.
 */

// OJS 3.4+ uses namespaced plugin classes. OJS 3.1-3.3 uses the legacy
// .inc.php loader. Keep both entry paths so one package supports OJS 3.x.
if (class_exists('\\PKP\\plugins\\BlockPlugin')) {
    require_once('SintaWidgetBlockPlugin.php');
    return new \APP\plugins\blocks\sintaWidget\SintaWidgetBlockPlugin();
}

require_once('SintaWidgetBlockPlugin.inc.php');
return new SintaWidgetBlockPlugin();
