<?php

require_once __DIR__ . '/../I18n/Runtime.php';

if (!defined('ZONELY_MVC_RUNTIME_OVERRIDE_READY')) {
    define('ZONELY_MVC_RUNTIME_OVERRIDE_READY', true);

    require_once __ROOT__ . '/Files/Src/MVC/bootstrap.php';
    if (is_file(__ROOT__ . '/Files/Src/MVC/Admin/bootstrap.php')) {
        require_once __ROOT__ . '/Files/Src/MVC/Admin/bootstrap.php';
    }
}

if (!function_exists('zonely_mvc_protect_script_blocks')) {
    function zonely_mvc_protect_script_blocks($html, &$blocks)
    {
        $html = (string) $html;
        $blocks = array();
        if ($html === '' || stripos($html, '<script') === false)
            return $html;

        $out = '';
        $cursor = 0;
        $length = strlen($html);
        $index = 0;

        while ($cursor < $length) {
            $start = stripos($html, '<script', $cursor);
            if ($start === false)
                break;

            $boundaryPos = $start + 7;
            if ($boundaryPos < $length && preg_match('/[A-Za-z0-9:_-]/', $html[$boundaryPos])) {
                $out .= substr($html, $cursor, $boundaryPos - $cursor);
                $cursor = $boundaryPos;
                continue;
            }

            $openEnd = strpos($html, '>', $boundaryPos);
            if ($openEnd === false)
                break;

            $closeStart = stripos($html, '</script', $openEnd + 1);
            if ($closeStart === false)
                break;
            $closeEnd = strpos($html, '>', $closeStart + 8);
            if ($closeEnd === false)
                break;

            $out .= substr($html, $cursor, $start - $cursor);
            $block = substr($html, $start, $closeEnd - $start + 1);
            $token = '__ZONELY_SCRIPT_GUARD_' . $index . '_' . substr(hash('sha256', $block . "\0" . $index), 0, 20) . '__';
            while (strpos($html, $token) !== false || isset($blocks[$token])) {
                $index++;
                $token = '__ZONELY_SCRIPT_GUARD_' . $index . '_' . substr(hash('sha256', $block . "\0" . $index), 0, 20) . '__';
            }
            $blocks[$token] = $block;
            $out .= $token;
            $cursor = $closeEnd + 1;
            $index++;
        }

        if ($cursor < $length)
            $out .= substr($html, $cursor);
        return $out;
    }
}

if (!function_exists('zonely_mvc_restore_script_blocks')) {
    function zonely_mvc_restore_script_blocks($html, array $blocks)
    {
        if (empty($blocks))
            return (string) $html;
        return strtr((string) $html, $blocks);
    }
}

