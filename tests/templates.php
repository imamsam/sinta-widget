<?php

$root = dirname(dirname(dirname(dirname(__DIR__))));
require_once $root . '/lib/pkp/lib/vendor/smarty/smarty/libs/Smarty.class.php';

$smarty = new Smarty();
$smarty->setCompileDir(sys_get_temp_dir());
$smarty->registerPlugin('function', 'translate', function ($params) {
    return htmlspecialchars($params['key'], ENT_QUOTES, 'UTF-8');
});
$smarty->assign(array(
    'sintaWidgetCssUrl' => '/widget.css',
    'sintaWidgetLogoUrl' => '/sinta.png',
    'sintaWidgetRankClass' => 's1',
    'sintaWidgetRankNumber' => '1',
    'sintaWidgetRankLabel' => 'SINTA 1',
    'sintaWidgetAffiliation' => 'University',
    'sintaWidgetData' => array(
        'error' => false, 'name' => 'Journal <Test>', 'rank' => 'S1',
        'pIssn' => '12345678', 'eIssn' => '', 'citations' => '0',
        'impact' => '1.25', 'hIndex' => '', 'url' => 'https://sinta.example/profile/1',
    ),
));
$template = dirname(__DIR__) . '/templates/block.tpl';
foreach (array('accreditation', 'compact', 'horizontal', 'vertical') as $style) {
    $smarty->assign('sintaWidgetTemplateStyle', $style);
    $html = $smarty->fetch($template);
    if (strpos($html, 'sinta-widget--' . $style) === false || strpos($html, 'Journal &lt;Test&gt;') === false || strpos($html, 'H-Index') !== false) {
        throw new Exception('Invalid output for ' . $style);
    }
    if ($style === 'horizontal' && (strpos($html, 'sinta-widget__horizontal-metric') === false || strpos($html, '>0</strong>') === false || strpos($html, '1.25') === false)) {
        throw new Exception('Horizontal metrics missing');
    }
    if ($style === 'vertical' && (strpos($html, 'sinta-widget__vertical-metric') === false || strpos($html, '>0</strong>') === false || strpos($html, '1.25') === false)) {
        throw new Exception('Vertical metrics missing');
    }
}
$data = $smarty->getTemplateVars('sintaWidgetData');
$data['hIndex'] = '0';
$smarty->assign('sintaWidgetData', $data);
if (strpos($smarty->fetch($template), 'H-Index') === false) {
    throw new Exception('H-Index zero should be displayed');
}
echo "All widget templates render correctly\n";
