<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "templates");
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');

if (!function_exists('zonely_outdated_templates_sanitize_domain')) {
    function zonely_outdated_templates_sanitize_domain($domain)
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
if (!function_exists('zonely_outdated_templates_sanitize_theme')) {
    function zonely_outdated_templates_sanitize_theme($theme, $allowAll = false)
    {
        $theme = trim((string)$theme);
        $lower = strtolower($theme);
        if ($allowAll && ($lower === 'all' || $lower === '*')) {
            return 'all';
        }
        $theme = preg_replace('/[^a-zA-Z0-9_\-]/', '', $theme);
        return $theme !== '' ? $theme : (function_exists('mvc_theme_base_name') ? (string)mvc_theme_base_name() : '');
    }
}
if (!function_exists('zonely_outdated_templates_detect_theme')) {
    function zonely_outdated_templates_detect_theme($settings)
    {
      $selected = function_exists('mvc_active_theme_name')
        ? (string)mvc_active_theme_name()
        : (function_exists('mvc_theme_base_name') ? (string)mvc_theme_base_name() : '');
      return zonely_outdated_templates_sanitize_theme($selected);
    }
}

$rawHost = $_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? 'localhost');
if (strpos($rawHost, ',') !== false) {
    $rawHost = trim((string)explode(',', $rawHost)[0]);
}
$safeHost = zonely_outdated_templates_sanitize_domain($rawHost);

$templatesRoot = __ROOT__ . "/Files/Templates";
$availableDomains = [];
if (is_dir($templatesRoot)) {
    foreach (scandir($templatesRoot) as $entry) {
        if ($entry === '.' || $entry === '..' || $entry === '_shared' || strpos($entry, '.') === 0) {
            continue;
        }
        $fullPath = $templatesRoot . DIRECTORY_SEPARATOR . $entry;
        if (is_dir($fullPath)) {
            $availableDomains[] = $entry;
        }
    }
}

$settingsDomain = '';
if (isset($getSettings) && is_array($getSettings)) {
    if (!empty($getSettings['siteURL'])) {
        $settingsDomain = zonely_outdated_templates_sanitize_domain($getSettings['siteURL']);
    }
    if ($settingsDomain === '' && !empty($getSettings['siteurl'])) {
        $settingsDomain = zonely_outdated_templates_sanitize_domain($getSettings['siteurl']);
    }
}

$stateDomain = '';
$accountId = isset($getAccount['id']) ? (int)$getAccount['id'] : 0;
$statePath = $templatesRoot . DIRECTORY_SEPARATOR . '.sftp-access.json';
if ($accountId > 0 && is_file($statePath)) {
    $rawState = @file_get_contents($statePath);
    $decodedState = json_decode((string)$rawState, true);
    if (is_array($decodedState)) {
        $latestTs = 0;
        foreach ($decodedState as $stateKey => $stateEntry) {
            if (!is_array($stateEntry)) {
                continue;
            }
            $stateAccountId = 0;
            $keyText = (string)$stateKey;
            if (strpos($keyText, ':') !== false) {
                $parts = explode(':', $keyText, 2);
                $stateAccountId = (int)($parts[0] ?? 0);
            } elseif (is_numeric($keyText)) {
                $stateAccountId = (int)$keyText;
            }
            if ($stateAccountId !== $accountId) {
                continue;
            }
            $candidateDomain = zonely_outdated_templates_sanitize_domain($stateEntry['domain'] ?? '');
            if ($candidateDomain === '') {
                continue;
            }
            $updatedAt = isset($stateEntry['updatedAt']) ? strtotime((string)$stateEntry['updatedAt']) : 0;
            $updatedAt = is_int($updatedAt) ? $updatedAt : 0;
            if ($stateDomain === '' || $updatedAt >= $latestTs) {
                $stateDomain = $candidateDomain;
                $latestTs = $updatedAt;
            }
        }
    }
}

$currentDomain = '';
if (isset($_GET['domain'])) {
    $currentDomain = zonely_outdated_templates_sanitize_domain($_GET['domain']);
}
if ($currentDomain === '') {
    $currentDomain = $settingsDomain;
}
if ($currentDomain === '') {
    $currentDomain = $stateDomain;
}
if ($currentDomain === '') {
    $currentDomain = $safeHost;
}
if ($currentDomain === '' && !empty($availableDomains)) {
    $currentDomain = (string)$availableDomains[0];
}
if ($currentDomain !== '' && !in_array($currentDomain, $availableDomains, true)) {
    $availableDomains[] = $currentDomain;
}

$availableThemesByLower = [];
$baseThemeName = function_exists('mvc_theme_base_name') ? (string)mvc_theme_base_name() : '';
if ($baseThemeName !== '') $availableThemesByLower[strtolower($baseThemeName)] = $baseThemeName;
$coreThemesRoots = [__ROOT__ . "/Files/Src/Views/Themes", __ROOT__ . "/Files/Views/Themes"];
foreach ($coreThemesRoots as $themesRoot) {
    if (!is_dir($themesRoot)) continue;
    foreach (scandir($themesRoot) as $entry) {
        if ($entry === '.' || $entry === '..' || strcasecmp($entry, 'Drawers') === 0) continue;
        $fullPath = $themesRoot . DIRECTORY_SEPARATOR . $entry;
        if (!is_dir($fullPath)) continue;
        $manifest = is_file($fullPath . '/theme.json') ? json_decode((string)@file_get_contents($fullPath . '/theme.json'), true) : [];
        $source = is_array($manifest) ? strtolower(trim((string)($manifest['source'] ?? ''))) : '';
        // Tenant-created packages never become platform/core themes just because they were copied here in an old install.
        if (in_array($source, ['created', 'zip', 'domain', 'custom'], true)) continue;
        $safeTheme = zonely_outdated_templates_sanitize_theme($entry);
        if ($safeTheme !== '') $availableThemesByLower[strtolower($safeTheme)] = $safeTheme;
    }
    break;
}