if (!function_exists('zonely_mvc_bundle_rendered_styles')) {
    function zonely_mvc_bundle_rendered_styles($html, $scope = 'public')
    {
        $html = (string) $html;
        if ($html === '' || strpos($html, '<link') === false)
            return $html;
        if (!function_exists('mvc_theme_publish_plain_asset'))
            return $html;
        if (strtolower(trim((string) $scope)) === 'public' && function_exists('mvc_theme_inline_public_assets') && !mvc_theme_inline_public_assets())
            return $html;

        $started = false;
        $placeholder = '__ZONELY_PAGE_STYLE_BUNDLE__' . bin2hex(random_bytes(8)) . '__';
        $cssParts = array();
        $collectedCount = 0;

        $scriptBlocks = array();
        $htmlForStyles = zonely_mvc_protect_script_blocks($html, $scriptBlocks);

        $pattern = '~<link\b[^>]*>|<style\b[^>]*>[\s\S]*?</style>~i';
        $rewritten = preg_replace_callback($pattern, function ($match) use (&$started, &$cssParts, &$collectedCount, $placeholder, $scope) {
            $tag = (string) $match[0];

            if (stripos($tag, '<link') === 0) {
                if (!preg_match('~\brel\s*=\s*(["\']?)stylesheet\1~i', $tag))
                    return $tag;
                if (!preg_match('~\bhref\s*=\s*(["\'])(.*?)\1~i', $tag, $hrefMatch))
                    return $tag;
                $href = html_entity_decode((string) $hrefMatch[2], ENT_QUOTES, 'UTF-8');
                $path = (string) (parse_url($href, PHP_URL_PATH) ?: '');
                $scopeLower = strtolower(trim((string) $scope));
                if ($scopeLower === 'admin') {
                    if (!function_exists('mvc_admin_runtime_url'))
                        return $tag;
                    $prefix = mvc_admin_runtime_url() . '/css/';
                    if (strpos($path, $prefix) !== 0 || !preg_match('~^[a-zA-Z0-9._-]+\.css$~D', substr($path, strlen($prefix))))
                        return $tag;
                } else {
                    if (strpos($path, '/Files/ThemeRuntime/') !== 0 || strpos($path, '/css/') === false)
                        return $tag;
                }
                if (preg_match('~\bdisabled\b~i', $tag))
                    return $tag;

                $root = rtrim(str_replace('\\', '/', (string) (defined('__ROOT__') ? __ROOT__ : '')), '/');
                if ($root === '')
                    return $tag;
                $file = $root . rawurldecode($path);
                if (!is_file($file))
                    return $tag;
                $css = @file_get_contents($file);
                if (!is_string($css))
                    return $tag;

                $media = '';
                if (preg_match('~\bmedia\s*=\s*(["\'])(.*?)\1~i', $tag, $mediaMatch)) {
                    $media = trim((string) $mediaMatch[2]);
                }
                if ($media !== '' && strtolower($media) !== 'all') {
                    $css = "@media " . $media . " {\n" . $css . "\n}";
                }
                if (function_exists('mvc_strip_browser_asset_comments')) {
                    $css = mvc_strip_browser_asset_comments($css, 'css');
                }
                $cssParts[] = "\n" . $css . "\n";
                $collectedCount++;
                if (!$started) {
                    $started = true;
                    return $placeholder;
                }
                return '';
            }

            if (!$started)
                return $tag;
            if (preg_match('~\bnonce\s*=|\bscoped\b~i', $tag))
                return $tag;
            if (preg_match('~\btype\s*=\s*(["\'])(.*?)\1~i', $tag, $typeMatch)) {
                $type = strtolower(trim((string) $typeMatch[2]));
                if ($type !== '' && $type !== 'text/css')
                    return $tag;
            }
            if (!preg_match('~^<style\b([^>]*)>([\s\S]*?)</style>$~i', $tag, $styleMatch))
                return $tag;
            $css = (string) $styleMatch[2];
            if (stripos($css, '@import') !== false)
                return $tag;
            $attrs = (string) $styleMatch[1];
            $media = '';
            if (preg_match('~\bmedia\s*=\s*(["\'])(.*?)\1~i', $attrs, $mediaMatch)) {
                $media = trim((string) $mediaMatch[2]);
            }
            if ($media !== '' && strtolower($media) !== 'all') {
                $css = "@media " . $media . " {\n" . $css . "\n}";
            }
            if (function_exists('mvc_strip_browser_asset_comments')) {
                $css = mvc_strip_browser_asset_comments($css, 'css');
            }
            $cssParts[] = "\n" . $css . "\n";
            $collectedCount++;
            return '';
        }, $htmlForStyles);

        if (!is_string($rewritten) || !$started || $collectedCount < 2 || empty($cssParts)) {
            return $html;
        }

        $css = implode('', $cssParts);
        $scopeName = preg_replace('/[^a-z0-9_-]+/i', '-', strtolower(trim((string) $scope)));
        if ($scopeName === '')
            $scopeName = 'page';
        $route = isset($GLOBALS['route']) ? (string) $GLOBALS['route'] : (string) ($_GET['route'] ?? $_GET['main'] ?? 'page');
        $route = preg_replace('/[^a-z0-9._-]+/i', '-', strtolower(trim($route)));
        if ($route === '')
            $route = 'page';
        $relative = 'Styles/Page/' . $scopeName . '-' . $route . '.php';
        $url = ($scopeName === 'admin' && function_exists('mvc_admin_publish_plain_asset'))
            ? mvc_admin_publish_plain_asset($relative, 'css', $css, 'page')
            : mvc_theme_publish_plain_asset($relative, 'css', $css, 'page');
        $link = '<link rel="stylesheet" id="zonely-page-style" href="' . mvc_e($url) . '" data-zonely-style-bundle="page">';
        $result = str_replace($placeholder, $link, $rewritten);
        return zonely_mvc_restore_script_blocks($result, $scriptBlocks);
    }
}

if (!function_exists('zonely_mvc_theme_roots')) {
    function zonely_mvc_theme_roots($themeName)
    {
        $themeName = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $themeName);
        if ($themeName === '')
            $themeName = function_exists('mvc_active_theme_name') ? mvc_active_theme_name() : '';
        $roots = function_exists('mvc_theme_read_roots') ? mvc_theme_read_roots($themeName) : array();
        return array_reverse(array_values(array_unique($roots)));
    }
}

