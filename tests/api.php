<?php
require_once dirname(__DIR__) . '/classes/SintaScraper.inc.php';

class SintaWidgetTestClient extends SintaScraper {
    public $response;
    public $requests = 0;
    public $directory;

    protected function fetchUrl($url) {
        $this->requests++;
        if ($url !== self::API_BASE_URL . '831') {
            throw new Exception('Unexpected endpoint');
        }
        return $this->response;
    }

    protected function getCacheDirectory() {
        return $this->directory;
    }
}

class SintaWidgetLiveClient extends SintaScraper {
    public $directory;

    protected function getCacheDirectory() {
        return $this->directory;
    }
}

function checkWidget($condition, $message) {
    if (!$condition) {
        throw new Exception($message);
    }
}

$directory = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'sinta-widget-test-' . uniqid('', true);
checkWidget(mkdir($directory, 0700), 'Could not create test directory');
$client = new SintaWidgetTestClient();
$client->directory = $directory;
$client->response = json_encode(array('status' => 200, 'data' => array(
    'name' => 'Test Journal', 'publisher' => 'University', 'accreditation' => 'Sinta 2',
    'p_issn' => '12345678', 'e_issn' => '1234567X',
    'stats' => array('google_citations' => 0, 'impact_factor' => '1.25'),
)));
try {
    $result = $client->getJournalData('831', 6);
    checkWidget($result['rank'] === 'S2' && $result['citations'] === '0', 'API values not mapped');
    checkWidget($result['hIndex'] === '' && $result['impact'] === '1.25', 'Metric handling incorrect');
    $client->response = false;
    checkWidget($client->getJournalData('831', 6)['fromCache'] === true && $client->requests === 1, 'Fresh cache not used');
    touch($directory . '/sinta_831.json', time() - 86400);
    clearstatcache(true, $directory . '/sinta_831.json');
    $stale = $client->getJournalData('831', 6);
    checkWidget(!empty($stale['stale']) && $stale['name'] === 'Test Journal', 'Stale cache not retained');
    $client->getJournalData('831', 6);
    checkWidget($client->requests === 2, 'Failed request was not throttled');
    checkWidget(!empty($client->getJournalData('../831')['error']), 'Invalid ID accepted');
    echo "API mapping, cache and failure fallback OK\n";
    if (in_array('--live', $argv, true)) {
        unlink($directory . '/sinta_831.json');
        unlink($directory . '/sinta_831.json.retry');
        $live = new SintaWidgetLiveClient();
        $live->directory = $directory;
        $result = $live->getJournalData('831', 6);
        checkWidget(empty($result['error']) && $result['name'] !== '', 'Live API request failed');
        echo "Live API response OK: " . $result['name'] . "\n";
    }
} finally {
    foreach (array('sinta_831.json', 'sinta_831.json.retry') as $file) {
        if (is_file($directory . DIRECTORY_SEPARATOR . $file)) {
            unlink($directory . DIRECTORY_SEPARATOR . $file);
        }
    }
    rmdir($directory);
}
