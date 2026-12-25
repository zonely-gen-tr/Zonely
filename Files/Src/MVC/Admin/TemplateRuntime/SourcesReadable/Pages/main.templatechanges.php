<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "templatechanges");
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');

if (!function_exists('zonely_template_sanitize_domain')) {
    function zonely_template_sanitize_domain($domain)
    {
        $domain = trim((string) $domain);
        $domain = strtolower($domain);
        $domain = preg_replace('~^https?://~', '', $domain);
        $domain = preg_replace('~^www\.~', '', $domain);
        $domain = preg_replace('~/.*$~', '', $domain);
        $domain = preg_replace('/[^a-z0-9\.\-]/', '', $domain);
        return $domain;
    }
}
if (!function_exists('zonely_template_sanitize_theme')) {
    function zonely_template_sanitize_theme($theme, $allowAll = false)
    {
        $theme = trim((string) $theme);
        $lower = strtolower($theme);
        if ($allowAll && ($lower === 'all' || $lower === '*')) {
            return 'all';
        }
        $theme = preg_replace('/[^a-zA-Z0-9_\-]/', '', $theme);
        return $theme !== '' ? $theme : (function_exists('mvc_theme_base_name') ? (string)mvc_theme_base_name() : '');
    }
}
if (!function_exists('zonely_template_detect_selected_theme')) {
    function zonely_template_detect_selected_theme($settings)
    {
      $selected = function_exists('mvc_active_theme_name')
        ? (string)mvc_active_theme_name()
        : (function_exists('mvc_theme_base_name') ? (string)mvc_theme_base_name() : '');
      return zonely_template_sanitize_theme($selected);
    }
}
$rawHost = $_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? 'localhost');
if (strpos($rawHost, ',') !== false) $rawHost = trim(explode(',', $rawHost)[0]);
$h = strtolower(trim($rawHost));
if (strpos($h, 'www.') === 0) $h = substr($h, 4);
$domainSafe = preg_replace('~[^a-z0-9\.\-]~', '-', $h);
$domainSafe = trim($domainSafe, '.-');
$host = strtolower($_SERVER['HTTP_HOST'] ?? '');
$initialDomain = $domainSafe;
$templatesRoot = __ROOT__ . "/Files/Templates";
$availableDomains = [];

if (is_dir($templatesRoot)) {
    foreach (scandir($templatesRoot) as $entry) {
        if ($entry === '.' || $entry === '..' || $entry === '_shared' || (isset($entry[0]) && $entry[0] === '.')) continue;
        $fullPath = $templatesRoot . DIRECTORY_SEPARATOR . $entry;
        if (is_dir($fullPath)) $availableDomains[] = $entry;
    }
}

$currentDomain = $domainSafe;
if (isset($_GET['domain'])) {
    $currentDomain = zonely_template_sanitize_domain($_GET['domain']);
}
if (!$currentDomain && !empty($availableDomains)) {
    $currentDomain = $availableDomains[0];
}
if (!$currentDomain && isset($_SERVER['HTTP_HOST'])) {
    $currentDomain = zonely_template_sanitize_domain($_SERVER['HTTP_HOST']);
}
if ($currentDomain !== '' && !in_array($currentDomain, $availableDomains, true)) {
    $availableDomains[] = $currentDomain;
}

sort($availableDomains);

$selectedTheme = zonely_template_detect_selected_theme(isset($getSettings) && is_array($getSettings) ? $getSettings : []);
$currentTheme = $selectedTheme;
if (isset($_GET['theme'])) {
    $currentTheme = zonely_template_sanitize_theme($_GET['theme'], true);
}
$currentScope = 'site';
if (isset($_GET['scope'])) {
    $scopeInput = strtolower(trim((string)$_GET['scope']));
    if (in_array($scopeInput, ['site', 'admin'], true)) {
        $currentScope = $scopeInput;
    }
}

$domainsJson = htmlspecialchars(json_encode($availableDomains, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8');
$listUrl     = htmlspecialchars(getControllers("Templates", "TemplatesChangesListController"), ENT_QUOTES, 'UTF-8');
$updateUrl   = htmlspecialchars(getControllers("Templates", "TemplatesUpdateController"), ENT_QUOTES, 'UTF-8');
$diffUrl     = htmlspecialchars(getControllers("Templates", "TemplatesDiffController"), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_list_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $listUrl;
ZONELY_MVC_CODE,
    ],
    'value_update_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $updateUrl;
ZONELY_MVC_CODE,
    ],
    'value_diff_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $diffUrl;
ZONELY_MVC_CODE,
    ],
    'value_current_domain' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($currentDomain, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_current_theme' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($currentTheme, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_current_scope' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($currentScope, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_current_scope_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $currentScope === 'site' ? 'btn-primary' : 'btn-light-primary';
ZONELY_MVC_CODE,
    ],
    'value_current_scope_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $currentScope === 'admin' ? 'btn-primary' : 'btn-light-primary';
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('updateTemplates');
ZONELY_MVC_CODE,
    ],
];