if (!function_exists('zonely_mvc_public_target')) {
    function zonely_mvc_public_target($target)
    {
        $target = str_replace('\\', '/', trim((string) $target));
        if ($target === '')
            return null;

        $themeName = isset($GLOBALS['themeName']) ? preg_replace('/[^A-Za-z0-9_-]/', '', (string) $GLOBALS['themeName']) : '';
        if ($themeName === '' || (function_exists('mvc_theme_available_for_domain') && !mvc_theme_available_for_domain($themeName))) {
            $themeName = function_exists('mvc_active_theme_name') ? mvc_active_theme_name() : '';
        }
        if ($themeName === '')
            return null;
        $GLOBALS['themeName'] = $themeName;
        $themeRoots = zonely_mvc_theme_roots($themeName);

        if (is_file($target))
            return $target;
        if (function_exists('mvc_domain_template_override_path')) {
            $effectiveTarget = mvc_domain_template_override_path($target);
            if (is_file($effectiveTarget))
                return $effectiveTarget;
        }

        $base = basename($target);
        $nav = array(
            'head.php', 'header.loader.php', 'header.php', 'sidebar.php',
            'footer.php', 'scripts.php', 'titles.php', 'ajax.scripts.php', 'body.start.php'
        );
        if (in_array($base, $nav, true)) {
            foreach ($themeRoots as $themeRoot) {
                $candidate = rtrim((string) $themeRoot, '/\\') . '/Navigations/' . $base;
                if (is_file($candidate))
                    return $candidate;
            }
            return null;
        }

        $route = strtolower(trim($target));
        if (substr($route, -4) === '.php')
            $route = substr($route, 0, -4);
        if ($route === '' || !preg_match('/^[a-z0-9._-]+$/', $route))
            return null;

        $dirs = array('Entries', 'Profiles', 'Main');
        if (strpos($route, 'entries.') === 0)
            $dirs = array('Entries');
        elseif (strpos($route, 'profiles.') === 0)
            $dirs = array('Profiles');
        elseif (strpos($route, 'main.') === 0)
            $dirs = array('Main');

        foreach ($themeRoots as $themeRoot) {
            foreach ($dirs as $dir) {
                $candidate = rtrim((string) $themeRoot, '/\\') . '/Pages/' . $dir . '/' . $route . '.php';
                if (is_file($candidate))
                    return $candidate;
            }
        }
        return null;
    }
}

if (!function_exists('zonely_mvc_admin_target')) {
    function zonely_mvc_admin_target($target)
    {
        $target = str_replace('\\', '/', trim((string) $target));
        if ($target === '') {
            return null;
        }

        $root = __ROOT__ . '/Files/Src/Admin';

        if (strpos($target, '/Files/Src/Admin/') !== false && is_file($target)) {
            return $target;
        }

        $base = basename($target);
        $nav = array(
            'head.php', 'header.loader.php', 'header.php', 'sidebar.php',
            'rightbar.php', 'endbar.php', 'footer.php', 'scripts.php', 'titles.php', 'body.start.php'
        );
        if (in_array($base, $nav, true)) {
            $candidate = $root . '/Navigations/' . $base;
            return is_file($candidate) ? $candidate : null;
        }

        $route = strtolower(trim($target));
        if (substr($route, -4) === '.php') {
            $route = substr($route, 0, -4);
        }
        if ($route === '' || !preg_match('/^[a-z0-9._-]+$/', $route)) {
            return null;
        }

        $candidate = $root . '/Pages/' . $route . '.php';
        return is_file($candidate) ? $candidate : null;
    }
}

if (!function_exists('zonelyIncludeOverrideForRoute')) {
    function zonelyIncludeOverrideForRoute($target, $scope = null)
    {
        $scopeName = strtolower(trim((string) $scope));
        $isAdmin = ($scopeName === 'admin');

        if ($isAdmin) {
            $runtimeTarget = zonely_mvc_admin_target($target);
            if (!$runtimeTarget) {
                return false;
            }

            $level = ob_get_level();
            ob_start();
            try {
                $compiled = mvc_admin_compiled_path($runtimeTarget);
                extract($GLOBALS, EXTR_SKIP);
                require $compiled;
                $html = ob_get_clean();
                echo $html;
                return true;
            } catch (\Throwable $e) {
                while (ob_get_level() > $level) {
                    @ob_end_clean();
                }
                error_log('[Zonely MVC Admin Runtime] ' . $runtimeTarget . ' :: ' . $e->getMessage());
                throw new \RuntimeException(\mvc_i18n_label('ui_6ae35598dfc67cfc') . basename($runtimeTarget) . ' :: ' . $e->getMessage(), 0, $e);
            }
        }

        $runtimeTarget = zonely_mvc_public_target($target);
        if (!$runtimeTarget) {
            return false;
        }

        $level = ob_get_level();
        $ownBundleCapture = empty($GLOBALS['__zonely_theme_request_bundle_capture']);
        $oldRequestAssets = $ownBundleCapture && array_key_exists('__zonely_theme_request_assets', $GLOBALS) ? $GLOBALS['__zonely_theme_request_assets'] : null;
        $hadRequestAssets = $ownBundleCapture && array_key_exists('__zonely_theme_request_assets', $GLOBALS);
        if ($ownBundleCapture) {
            $GLOBALS['__zonely_theme_request_bundle_capture'] = true;
            $GLOBALS['__zonely_theme_request_assets'] = array();
        }
        ob_start();
        try {
            $compiled = mvc_theme_compiled_path($runtimeTarget);
            extract($GLOBALS, EXTR_SKIP);
            require $compiled;
            $html = ob_get_clean();
            if ($ownBundleCapture) {
                $html = zonely_mvc_bundle_public_theme_assets($html);
            }
            echo $html;
            return true;
        } catch (\Throwable $e) {
            while (ob_get_level() > $level) {
                @ob_end_clean();
            }
            error_log('[Zonely MVC Public Runtime] ' . $runtimeTarget . ' :: ' . $e->getMessage());
            throw new \RuntimeException(\mvc_i18n_label('ui_6f240b6ec67e71ae') . basename($runtimeTarget) . ' :: ' . $e->getMessage(), 0, $e);
        } finally {
            if ($ownBundleCapture) {
                unset($GLOBALS['__zonely_theme_request_bundle_capture']);
                if ($hadRequestAssets)
                    $GLOBALS['__zonely_theme_request_assets'] = $oldRequestAssets;
                else
                    unset($GLOBALS['__zonely_theme_request_assets']);
            }
        }
    }
}

