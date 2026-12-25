<?php

return [
    'prepare_updates_widget_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$updatesWidgetId = 'upd_' . bin2hex(random_bytes(5));

function du_resolve_api_url(): string
{
    if (defined('DISCORD_UPDATES_API_URL') && trim((string) DISCORD_UPDATES_API_URL) !== '') {
        return (string) DISCORD_UPDATES_API_URL;
    }

    $fallback = mvc_endpoint_url('discord_updates_api');
    $documentRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath((string) $_SERVER['DOCUMENT_ROOT']) : false;
    $apiFile = realpath(__DIR__ . DIRECTORY_SEPARATOR . 'discord-updates-api.php');

    if ($documentRoot === false || $apiFile === false) {
        return $fallback;
    }

    $normalizedRoot = str_replace('\\', '/', rtrim($documentRoot, '\\/'));
    $normalizedApi = str_replace('\\', '/', $apiFile);

    if (strpos($normalizedApi, $normalizedRoot) !== 0) {
        return $fallback;
    }

    $relativePath = trim(substr($normalizedApi, strlen($normalizedRoot)), '/');
    if ($relativePath === '') {
        return $fallback;
    }

    $segments = array_map('rawurlencode', explode('/', $relativePath));
    $urlPath = '/' . implode('/', $segments);
    return $urlPath;
}

$zonelyApiUrl = du_resolve_api_url();

function du_read_version_from_source($source, array $paths): string
{
    foreach ($paths as $path) {
        $value = $source;

        foreach ($path as $segment) {
            if (is_array($value) && array_key_exists($segment, $value)) {
                $value = $value[$segment];
                continue;
            }

            if (is_object($value) && isset($value->{$segment})) {
                $value = $value->{$segment};
                continue;
            }

            $value = null;
            break;
        }

        if (is_scalar($value)) {
            $version = trim((string) $value);
            if ($version !== '') {
                return $version;
            }
        }
    }

    return '';
}

function du_resolve_current_version(): string
{
    $paths = [
        ['version'],
        ['current_version'],
        ['app_version'],
        ['system_version'],
        ['site_version'],
        ['project_version'],
        ['app', 'version'],
        ['system', 'version'],
        ['site', 'version'],
        ['project', 'version'],
    ];

    $globalSources = [
        $GLOBALS['config'] ?? null,
        $GLOBALS['settings'] ?? null,
        $GLOBALS['siteConfig'] ?? null,
        $GLOBALS['appConfig'] ?? null,
        $GLOBALS['configuration'] ?? null,
    ];

    foreach ($globalSources as $source) {
        $version = du_read_version_from_source($source, $paths);
        if ($version !== '') {
            return $version;
        }
    }

    if (function_exists('config')) {
        $configKeys = [
            'version',
            'current_version',
            'app_version',
            'system_version',
            'site_version',
            'project_version',
            'app.version',
            'system.version',
            'site.version',
            'project.version',
        ];

        foreach ($configKeys as $key) {
            $value = config($key);
            if (is_scalar($value) && trim((string) $value) !== '') {
                return trim((string) $value);
            }
        }
    }

    $constantKeys = [
        'APP_VERSION',
        'SYSTEM_VERSION',
        'SITE_VERSION',
        'PROJECT_VERSION',
        'VERSION',
    ];

    foreach ($constantKeys as $constantKey) {
        if (defined($constantKey) && trim((string) constant($constantKey)) !== '') {
            return trim((string) constant($constantKey));
        }
    }

    return '';
}

$currentVersion = du_resolve_current_version();

function du_remote_json_get(string $url): array
{
    $ch = curl_init($url);

    if (!$ch) {
        return ['ok' => false, 'error' => 'cURL baslatilamadi.'];
    }

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 20,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_HTTPHEADER => [
            'Accept: application/json',
            'User-Agent: updates-widget/1.1',
        ],
    ]);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false) {
        return ['ok' => false, 'error' => $error ?: 'Istek basarisiz oldu.'];
    }

    $json = json_decode($response, true);
    if (!is_array($json)) {
        return [
            'ok' => false,
            'error' => 'Gecersiz JSON dondu. HTTP: ' . $status,
        ];
    }

    if ($status < 200 || $status >= 300) {
        return [
            'ok' => false,
            'error' => isset($json['error']) ? (string) $json['error'] : ('HTTP hata kodu: ' . $status),
            'data' => $json,
        ];
    }

    return [
        'ok' => true,
        'data' => $json,
    ];
}

function du_fetch_all_updates(string $apiUrl, int $pageLimit = 50, int $maxPages = 6): array
{
    $allUpdates = [];
    $before = '';
    $seenIds = [];
    $error = '';

    for ($page = 0; $page < $maxPages; $page++) {
        $url = $apiUrl . '?action=updates&limit=' . $pageLimit;
        if ($before !== '') {
            $url .= '&before=' . rawurlencode($before);
        }

        $res = du_remote_json_get($url);

        if (!$res['ok']) {
            if (empty($allUpdates)) {
                $error = (string) ($res['error'] ?? 'API erisilemedi.');
            }
            break;
        }

        $data = $res['data'];
        $updates = isset($data['updates']) && is_array($data['updates']) ? $data['updates'] : [];

        if (empty($updates)) {
            break;
        }

        foreach ($updates as $item) {
            if (!is_array($item)) {
                continue;
            }

            $id = isset($item['id']) ? (string) $item['id'] : '';
            if ($id !== '' && isset($seenIds[$id])) {
                continue;
            }

            if ($id !== '') {
                $seenIds[$id] = true;
            }

            $allUpdates[] = $item;
        }

        $hasMore = !empty($data['has_more']);
        $nextBefore = isset($data['next_before']) ? (string) $data['next_before'] : '';

        if (!$hasMore || $nextBefore === '') {
            break;
        }

        $before = $nextBefore;
    }

    return [
        'updates' => $allUpdates,
        'error' => $error,
    ];
}

function du_compare_versions(string $a, string $b): int
{
    $aParts = array_map('intval', explode('.', $a));
    $bParts = array_map('intval', explode('.', $b));
    $length = max(count($aParts), count($bParts));

    for ($i = 0; $i < $length; $i++) {
        $aVal = $aParts[$i] ?? 0;
        $bVal = $bParts[$i] ?? 0;

        if ($aVal > $bVal) {
            return 1;
        }

        if ($aVal < $bVal) {
            return -1;
        }
    }

    return 0;
}

function du_find_latest_version(array $updates): string
{
    foreach ($updates as $update) {
        if (!is_array($update)) {
            continue;
        }

        $version = isset($update['version']) ? trim((string) $update['version']) : '';
        if ($version !== '') {
            return $version;
        }
    }

    return '';
}

$updatesData = [];
$prefetchError = '';

$latestVersion = '';

$showConnectionError = false;

// Publication notes never determine the installed application version.

$isUpToDate = false;
if ($currentVersion !== '' && $latestVersion !== '') {
    $isUpToDate = du_compare_versions($currentVersion, $latestVersion) >= 0;
}
ZONELY_MVC_CODE,
    ],
    'value_updates_widget_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($updatesWidgetId, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'if_show_connection_error' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if ($showConnectionError):
ZONELY_MVC_CODE,
    ],
    'value_prefetch_error' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($prefetchError, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'else_admin_main_upgrades' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
else:
ZONELY_MVC_CODE,
    ],
    'end_if_admin_main_upgrades' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
