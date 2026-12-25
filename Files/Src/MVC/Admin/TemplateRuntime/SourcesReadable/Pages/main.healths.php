<?php

return [
    'prepare_domain' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "templates");

if (!function_exists('zonely_health_sanitize_domain')) {
    function zonely_health_sanitize_domain($domain)
    {
        $domain = trim((string)$domain);
        $domain = strtolower($domain);
        $domain = preg_replace('~^https?://~', '', $domain);
        $domain = preg_replace('~^www\.~', '', $domain);
        $domain = preg_replace('~/.*$~', '', $domain);
        $domain = preg_replace('/[^a-z0-9\.\-]/', '', $domain);
        return $domain;
    }
}

$templatesRoot = __ROOT__ . "/Files/Templates";
$availableDomains = [];
if (is_dir($templatesRoot)) {
    foreach (scandir($templatesRoot) as $entry) {
        if ($entry === '.' || $entry === '..' || $entry === '_shared') {
            continue;
        }
        if (isset($entry[0]) && $entry[0] === '.') {
            continue;
        }
        $fullPath = $templatesRoot . DIRECTORY_SEPARATOR . $entry;
        if (is_dir($fullPath)) {
            $availableDomains[] = $entry;
        }
    }
}

$host = $_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? '');
if (strpos((string)$host, ',') !== false) {
    $host = trim(explode(',', (string)$host)[0]);
}
$currentDomain = zonely_health_sanitize_domain($host);
if ($currentDomain === '' && !empty($availableDomains)) {
    $currentDomain = (string)$availableDomains[0];
}
if ($currentDomain !== '' && !in_array($currentDomain, $availableDomains, true)) {
    $availableDomains[] = $currentDomain;
}
sort($availableDomains);

$modulesHealthUrl = htmlspecialchars(getControllers("Templates", "TemplatesModulesHealthController"), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_modules_health_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $modulesHealthUrl;
ZONELY_MVC_CODE,
    ],
    'value_current_domain' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($currentDomain, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
];