if (!function_exists('zonely_mvc_theme_marker_asset')) {
    function zonely_mvc_theme_marker_asset($url, $kind = '')
    {
        $path = html_entity_decode((string) $url, ENT_QUOTES, 'UTF-8');
        $path = (string) (parse_url($path, PHP_URL_PATH) ?: $path);
        if (!preg_match('~^/__zonely-theme-asset/(css|js)/([a-f0-9]{32})$~i', $path, $m))
            return null;
        $assetKind = strtolower((string) $m[1]);
        if ($kind !== '' && strtolower((string) $kind) !== $assetKind)
            return null;
        return function_exists('mvc_theme_request_asset_get') ? mvc_theme_request_asset_get($m[2], $assetKind) : null;
    }
}

if (!function_exists('zonely_mvc_theme_runtime_revision')) {
    function zonely_mvc_theme_runtime_revision()
    {
        static $cache = array();
        $root = rtrim(str_replace('\\', '/', (string) mvc_tpl_current_theme_root()), '/');
        if ($root === '')
            return 'none';
        if (isset($cache[$root]))
            return $cache[$root];

        $parts = array();
        foreach (array('theme.json', 'Styles/theme.php', 'Scripts/theme.php') as $relative) {
            $file = $root . '/' . $relative;
            if (is_file($file))
                $parts[] = $relative . ':' . (int) @filemtime($file) . ':' . (int) @filesize($file);
        }
        foreach (array('Styles', 'Scripts') as $dirName) {
            $dir = $root . '/' . $dirName;
            if (!is_dir($dir))
                continue;
            try {
                $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
                foreach ($it as $info) {
                    if (!$info->isFile())
                        continue;
                    $path = str_replace('\\', '/', $info->getPathname());
                    if (preg_match('~/(?:theme\.php)$~i', $path))
                        continue;
                    if (!preg_match('/\.(?:php|tpl|css|js)$/i', $path))
                        continue;
                    $rel = ltrim(substr($path, strlen($root)), '/');
                    $parts[] = $rel . ':' . (int) $info->getMTime() . ':' . (int) $info->getSize();
                }
            } catch (Throwable $ignore) {
            }
        }
        sort($parts, SORT_STRING);
        return $cache[$root] = substr(hash('sha256', implode('|', $parts)), 0, 24);
    }
}

if (!function_exists('zonely_mvc_theme_runtime_catalog_path')) {
    function zonely_mvc_theme_runtime_catalog_path()
    {
        return '';
    }
}

if (!function_exists('zonely_mvc_theme_runtime_catalog_merge')) {
    function zonely_mvc_theme_runtime_catalog_merge($bucket, array $assets)
    {
        $bucket = strtolower((string) $bucket);
        if (!preg_match('/^(?:css|headjs|mainjs)(?:-dynamic)?$/', $bucket))
            return '';
        return function_exists('mvc_theme_bundle_controller_url') ? mvc_theme_bundle_controller_url($bucket, $assets) : '';
    }
}

