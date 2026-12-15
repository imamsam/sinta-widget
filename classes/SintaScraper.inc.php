<?php
/**
 * @file plugins/blocks/sintaWidget/classes/SintaScraper.inc.php
 *
 * Anycast SINTA journal API client with filesystem caching.
 */

class SintaScraper {

    const SINTA_BASE_URL = 'https://sinta.kemdiktisaintek.go.id/journals/profile/';
    const API_BASE_URL = 'https://sinta.anycast.id/api/sinta/journals/';
    const MAX_RESPONSE_BYTES = 1048576;
    const CACHE_SCHEMA_VERSION = 2;
    const RETRY_INTERVAL = 900;

    public function getJournalData($sintaId, $cacheHours = 6) {
        $sintaId = (string) $sintaId;
        if (!preg_match('/^[0-9]{1,12}$/', $sintaId)) {
            return array('error' => true, 'name' => '');
        }
        $cacheFile = $this->getCacheFile($sintaId);
        $failureFile = $cacheFile . '.retry';
        $cacheMaxAge = max(1, (int) $cacheHours) * 3600;

        if (is_file($cacheFile) && (time() - filemtime($cacheFile) < $cacheMaxAge)) {
            $cached = @file_get_contents($cacheFile);
            $data = is_string($cached) ? json_decode($cached, true) : null;
            if (is_array($data) && isset($data['sintaId']) && (string) $data['sintaId'] === $sintaId && !empty($data['name']) && empty($data['error']) && isset($data['schemaVersion']) && (int) $data['schemaVersion'] === self::CACHE_SCHEMA_VERSION) {
                $data['fromCache'] = true;
                return $data;
            }
        }

        if (is_file($failureFile) && (time() - filemtime($failureFile) < self::RETRY_INTERVAL)) {
            return $this->getStaleOrUnavailable($cacheFile, $sintaId);
        }

        $response = $this->fetchUrl(self::API_BASE_URL . rawurlencode($sintaId));
        if ($response !== false) {
            $data = $this->parseApiResponse($response, $sintaId);

            if ($data !== false) {
                $data['fetchedAt'] = time();
                $data['fromCache'] = false;
                $data['schemaVersion'] = self::CACHE_SCHEMA_VERSION;

                $dir = dirname($cacheFile);
                if (!is_dir($dir)) {
                    @mkdir($dir, 0755, true);
                }

                @file_put_contents(
                    $cacheFile,
                    json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    LOCK_EX
                );

                if (is_file($failureFile)) {
                    @unlink($failureFile);
                }

                return $data;
            }
        }

        $dir = dirname($cacheFile);
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        @file_put_contents($failureFile, (string) time(), LOCK_EX);
        return $this->getStaleOrUnavailable($cacheFile, $sintaId);
    }

    protected function getStaleOrUnavailable($cacheFile, $sintaId) {
        if (is_file($cacheFile)) {
            $cached = @file_get_contents($cacheFile);
            $data = is_string($cached) ? json_decode($cached, true) : null;
            if (is_array($data) && isset($data['sintaId']) && (string) $data['sintaId'] === (string) $sintaId && !empty($data['name']) && empty($data['error'])) {
                $data['fromCache'] = true;
                $data['stale'] = true;
                return $data;
            }
        }

        return array(
            'sintaId' => (string) $sintaId,
            'name' => '',
            'rank' => '',
            'citations' => '',
            'hIndex' => '',
            'impact' => '',
            'pIssn' => '',
            'eIssn' => '',
            'affiliation' => '',
            'url' => self::SINTA_BASE_URL . rawurlencode((string) $sintaId),
            'error' => true,
            'fromCache' => false
        );
    }

    protected function parseApiResponse($response, $sintaId) {
        $envelope = json_decode($response, true);
        if (!is_array($envelope) || !isset($envelope['status']) || (int) $envelope['status'] !== 200 || !isset($envelope['data']) || !is_array($envelope['data'])) {
            return false;
        }
        $profile = $envelope['data'];
        if (!isset($profile['name']) || !is_string($profile['name']) || trim($profile['name']) === '') {
            return false;
        }
        $stats = isset($profile['stats']) && is_array($profile['stats']) ? $profile['stats'] : array();
        $rank = $this->apiValue($profile, 'accreditation');
        $rank = preg_match('/^\s*(?:sinta\s*|s\s*)([1-6])\s*$/i', $rank, $match) ? 'S' . $match[1] : '';
        return array(
            'sintaId' => (string) $sintaId,
            'name' => $this->apiValue($profile, 'name'),
            'affiliation' => $this->apiValue($profile, 'publisher'),
            'rank' => $rank,
            'citations' => $this->apiMetric($stats, 'google_citations'),
            'hIndex' => $this->apiMetric($stats, 'h_index'),
            'impact' => $this->apiMetric($stats, 'impact_factor'),
            'pIssn' => $this->apiValue($profile, 'p_issn'),
            'eIssn' => $this->apiValue($profile, 'e_issn'),
            'url' => self::SINTA_BASE_URL . rawurlencode((string) $sintaId),
            'error' => false,
        );
    }