$sharedThemesRoot = __ROOT__ . '/Files/Templates/_shared/Views/Themes';
if (is_dir($sharedThemesRoot)) {
    foreach (scandir($sharedThemesRoot) as $entry) {
        if ($entry === '.' || $entry === '..' || strcasecmp($entry, 'Drawers') === 0) continue;
        $fullPath = $sharedThemesRoot . DIRECTORY_SEPARATOR . $entry;
        if (!is_dir($fullPath)) continue;
        $manifest = is_file($fullPath . '/theme.json') ? json_decode((string)@file_get_contents($fullPath . '/theme.json'), true) : [];
        $isPublic = is_array($manifest) && (!empty($manifest['public']) || strtolower((string)($manifest['visibility'] ?? '')) === 'public');
        if (!$isPublic) continue;
        $safeTheme = zonely_outdated_templates_sanitize_theme($entry);
        if ($safeTheme !== '') $availableThemesByLower[strtolower($safeTheme)] = $safeTheme;
    }
}

$domainThemesRoot = $currentDomain !== '' ? (__ROOT__ . '/Files/Templates/' . $currentDomain . '/Views/Themes') : '';
if ($domainThemesRoot !== '' && is_dir($domainThemesRoot)) {
    foreach (scandir($domainThemesRoot) as $entry) {
        if ($entry === '.' || $entry === '..' || strcasecmp($entry, 'Drawers') === 0) continue;
        $fullPath = $domainThemesRoot . DIRECTORY_SEPARATOR . $entry;
        if (!is_dir($fullPath) || !is_file($fullPath . '/theme.json')) continue;
        $manifest = json_decode((string)@file_get_contents($fullPath . '/theme.json'), true);
        $owner = is_array($manifest) ? strtolower(trim((string)($manifest['ownerDomain'] ?? $manifest['domain'] ?? ''))) : '';
        $source = is_array($manifest) ? strtolower(trim((string)($manifest['source'] ?? ''))) : '';
        $ownedCustom = ($owner !== '' && $owner === strtolower($currentDomain)) || in_array($source, ['created', 'zip', 'domain', 'custom'], true);
        $isPrivate = is_array($manifest) && !empty($manifest) && empty($manifest['public'])
            && strtolower((string)($manifest['visibility'] ?? 'private')) !== 'public' && $ownedCustom;
        if (!$isPrivate) continue;
        $safeTheme = zonely_outdated_templates_sanitize_theme($entry);
        if ($safeTheme !== '') $availableThemesByLower[strtolower($safeTheme)] = $safeTheme;
    }
}

$availableThemes = array_values($availableThemesByLower);
usort($availableThemes, 'strnatcasecmp');

$currentTheme = zonely_outdated_templates_detect_theme(isset($getSettings) && is_array($getSettings) ? $getSettings : []);
if (isset($_GET['theme'])) {
    $currentTheme = zonely_outdated_templates_sanitize_theme($_GET['theme'], true);
}
if ($currentTheme !== 'all' && !in_array($currentTheme, $availableThemes, true)) {
    $currentTheme = !empty($availableThemes) ? $availableThemes[0] : $baseThemeName;
}
$currentScope = 'site';
if (isset($_GET['scope'])) {
    $scopeInput = strtolower(trim((string)$_GET['scope']));
    if (in_array($scopeInput, ['site', 'admin'], true)) {
        $currentScope = $scopeInput;
    }
}

$listUrl = htmlspecialchars(getControllers("Templates", "TemplatesOutdatedTemplatesListController"), ENT_QUOTES, 'UTF-8');
$reloadUrl = htmlspecialchars(getControllers("Templates", "TemplatesOutdatedTemplatesReloadController"), ENT_QUOTES, 'UTF-8');
$diffUrl = htmlspecialchars(getControllers("Templates", "TemplatesDiffController"), ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_list_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $listUrl;
ZONELY_MVC_CODE,
    ],
    'value_reload_url' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $reloadUrl;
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
    'value_current_theme_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $currentTheme === 'all' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'loop_foreach_available_themes_as_theme_option' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
foreach ($availableThemes as $themeOption):
ZONELY_MVC_CODE,
    ],
    'value_theme_option' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($themeOption, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'value_theme_option_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo strcasecmp($themeOption, $currentTheme) === 0 ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_theme_option_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($themeOption, ENT_QUOTES, 'UTF-8');
ZONELY_MVC_CODE,
    ],
    'end_loop_admin_main_outdateds' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endforeach;
ZONELY_MVC_CODE,
    ],
    'value_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $csrf->input('updateTemplates');
ZONELY_MVC_CODE,
    ],
];