if (!function_exists('zonely_mvc_inline_style_asset')) {
    function zonely_mvc_inline_style_asset(array $asset, $attrs = '')
    {
        $attrs = (string) $attrs;
        $attrs = preg_replace('/\s+(?:href|rel|as|onload)\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $attrs);
        $attrs = trim((string) $attrs);
        if (!preg_match('/\bdata-zonely-theme-style\s*=/i', $attrs))
            $attrs = trim($attrs . ' data-zonely-theme-style="1"');
        $attrs = trim($attrs . ' data-zonely-runtime-inline="1"');
        $css = str_ireplace('</style', '<\\/style', (string) ($asset['content'] ?? ''));
        return '<style' . ($attrs !== '' ? ' ' . $attrs : '') . '>' . $css . '</style>';
    }
}

if (!function_exists('zonely_mvc_inline_script_asset')) {
    function zonely_mvc_inline_script_asset(array $asset, $attrs = '')
    {
        $attrs = zonely_mvc_script_attrs_without_src((string) $attrs);
        $attrs = trim($attrs . ' data-zonely-runtime-inline="1"');
        $js = function_exists('mvc_theme_inline_script_payload')
            ? mvc_theme_inline_script_payload((string) ($asset['content'] ?? ''))
            : str_ireplace('</script', '<\\/script', (string) ($asset['content'] ?? ''));
        return '<script' . ($attrs !== '' ? ' ' . $attrs : '') . '>' . $js . '</script>';
    }
}

if (!function_exists('zonely_mvc_theme_assets_owner')) {
    function zonely_mvc_theme_assets_owner(array $assets)
    {
        foreach ($assets as $asset) {
            if (!is_array($asset))
                continue;
            $theme = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($asset['theme'] ?? ''));
            if ($theme !== '')
                return $theme;
        }
        $theme = function_exists('mvc_theme_current_name') ? (string) mvc_theme_current_name() : (string) ($GLOBALS['themeName'] ?? 'Default');
        $theme = preg_replace('/[^A-Za-z0-9_-]/', '', $theme);
        return $theme !== '' ? $theme : 'Default';
    }
}

if (!function_exists('zonely_mvc_normalize_rendered_theme_identity')) {
    function zonely_mvc_normalize_rendered_theme_identity($html)
    {
        $html = (string) $html;
        if ($html === '')
            return $html;
        $theme = function_exists('mvc_theme_current_name') ? (string) mvc_theme_current_name() : (string) ($GLOBALS['themeName'] ?? 'Default');
        $theme = preg_replace('/[^A-Za-z0-9_-]/', '', $theme);
        if ($theme === '')
            $theme = 'Default';
        return preg_replace_callback('~<html\\b([^>]*)>~i', function ($m) use ($theme) {
            $attrs = (string) $m[1];
            foreach (array('data-zonely-theme', 'data-theme-name') as $name) {
                $pattern = "~\\b" . preg_quote($name, '~') . "\\s*=\\s*([\"']).*?\\1~i";
                if (preg_match($pattern, $attrs)) {
                    $attrs = preg_replace($pattern, $name . '="' . $theme . '"', $attrs, 1);
                } else {
                    $attrs .= ' ' . $name . '="' . $theme . '"';
                }
            }
            return '<html' . $attrs . '>';
        }, $html, 1);
    }
}

if (!function_exists('zonely_mvc_theme_bundle_group')) {
    function zonely_mvc_theme_bundle_group(array $assets, $prefix)
    {
        $parts = array();
        foreach ($assets as $asset) {
            if (!is_array($asset))
                continue;
            $parts[] = strtolower((string) ($asset['kind'] ?? '')) . ':'
                . (string) ($asset['relative'] ?? '') . ':' . (string) ($asset['label'] ?? '');
        }
        $signature = substr(hash('sha256', implode('|', $parts)), 0, 10);
        $locale = function_exists('mvc_theme_runtime_locale_key') ? mvc_theme_runtime_locale_key() : 'default';
        $prefix = strtolower(trim(preg_replace('/[^a-z0-9._-]+/i', '-', (string) $prefix), '-'));
        if ($prefix === '')
            $prefix = 'main';
        return $prefix . '-' . $locale . '-' . $signature;
    }
}

if (!function_exists('zonely_mvc_script_attrs_without_src')) {
    function zonely_mvc_script_attrs_without_src($attrs)
    {
        $attrs = (string) $attrs;
        $attrs = preg_replace('/\s+src\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $attrs);
        return trim((string) $attrs);
    }
}

if (!function_exists('zonely_mvc_script_marker_is_unsafe_for_inline_replay')) {
    function zonely_mvc_script_marker_is_unsafe_for_inline_replay($attrs)
    {
        $attrs = (string) $attrs;
        if (preg_match('/\b(?:async|defer)\b/i', $attrs))
            return true;
        if (preg_match('/\btype\s*=\s*(["\']?)module\1/i', $attrs))
            return true;
        return false;
    }
}

if (!function_exists('zonely_mvc_publish_single_captured_script')) {
    function zonely_mvc_publish_single_captured_script(array $asset, $attrs, $prefix = 'single')
    {
        $relative = (string) ($asset['relative'] ?? '');
        $label = (string) ($asset['label'] ?? '');
        $sourceKind = strtolower((string) ($asset['sourceKind'] ?? $asset['kind'] ?? 'js'));
        $protected = !empty($asset['protected']);
        $styleMeta = isset($asset['styleMeta']) && is_array($asset['styleMeta']) ? $asset['styleMeta'] : array();
        $url = mvc_theme_asset_controller_url($relative, $sourceKind, $label, $protected, $styleMeta);
        $attrs = zonely_mvc_script_attrs_without_src($attrs);
        $owner = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($asset['theme'] ?? ''));
        if ($owner !== '' && !preg_match('/\bdata-zonely-theme-owner\s*=/i', $attrs))
            $attrs = trim($attrs . ' data-zonely-theme-owner="' . mvc_e($owner) . '"');
        return '<script src="' . mvc_e($url) . '"' . ($attrs !== '' ? ' ' . $attrs : '') . '></script>';
    }
}