    protected function apiValue($data, $key) {
        return isset($data[$key]) && is_string($data[$key]) ? trim($data[$key]) : '';
    }

    protected function apiMetric($data, $key) {
        if (!isset($data[$key]) || (!is_string($data[$key]) && !is_int($data[$key]) && !is_float($data[$key]))) {
            return '';
        }
        $value = trim((string) $data[$key]);
        return preg_match('/^[0-9]+(?:[.,][0-9]+)*$/', $value) ? $value : '';
    }

    protected function fetchUrl($url) {
        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            $responseBody = '';
            curl_setopt_array($ch, array(
                CURLOPT_RETURNTRANSFER => false,
                // The source URL is fixed to the API. Do not allow a remote
                // redirect to turn this server-side request into an SSRF hop.
                CURLOPT_FOLLOWLOCATION => false,
                CURLOPT_CONNECTTIMEOUT => 8,
                CURLOPT_TIMEOUT => 12,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
                CURLOPT_USERAGENT => 'OJS SintaWidget/1.0 (+public journal widget)',
                CURLOPT_HTTPHEADER => array(
                    'Accept: application/json'
                ),
                CURLOPT_WRITEFUNCTION => function ($handle, $chunk) use (&$responseBody) {
                    if (strlen($responseBody) + strlen($chunk) > self::MAX_RESPONSE_BYTES) {
                        return 0;
                    }
                    $responseBody .= $chunk;
                    return strlen($chunk);
                },
            ));

            if (defined('CURLOPT_PROTOCOLS')) {
                curl_setopt($ch, CURLOPT_PROTOCOLS, CURLPROTO_HTTPS);
            }
            if (defined('CURLOPT_REDIR_PROTOCOLS')) {
                curl_setopt($ch, CURLOPT_REDIR_PROTOCOLS, CURLPROTO_HTTPS);
            }

            $completed = curl_exec($ch);
            $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($completed !== false && $status >= 200 && $status < 300) {
                return $responseBody;
            }

            return false;
        }

        $context = stream_context_create(array(
            'http' => array(
                'method' => 'GET',
                'timeout' => 12,
                'follow_location' => 0,
                'max_redirects' => 0,
                'header' => "User-Agent: OJS SintaWidget/1.0\r\nAccept: application/json\r\n"
            ),
            'ssl' => array(
                'verify_peer' => true,
                'verify_peer_name' => true,
            ),
        ));

        // Read the stream incrementally. file_get_contents() would allocate
        // the entire remote response before its size could be checked.
        $stream = @fopen($url, 'rb', false, $context);
        if (!$stream) {
            return false;
        }

        $body = '';
        while (!feof($stream)) {
            $chunk = fread($stream, 8192);
            if ($chunk === false || strlen($body) + strlen($chunk) > self::MAX_RESPONSE_BYTES) {
                fclose($stream);
                return false;
            }
            $body .= $chunk;
        }
        fclose($stream);

        $headers = isset($http_response_header) && is_array($http_response_header)
            ? $http_response_header
            : array();
        if (empty($headers) || !preg_match('/^HTTP\/\S+\s+2\d\d\b/', (string) $headers[0])) {
            return false;
        }

        return $body;
    }

    protected function getCacheFile($sintaId) {
        $dir = $this->getCacheDirectory();
        return $dir . DIRECTORY_SEPARATOR . 'sinta_' . preg_replace('/[^0-9]/', '', (string) $sintaId) . '.json';
    }

    public static function clearCache($sintaId = '') {
        $scraper = new self();
        $base = $scraper->getCacheDirectory();

        if ($sintaId !== '') {
            $file = $base . '/sinta_' . preg_replace('/[^0-9]/', '', (string) $sintaId) . '.json';
            if (is_file($file)) {
                @unlink($file);
            }
            return;
        }

        if (is_dir($base)) {
            foreach (glob($base . '/sinta_*.json') as $file) {
                @unlink($file);
            }
        }
    }

    /**
     * OJS 3.1-3.3 exposes CacheManager as a legacy global class; newer OJS
     * releases use namespaced core classes. Core's cache directory is stable
     * across both architectures and avoids loading a version-specific class.
     */
    protected function getCacheDirectory() {
        if (class_exists('\\PKP\\core\\Core')) {
            return \PKP\core\Core::getBaseDir() . DIRECTORY_SEPARATOR . 'cache' . DIRECTORY_SEPARATOR . 'sintaWidget';
        }
        if (class_exists('Core')) {
            return Core::getBaseDir() . DIRECTORY_SEPARATOR . 'cache' . DIRECTORY_SEPARATOR . 'sintaWidget';
        }
        return dirname(dirname(dirname(dirname(__DIR__)))) . DIRECTORY_SEPARATOR . 'cache' . DIRECTORY_SEPARATOR . 'sintaWidget';
    }
}