if (!function_exists('zonely_mvc_bundle_public_theme_css')) {
    function zonely_mvc_bundle_public_theme_css($html)
    {
        if (function_exists('mvc_public_shop_static_assets') && mvc_public_shop_static_assets())
            return mvc_public_shop_ordered_css((string) $html);
        $html = (string) $html;
        if ($html === '' || strpos($html, '/__zonely-theme-asset/css/') === false)
            return $html;

        $staticAssets = array();
        $dynamicAssets = array();
        $seen = array();
        $pattern = '~<link\b([^>]*)>~i';
        $html = preg_replace_callback($pattern, function ($m) use (&$staticAssets, &$dynamicAssets, &$seen) {
            $attrs = (string) $m[1];
            if (!preg_match('~\bhref\s*=\s*(["\'])(.*?)\1~i', $attrs, $href))
                return $m[0];
            $asset = zonely_mvc_theme_marker_asset($href[2], 'css');
            if (!$asset)
                return $m[0];
            $rel = '';
            if (preg_match('~\brel\s*=\s*(["\'])(.*?)\1~i', $attrs, $relM))
                $rel = strtolower(trim((string) $relM[2]));
            if ($rel === 'preload')
                return '';
            if ($rel !== '' && $rel !== 'stylesheet')
                return $m[0];
            $logical = strtolower((string) ($asset['relative'] ?? '')) . '|' . strtolower((string) ($asset['label'] ?? ''));
            if ($logical === '' || isset($seen[$logical]))
                return '';
            $seen[$logical] = true;
            if (!empty($asset['volatile']) || !empty($asset['protected']))
                $dynamicAssets[] = $asset;
            else
                $staticAssets[] = $asset;
            return '';
        }, $html);
        if (!is_string($html))
            $html = (string) $html;

        $tags = '';
        if ($staticAssets) {
            $url = zonely_mvc_theme_runtime_catalog_merge('css', $staticAssets);
            $owner = zonely_mvc_theme_assets_owner($staticAssets);
            if ($url !== '') {
                $route = isset($GLOBALS['route']) ? (string) $GLOBALS['route'] : (string) ($_GET['route'] ?? '');
                $themeOwner = strtolower(trim((string) $owner));
                $deferHomeCss = strtolower(trim($route)) === 'main.home' &&
                    ($themeOwner === 'default' || $themeOwner === 'velux');
                if ($deferHomeCss) {
                    $tags .= '<link rel="stylesheet" id="zonely-theme-main-css" href="' . mvc_e($url) . '" media="print" onload="this.onload=null;this.media=\'all\'" data-zonely-theme-main-style="1" data-zonely-theme-style="1" data-zonely-page-style="1" data-zonely-theme-owner="' . mvc_e($owner) . '">';
                    $tags .= '<noscript><link rel="stylesheet" href="' . mvc_e($url) . '"></noscript>';
                } else {
                    $tags .= '<link rel="stylesheet" id="zonely-theme-main-css" href="' . mvc_e($url) . '" data-zonely-theme-main-style="1" data-zonely-theme-style="1" data-zonely-page-style="1" data-zonely-theme-owner="' . mvc_e($owner) . '">';
                }
            }
        }
        if ($dynamicAssets) {
            $url = zonely_mvc_theme_runtime_catalog_merge('css-dynamic', $dynamicAssets);
            $owner = zonely_mvc_theme_assets_owner($dynamicAssets);
            if ($url !== '')
                $tags .= '<link rel="stylesheet" id="zonely-theme-dynamic-css" href="' . mvc_e($url) . '" data-zonely-theme-main-style="1" data-zonely-theme-style="1" data-zonely-page-style="1" data-zonely-theme-owner="' . mvc_e($owner) . '">';
        }
        if ($tags === '')
            return $html;
        if (stripos($html, '</head>') !== false)
            return preg_replace('~</head>~i', $tags . "\n</head>", $html, 1);
        return $tags . "\n" . $html;
    }
}

if (!function_exists('zonely_mvc_bundle_public_theme_head_js')) {
    function zonely_mvc_bundle_public_theme_head_js($head)
    {
        $head = (string) $head;
        if ($head === '' || strpos($head, '/__zonely-theme-asset/js/') === false)
            return $head;
        $pattern = '~<script\b([^>]*)\bsrc\s*=\s*(["\'])(/__zonely-theme-asset/js/[a-f0-9]{32})\2([^>]*)>\s*</script>~i';
        if (!preg_match_all($pattern, $head, $rows, PREG_SET_ORDER))
            return $head;
        $staticAssets = array();
        $dynamicAssets = array();
        $seen = array();
        foreach ($rows as $row) {
            $attrs = trim((string) $row[1] . ' ' . (string) $row[4]);
            $asset = zonely_mvc_theme_marker_asset($row[3], 'js');
            if (!$asset || zonely_mvc_script_marker_is_unsafe_for_inline_replay($attrs))
                continue;
            $logical = strtolower((string) ($asset['relative'] ?? '')) . '|' . strtolower((string) ($asset['label'] ?? '')) . '|' . strtolower((string) ($asset['sourceKind'] ?? 'js'));
            if ($logical === '' || isset($seen[$logical]))
                continue;
            $seen[$logical] = true;
            if (!empty($asset['volatile']) || !empty($asset['protected']))
                $dynamicAssets[] = $asset;
            else
                $staticAssets[] = $asset;
        }
        $registryTags = '';
        if ($staticAssets) {
            $url = zonely_mvc_theme_runtime_catalog_merge('headjs', $staticAssets);
            if ($url !== '') {
                $owner = zonely_mvc_theme_assets_owner($staticAssets);
                $registryTags .= '<script src="' . mvc_e($url) . '" data-zonely-theme-head="1" data-zonely-theme-script="1" data-zonely-theme-owner="' . mvc_e($owner) . '"></script>';
            }
        }
        if ($dynamicAssets) {
            $url = zonely_mvc_theme_runtime_catalog_merge('headjs-dynamic', $dynamicAssets);
            if ($url !== '') {
                $owner = zonely_mvc_theme_assets_owner($dynamicAssets);
                $registryTags .= '<script src="' . mvc_e($url) . '" data-zonely-theme-head="1" data-zonely-theme-script="1" data-zonely-theme-owner="' . mvc_e($owner) . '"></script>';
            }
        }
        $inserted = false;
        return preg_replace_callback($pattern, function ($m) use (&$inserted, $registryTags) {
            $attrs = trim((string) $m[1] . ' ' . (string) $m[4]);
            $asset = zonely_mvc_theme_marker_asset($m[3], 'js');
            if (!$asset)
                return $m[0];
            if (zonely_mvc_script_marker_is_unsafe_for_inline_replay($attrs))
                return zonely_mvc_publish_single_captured_script($asset, $attrs, 'head');
            if ($registryTags === '')
                return zonely_mvc_publish_single_captured_script($asset, $attrs, 'head-fallback');
            $attrs = zonely_mvc_script_attrs_without_src($attrs);
            if (!preg_match('/\bdata-zonely-theme-script\s*=/i', $attrs))
                $attrs = trim($attrs . ' data-zonely-theme-script="1"');
            $tokenJson = json_encode((string) ($asset['token'] ?? ''), JSON_UNESCAPED_SLASHES);
            $invoke = '<script' . ($attrs !== '' ? ' ' . $attrs : '') . '>window.ZonelyThemeHeadBundle&&window.ZonelyThemeHeadBundle.run(' . $tokenJson . ');</script>';
            if (!$inserted) {
                $inserted = true;
                return $registryTags . $invoke;
            }
            return $invoke;
        }, $head);
    }
}

if (!function_exists('zonely_mvc_bundle_public_theme_body_js')) {
    function zonely_mvc_bundle_public_theme_body_js($body)
    {
        $body = (string) $body;
        if ($body === '' || strpos($body, '/__zonely-theme-asset/js/') === false)
            return $body;
        $pattern = '~<script\b([^>]*)\bsrc\s*=\s*(["\'])(/__zonely-theme-asset/js/[a-f0-9]{32})\2([^>]*)>\s*</script>~i';
        $staticAssets = array();
        $dynamicAssets = array();
        $seen = array();
        if (preg_match_all($pattern, $body, $rows, PREG_SET_ORDER)) {
            foreach ($rows as $row) {
                $attrs = trim((string) $row[1] . ' ' . (string) $row[4]);
                $asset = zonely_mvc_theme_marker_asset($row[3], 'js');
                if (!$asset || zonely_mvc_script_marker_is_unsafe_for_inline_replay($attrs))
                    continue;
                $logical = strtolower((string) ($asset['relative'] ?? '')) . '|' . strtolower((string) ($asset['label'] ?? '')) . '|' . strtolower((string) ($asset['sourceKind'] ?? 'js'));
                if ($logical === '' || isset($seen[$logical]))
                    continue;
                $seen[$logical] = true;
                if (!empty($asset['volatile']) || !empty($asset['protected']))
                    $dynamicAssets[] = $asset;
                else
                    $staticAssets[] = $asset;
            }
        }
        $registryTags = '';
        if ($staticAssets) {
            $url = zonely_mvc_theme_runtime_catalog_merge('mainjs', $staticAssets);
            if ($url !== '') {
                $owner = zonely_mvc_theme_assets_owner($staticAssets);
                $registryTags .= '<script src="' . mvc_e($url) . '" data-zonely-theme-main="1" data-zonely-theme-script="1" data-zonely-theme-owner="' . mvc_e($owner) . '"></script>';
            }
        }
        if ($dynamicAssets) {
            $url = zonely_mvc_theme_runtime_catalog_merge('mainjs-dynamic', $dynamicAssets);
            if ($url !== '') {
                $owner = zonely_mvc_theme_assets_owner($dynamicAssets);
                $registryTags .= '<script src="' . mvc_e($url) . '" data-zonely-theme-main="1" data-zonely-theme-script="1" data-zonely-theme-owner="' . mvc_e($owner) . '"></script>';
            }
        }
        $inserted = false;
        return preg_replace_callback($pattern, function ($m) use (&$inserted, $registryTags) {
            $attrs = trim((string) $m[1] . ' ' . (string) $m[4]);
            $asset = zonely_mvc_theme_marker_asset($m[3], 'js');
            if (!$asset)
                return $m[0];
            if (zonely_mvc_script_marker_is_unsafe_for_inline_replay($attrs))
                return zonely_mvc_publish_single_captured_script($asset, $attrs, 'body');
            if ($registryTags === '')
                return zonely_mvc_publish_single_captured_script($asset, $attrs, 'body-fallback');
            $attrs = zonely_mvc_script_attrs_without_src($attrs);
            if (!preg_match('/\bdata-zonely-theme-script\s*=/i', $attrs))
                $attrs = trim($attrs . ' data-zonely-theme-script="1"');
            $tokenJson = json_encode((string) ($asset['token'] ?? ''), JSON_UNESCAPED_SLASHES);
            $invoke = '<script' . ($attrs !== '' ? ' ' . $attrs : '') . '>window.ZonelyThemeBundle&&window.ZonelyThemeBundle.run(' . $tokenJson . ');</script>';
            if (!$inserted) {
                $inserted = true;
                return $registryTags . $invoke;
            }
            return $invoke;
        }, $body);
    }
}

if (!function_exists('zonely_mvc_hoist_inline_theme_styles')) {
    function zonely_mvc_hoist_inline_theme_styles($html)
    {
        if (function_exists('mvc_public_shop_static_assets') && mvc_public_shop_static_assets())
            return (string) $html;
        $html = (string) $html;
        $headEnd = stripos($html, '</head>');
        if ($headEnd === false)
            return $html;

        $head = substr($html, 0, $headEnd);
        $body = substr($html, $headEnd);
        if (stripos($body, 'data-zonely-theme-inline') === false)
            return $html;

        $styles = array();
        $scriptBlocks = array();
        $body = zonely_mvc_protect_script_blocks($body, $scriptBlocks);
        $rewritten = preg_replace_callback('~<style\b([^>]*)>[\s\S]*?</style\s*>~i', function ($match) use (&$styles) {
            if (!preg_match('~\bdata-zonely-theme-inline\s*=\s*(["\']?)1\1(?:\s|$)~i', $match[1])) {
                return $match[0];
            }
            $styles[] = $match[0];
            return '';
        }, $body);
        if (!is_string($rewritten) || !$styles)
            return $html;

        $rewritten = zonely_mvc_restore_script_blocks($rewritten, $scriptBlocks);
        return $head . implode("\n", $styles) . "\n" . $rewritten;
    }
}

if (!function_exists('zonely_mvc_bundle_public_theme_assets')) {
    function zonely_mvc_bundle_public_theme_assets($html)
    {
        $html = (string) $html;
        $html = zonely_mvc_hoist_inline_theme_styles($html);
        if ($html === '' || strpos($html, '/__zonely-theme-asset/') === false)
            return $html;

        $html = zonely_mvc_bundle_public_theme_css($html);
        $headEnd = stripos($html, '</head>');
        if ($headEnd === false) {
            $html = zonely_mvc_bundle_public_theme_body_js($html);
        } else {
            $head = substr($html, 0, $headEnd + 7);
            $body = substr($html, $headEnd + 7);
            $head = zonely_mvc_bundle_public_theme_head_js($head);
            $body = zonely_mvc_bundle_public_theme_body_js($body);
            $html = $head . $body;
        }

        $html = preg_replace_callback('~<script\b([^>]*)\bsrc\s*=\s*(["\'])(/__zonely-theme-asset/js/[a-f0-9]{32})\2([^>]*)>\s*</script>~i', function ($m) {
            $asset = zonely_mvc_theme_marker_asset($m[3], 'js');
            if (!$asset)
                return $m[0];
            $attrs = trim((string) $m[1] . ' ' . (string) $m[4]);
            return zonely_mvc_publish_single_captured_script($asset, $attrs, 'fallback');
        }, $html);

        if (function_exists('mvc_theme_runtime_cleanup_legacy_files'))
            mvc_theme_runtime_cleanup_legacy_files();
        return $html;
    }
}
