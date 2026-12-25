<?php

require_once __DIR__ . '/../I18n/Runtime.php';
if (!function_exists("p2_load_ZonelyPriceDisplay")) {
    $__p2Unit = "@boot";
    require dirname(__DIR__, 3) . "/Controllers/ControllersAll.php";
}
\p2_load_ZonelyPriceDisplay();
if (!function_exists("p2_load_ZonelyPublicProfiles")) {
    $__p2Unit = "@boot";
    require dirname(__DIR__, 3) . "/Controllers/ControllersAll.php";
}
\p2_load_ZonelyPublicProfiles();

require_once dirname(__DIR__) . '/I18n/Runtime.php';

if (!function_exists('mvc_kernel')) {
    function mvc_kernel()
    {
        return isset($GLOBALS['zonelyMvc']) ? $GLOBALS['zonelyMvc'] : null;
    }
}

if (!function_exists('mvc_data')) {
    function mvc_data($key = null, $default = null)
    {
        $kernel = mvc_kernel();
        if (!$kernel || !$kernel->context()) {
            return $key === null ? array() : $default;
        }
        if ($key === null) {
            return $kernel->context()->all();
        }
        return $kernel->context()->get($key, $default);
    }
}

if (!function_exists('mvc_fragment')) {
    function mvc_fragment($path, array $scope = array(), $viewDir = null, $viewFile = null)
    {
        $kernel = mvc_kernel();
        if (!$kernel || !is_object($kernel) || !method_exists($kernel, 'fragments')) {
            $bootstrapFiles = array();
            if (defined('__ROOT__')) {
                $bootstrapFiles[] = rtrim((string) __ROOT__, '/\\') . '/Files/Src/MVC/bootstrap.php';
            }
            $bootstrapFiles[] = dirname(__DIR__) . '/bootstrap.php';

            foreach (array_unique($bootstrapFiles) as $bootstrapFile) {
                if (!is_file($bootstrapFile)) {
                    continue;
                }
                require $bootstrapFile;
                $kernel = mvc_kernel();
                if ($kernel && is_object($kernel) && method_exists($kernel, 'fragments')) {
                    break;
                }
            }
        }
        if (!$kernel || !is_object($kernel) || !method_exists($kernel, 'fragments')) {
            throw new RuntimeException(\mvc_i18n_label('ui_81a4b2f42ad31b44') . $path);
        }
        return $kernel->fragments()->run($path, $scope, $viewDir, $viewFile);
    }
}

if (!function_exists('mvc_fragment_extract')) {
    function mvc_fragment_extract($path, array $scope = array(), $viewDir = null, $viewFile = null)
    {
        return mvc_fragment($path, $scope, $viewDir, $viewFile);
    }
}

if (!function_exists('mvc_e')) {
    function mvc_e($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('mvc_asset_file_component')) {
    function mvc_asset_file_component($value)
    {
        $value = trim((string) $value);
        if ($value === '')
            return '';
        $value = str_replace("\0", '', $value);
        $value = str_replace('\\', '/', $value);
        $value = basename($value);
        $value = preg_replace('/[\x00-\x1F\x7F]+/u', '', $value);
        return trim((string) $value);
    }
}

if (!function_exists('mvc_asset_extension_component')) {
    function mvc_asset_extension_component($value, $default = 'png')
    {
        $value = strtolower(trim((string) $value));
        $value = preg_replace('/[^a-z0-9]+/i', '', $value);
        if ($value === '')
            $value = preg_replace('/[^a-z0-9]+/i', '', strtolower((string) $default));
        return $value !== '' ? $value : 'png';
    }
}

if (!function_exists('mvc_settings_asset_url')) {
    function mvc_settings_asset_url(array $settings, $fileKey, $typeKey, $folder, $fallback = '')
    {
        $file = mvc_asset_file_component(isset($settings[$fileKey]) ? $settings[$fileKey] : '');
        if ($file === '')
            return (string) $fallback;
        $type = mvc_asset_extension_component(isset($settings[$typeKey]) ? $settings[$typeKey] : 'png', 'png');
        $folder = trim(str_replace('\\', '/', (string) $folder), '/ ');
        $folder = preg_replace('#[^a-zA-Z0-9/_-]+#', '', $folder);
        if ($folder === '')
            return (string) $fallback;
        return '/Files/Assets/img/' . $folder . '/' . rawurlencode($file) . '.' . rawurlencode($type);
    }
}

if (!function_exists('mvc_settings_image_url')) {
    function mvc_settings_image_url(array $settings, $image)
    {
        $images = array(
            'logo' => array('logo', 'logoType', 'logo'),
            'favicon' => array('favicon', 'faviconType', 'favicon'),
            'header' => array('headerBg', 'headerBgType', 'header'),
            'light' => array('lightthemesBg', 'lightthemesBgType', 'themes'),
            'dark' => array('themesBg', 'themesBgType', 'themes'),
        );
        if (!isset($images[$image]))
            return '';
        $parts = $images[$image];
        return mvc_settings_asset_url($settings, $parts[0], $parts[1], $parts[2]);
    }
}

if (!function_exists('mvc_normalize_settings_asset_fields')) {
    function mvc_normalize_settings_asset_fields(array $settings)
    {
        foreach (array('logo', 'favicon', 'headerBg') as $key) {
            if (array_key_exists($key, $settings)) {
                $settings[$key] = mvc_asset_file_component($settings[$key]);
            }
        }
        foreach (array('logoType', 'faviconType', 'headerBgType') as $key) {
            if (array_key_exists($key, $settings)) {
                $settings[$key] = mvc_asset_extension_component($settings[$key], 'png');
            }
        }
        return $settings;
    }
}

if (!function_exists('mvc_theme_social_items')) {
    function mvc_theme_social_items(array $settings): array
    {
        $platforms = [
            'youtube' => ['YouTube', 'youtube', 'https://youtube.com/'],
            'facebook' => ['Facebook', 'facebook', 'https://facebook.com/'],
            'twitter' => ['X', 'twitter', 'https://x.com/'],
            'discord' => ['Discord', 'message-circle', 'https://discord.gg/'],
            'instagram' => ['Instagram', 'instagram', 'https://instagram.com/'],
        ];
        $items = [];
        foreach ($platforms as $platform => [$label, $icon, $base]) {
            $value = trim(html_entity_decode((string) ($settings[$platform] ?? ''), ENT_QUOTES, 'UTF-8'));
            if ($value === '' || $value === '#')
                continue;
            if ($value === '/' . $platform) {
                if ($platform === 'discord')
                    continue;
                $value = $base;
            } elseif (str_starts_with($value, '//')) {
                $value = 'https:' . $value;
            } elseif ($platform === 'discord' && preg_match('~^(?:discord\.gg/|discord(?:app)?\.com/invite/)?([a-z0-9-]+)/?$~iD', $value, $invite)) {
                if (strcasecmp($invite[1], 'discord') === 0)
                    continue;
                $value = $base . $invite[1];
            } elseif ($platform !== 'discord' && preg_match('~^@?[a-z0-9_.-]+$~iD', $value)) {
                $value = $base . ($platform === 'youtube' ? $value : ltrim($value, '@'));
            }
            if (preg_match('~^https?://~i', $value) && filter_var($value, FILTER_VALIDATE_URL)) {
                $items[$platform] = ['url' => $value, 'label' => $label, 'icon' => $icon];
            }
        }
        return $items;
    }
}

if (!function_exists('mvc_theme_text')) {
    function mvc_theme_text($key, $default = null)
    {
        static $messages = null;
        if ($messages === null) {
            $file = dirname(__DIR__) . '/I18n/theme-texts.php';
            $messages = is_file($file) ? (array) require $file : array();
        }
        $key = (string) $key;
        if (array_key_exists($key, $messages)) {
            return is_string($messages[$key]) && function_exists('mvc_translate')
                ? mvc_translate($messages[$key]) : $messages[$key];
        }
        return $default !== null ? $default : $key;
    }
}

if (!function_exists('mvc_posted')) {
    function mvc_posted($key)
    {
        return isset($_POST[$key]);
    }
}

if (!function_exists('mvc_request_get')) {
    function mvc_request_get($key, $default = null)
    {
        return isset($_GET[$key]) ? $_GET[$key] : $default;
    }
}

if (!function_exists('mvc_csrf')) {
    function mvc_csrf($sessionName = 'csrf-sessions', $tokenName = 'csrf-token')
    {
        if (!class_exists('CSRF')) {
            $csrfFile = defined('__ROOT__') ? __ROOT__ . '/Files/Middlewares/csrf/csrf.php' : null;
            if ($csrfFile && is_file($csrfFile)) {
                require_once $csrfFile;
            }
        }
        if (!class_exists('CSRF')) {
            throw new RuntimeException(\mvc_i18n_label('ui_287bce1cd9e0575a'));
        }
        return new CSRF($sessionName, $tokenName);
    }
}

if (!function_exists('mvc_template_renderer')) {
    function mvc_template_renderer()
    {
        static $renderer = null;
        if ($renderer === null) {
            $renderer = new \Zonely\MVC\TemplateRuntime\Renderer(dirname(__DIR__));
        }
        return $renderer;
    }
}

if (!function_exists('mvc_theme_bridge_file')) {
    function mvc_theme_bridge_file($relative, $themeName = '')
    {
        $relative = ltrim(str_replace('\\', '/', (string) $relative), '/');
        if ($relative === '' || strpos($relative, '..') !== false || !preg_match('/^[A-Za-z0-9._\/-]+$/', $relative)) {
            throw new RuntimeException('Invalid theme bridge path.');
        }
        if ($themeName === '')
            $themeName = isset($GLOBALS['themeName']) ? (string) $GLOBALS['themeName'] : mvc_active_theme_name();

        $roots = array_reverse(mvc_theme_read_roots($themeName));
        foreach ($roots as $root) {
            $candidate = rtrim((string) $root, '/\\') . '/' . $relative;
            if (!is_file($candidate))
                continue;
            $compiled = mvc_template_renderer()->prepareLegacyPath($candidate, false);
            if (is_string($compiled) && $compiled !== '' && is_file($compiled))
                return $compiled;
        }
        throw new RuntimeException('Theme template file not found: ' . $relative);
    }
}

if (!function_exists('mvc_admin_template_file')) {
    function mvc_admin_template_file($relative)
    {
        $relative = ltrim(str_replace('\\', '/', (string) $relative), '/');
        if ($relative === '' || strpos($relative, '..') !== false || !preg_match('/^[A-Za-z0-9._\/-]+$/', $relative)) {
            throw new RuntimeException('Invalid admin template path.');
        }

        $root = rtrim(str_replace('\\', '/', (string) (defined('__ROOT__') ? __ROOT__ : '')), '/');
        if ($root === '') {
            throw new RuntimeException('Admin root could not be resolved.');
        }

        if (!function_exists('mvc_admin_renderer')) {
            $bootstrap = $root . '/Files/Src/MVC/Admin/bootstrap.php';
            if (is_file($bootstrap))
                require_once $bootstrap;
        }
        if (!function_exists('mvc_admin_renderer')) {
            throw new RuntimeException('Admin renderer is not available.');
        }

        $candidate = $root . '/Files/Src/Admin/' . $relative;
        if (!is_file($candidate)) {
            throw new RuntimeException('Admin template file not found: ' . $relative);
        }

        $compiled = mvc_admin_renderer()->prepareLegacyPath($candidate, false);
        if (is_string($compiled) && $compiled !== '' && is_file($compiled))
            return $compiled;
        throw new RuntimeException('Admin template could not be compiled: ' . $relative);
    }
}

if (!function_exists('mvc_admin_bridge_file')) {
    function mvc_admin_bridge_file($relative)
    {
        return mvc_admin_template_file($relative);
    }
}

if (!function_exists('mvc_theme_compiled_path')) {
    function mvc_theme_compiled_path($legacyThemeFile)
    {
        return mvc_template_renderer()->prepareLegacyPath($legacyThemeFile, false);
    }
}

if (!function_exists('mvc_theme_compiled_once')) {
    function mvc_theme_compiled_once($legacyThemeFile)
    {
        return mvc_template_renderer()->prepareLegacyPath($legacyThemeFile, true);
    }
}

if (!function_exists('mvc_tpl_current_legacy_file')) {
    function mvc_tpl_current_legacy_file()
    {
        return \Zonely\MVC\TemplateRuntime\RuntimeContext::currentFile();
    }
}

if (!function_exists('mvc_tpl_current_legacy_dir')) {
    function mvc_tpl_current_legacy_dir()
    {
        return \Zonely\MVC\TemplateRuntime\RuntimeContext::currentDir();
    }
}

if (!function_exists('mvc_tpl_current_theme_root')) {
    function mvc_tpl_current_theme_root()
    {
        $current = \Zonely\MVC\TemplateRuntime\RuntimeContext::currentThemeRoot();
        if (is_dir($current))
            return $current;
        $normalized = str_replace('\\', '/', (string) $current);
        if (preg_match('~/Views/Themes/([^/]+)$~', $normalized, $m) && function_exists('mvc_theme_source_root')) {
            $resolved = mvc_theme_source_root((string) $m[1]);
            if ($resolved !== '')
                return $resolved;
        }
        return $current;
    }
}

if (!function_exists('mvc_tpl_value')) {
    function mvc_tpl_value($path, array $scope, $default = null)
    {
        $segments = explode('.', (string) $path);
        $value = $scope;
        foreach ($segments as $segment) {
            if (is_array($value) && array_key_exists($segment, $value)) {
                $value = $value[$segment];
                continue;
            }
            if (is_object($value)) {
                if (isset($value->{$segment}) || property_exists($value, $segment)) {
                    $value = $value->{$segment};
                    continue;
                }
                $getter = 'get' . str_replace(' ', '', ucwords(str_replace(array('-', '_'), ' ', $segment)));
                if (method_exists($value, $getter)) {
                    $value = $value->{$getter}();
                    continue;
                }
            }
            return $default;
        }
        return $value;
    }
}

if (!function_exists('mvc_tpl_truthy')) {
    function mvc_tpl_truthy($path, array $scope)
    {
        return (bool) mvc_tpl_value($path, $scope, false);
    }
}

if (!function_exists('mvc_script_normalize')) {
    function mvc_script_normalize($value, $raw = false)
    {
        if (!$raw) {
            if ($value === null)
                return '';
            if (is_bool($value))
                return $value ? '1' : '';
            if (is_scalar($value))
                return (string) $value;
            return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }
        if (!is_string($value))
            return $value;
        $trim = trim($value);
        if ($trim === '')
            return '';
        $decoded = json_decode($trim, true);
        if (json_last_error() === JSON_ERROR_NONE)
            return $decoded;
        if ($trim === 'true')
            return true;
        if ($trim === 'false')
            return false;
        if ($trim === 'null')
            return null;
        if (is_numeric($trim))
            return strpos($trim, '.') !== false ? (float) $trim : (int) $trim;
        return $value;
    }
}

if (!function_exists('mvc_theme_asset_url')) {
    function mvc_theme_asset_url($relative)
    {
        $relative = ltrim(str_replace('\\', '/', (string) $relative), '/');
        if (strpos($relative, '..') !== false) {
            throw new RuntimeException('Invalid theme asset path.');
        }

        $root = rtrim(str_replace('\\', '/', mvc_tpl_current_theme_root()), '/');
        $pos = strpos($root, '/Files/');
        if ($pos === false) {
            throw new RuntimeException('Theme web path could not be resolved.');
        }

        return substr($root, $pos) . '/' . $relative;
    }
}

if (!function_exists('mvc_theme_asset_hash')) {
    function mvc_theme_asset_hash($content)
    {
        return substr(hash('sha256', (string) $content), 0, 16);
    }
}

if (!function_exists('mvc_strip_browser_asset_comments')) {
    function mvc_strip_browser_asset_comments($content, $kind)
    {
        $content = (string) $content;
        $kind = strtolower((string) $kind);
        $length = strlen($content);
        if ($length === 0)
            return $content;

        if ($kind === 'css') {
            $out = '';
            for ($i = 0; $i < $length;) {
                $run = strcspn($content, "\"'/", $i);
                if ($run > 0) {
                    $out .= substr($content, $i, $run);
                    $i += $run;
                    if ($i >= $length)
                        break;
                }
                $ch = $content[$i];
                if ($ch === '"' || $ch === "'") {
                    $start = $i++;
                    $quote = $ch;
                    while ($i < $length) {
                        $i += strcspn($content, '\\' . $quote, $i);
                        if ($i >= $length)
                            break;
                        if ($content[$i] === '\\') {
                            $i += min(2, $length - $i);
                            continue;
                        }
                        $i++;
                        break;
                    }
                    $out .= substr($content, $start, $i - $start);
                    continue;
                }
                if ($i + 1 < $length && $content[$i + 1] === '*') {
                    $start = $i + 2;
                    $finish = strpos($content, '*/', $start);
                    $end = $finish === false ? $length : $finish;
                    $newLines = $end > $start ? substr_count($content, "\n", $start, $end - $start) : 0;
                    $out .= $newLines ? str_repeat("\n", $newLines) : ' ';
                    $i = $finish === false ? $length : $finish + 2;
                    continue;
                }
                $out .= $ch;
                $i++;
            }
            return trim($out) . "\n";
        }

        if ($kind !== 'js')
            return $content;

        $out = '';
        $canStartRegex = true;
        $keywordsBeforeRegex = array(
            'return' => true, 'throw' => true, 'case' => true, 'delete' => true,
            'void' => true, 'typeof' => true, 'instanceof' => true, 'in' => true,
            'of' => true, 'yield' => true, 'await' => true, 'new' => true, 'else' => true,
            'do' => true
        );

        for ($i = 0; $i < $length;) {
            $ch = $content[$i];
            $next = $i + 1 < $length ? $content[$i + 1] : '';

            if ($ch === '/' && $next === '/') {
                $i += 2;
                $i += strcspn($content, "\r\n", $i);
                if ($i < $length) {
                    if ($content[$i] === "\r" && $i + 1 < $length && $content[$i + 1] === "\n") {
                        $out .= "\r\n";
                        $i += 2;
                    } else {
                        $out .= $content[$i++];
                    }
                }
                continue;
            }

            if ($ch === '/' && $next === '*') {
                $start = $i + 2;
                $finish = strpos($content, '*/', $start);
                $end = $finish === false ? $length : $finish;
                $newLines = preg_replace('/[^\r\n]+/', '', substr($content, $start, $end - $start));
                $out .= $newLines !== '' ? $newLines : ' ';
                $i = $finish === false ? $length : $finish + 2;
                continue;
            }

            if ($ch === "'" || $ch === '"' || $ch === '`') {
                $quote = $ch;
                $start = $i++;
                while ($i < $length) {
                    $i += strcspn($content, '\\' . $quote, $i);
                    if ($i >= $length)
                        break;
                    if ($content[$i] === '\\') {
                        $i += min(2, $length - $i);
                        continue;
                    }
                    $i++;
                    break;
                }
                $out .= substr($content, $start, $i - $start);
                $canStartRegex = false;
                continue;
            }

            if ($ch === '/' && $canStartRegex) {
                $start = $i++;
                $inClass = false;
                while ($i < $length) {
                    $i += strcspn($content, '\\[]/', $i);
                    if ($i >= $length)
                        break;
                    $c = $content[$i++];
                    if ($c === '\\') {
                        if ($i < $length)
                            $i++;
                        continue;
                    }
                    if ($c === '[')
                        $inClass = true;
                    elseif ($c === ']')
                        $inClass = false;
                    elseif ($c === '/' && !$inClass)
                        break;
                }
                $i += strspn($content, 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz', $i);
                $out .= substr($content, $start, $i - $start);
                $canStartRegex = false;
                continue;
            }

            if (ctype_space($ch)) {
                $run = max(1, strspn($content, " \t\r\n\v\f", $i));
                $out .= substr($content, $i, $run);
                $i += $run;
                continue;
            }

            if (ctype_alpha($ch) || $ch === '_' || $ch === '$') {
                $start = $i++;
                while ($i < $length) {
                    $i += strspn($content, 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789_$', $i);
                    if ($i < $length && ctype_alnum($content[$i])) {
                        $i++;
                        continue;
                    }
                    break;
                }
                $word = substr($content, $start, $i - $start);
                $out .= $word;
                $canStartRegex = isset($keywordsBeforeRegex[$word]);
                continue;
            }

            if (ctype_digit($ch) || ($ch === '.' && $next !== '' && ctype_digit($next))) {
                $start = $i++;
                $i += strspn($content, 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789_.', $i);
                $out .= substr($content, $start, $i - $start);
                $canStartRegex = false;
                continue;
            }

            $out .= $ch;
            $i++;
            if ($ch === ')' || $ch === ']' || $ch === '}') {
                $canStartRegex = false;
            } elseif ($ch === '.') {
                $canStartRegex = false;
            } elseif (strpos('([{,;:=!?&|^~<>+*%-', $ch) !== false) {
                $canStartRegex = true;
            }
        }

        return trim($out) . "\n";
    }
}

if (!function_exists('mvc_theme_publish_asset')) {
    function mvc_theme_publish_asset($relative, $type, $content)
    {
        $relative = ltrim(str_replace('\\', '/', (string) $relative), '/');
        $type = strtolower((string) $type);
        if ($type !== 'css') {
            throw new RuntimeException('Only CSS uses the generated asset publisher.');
        }

        $content = mvc_strip_browser_asset_comments($content, 'css');
        $hash = mvc_theme_asset_hash($content);
        $stem = preg_replace('/\\.css$/i', '', $relative);
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9._-]+/', '-', $stem), '-'));
        if ($slug === '') {
            $slug = 'theme-style';
        }

        $publicRoot = dirname(__DIR__) . '/TemplateRuntime/Public';
        $generatedDir = $publicRoot . '/GeneratedStyles';
        if (!is_dir($generatedDir) && !@mkdir($generatedDir, 0775, true) && !is_dir($generatedDir)) {
            throw new RuntimeException('Generated theme style directory could not be created: ' . $generatedDir);
        }

        $base = $slug . '-' . $hash;
        $payloadName = $base . '.css';
        $payloadFile = $generatedDir . '/' . $payloadName;
        $phpName = $base . '.php';
        $phpFile = $generatedDir . '/' . $phpName;

        if (!is_file($payloadFile)) {
            if (@file_put_contents($payloadFile, (string) $content, LOCK_EX) === false) {
                throw new RuntimeException('Generated theme style payload could not be written: ' . $payloadFile);
            }
        }

        if (!is_file($phpFile)) {
            $wrapper = "<?php\n";
            $wrapper .= '$asset = __DIR__ . ' . var_export('/' . $payloadName, true) . ";\n";
            $wrapper .= '$etag = ' . var_export('"' . $hash . '"', true) . ";\n";
            $wrapper .= "header('Content-Type: text/css; charset=UTF-8');\n";
            $wrapper .= "header('Cache-Control: public, max-age=31536000, immutable');\n";
            $wrapper .= 'header(\'ETag: \' . $etag);' . "\n";
            $wrapper .= 'if (isset($_SERVER[\'HTTP_IF_NONE_MATCH\']) && trim($_SERVER[\'HTTP_IF_NONE_MATCH\']) === $etag) { http_response_code(304); exit; }' . "\n";
            $wrapper .= 'if (!is_file($asset)) { http_response_code(404); exit; }' . "\n";
            $wrapper .= 'header(\'Content-Length: \' . filesize($asset));' . "\n";
            $wrapper .= 'readfile($asset);' . "\n";
            if (@file_put_contents($phpFile, $wrapper, LOCK_EX) === false) {
                throw new RuntimeException('Generated PHP theme style asset could not be written: ' . $phpFile);
            }
        }

        return '/Files/Src/MVC/TemplateRuntime/Public/GeneratedStyles/' . rawurlencode($phpName) . '?v=' . rawurlencode($hash);
    }
}

if (!function_exists('mvc_theme_script_translate_source')) {
    function mvc_theme_script_translate_source($source)
    {
        $source = (string) $source;
        for ($pass = 0; $pass < 3; $pass++) {
            $previous = $source;
            $source = preg_replace_callback('/%([a-z][a-z0-9_]*)%/', function ($match) {
                $translated = (string) mvc_theme_text($match[1], $match[0]);
                $translated = str_replace('\\', '\\\\', $translated);
                $translated = str_replace("\r", '\\r', $translated);
                $translated = str_replace("\n", '\\n', $translated);
                $translated = str_replace("\t", '\\t', $translated);
                $translated = str_replace("'", "\\'", $translated);
                $translated = str_replace('"', '\\"', $translated);
                $translated = str_replace('`', '\\`', $translated);
                $translated = str_replace('${', '\\${', $translated);
                return $translated;
            }, $source);
            if ($source === $previous) {
                break;
            }
        }
        return $source;
    }
}

if (!function_exists('mvc_theme_script_bundle_source')) {
    function mvc_theme_script_bundle_source($relative, $bundle)
    {
        $relative = ltrim(str_replace('\\', '/', (string) $relative), '/');
        $bundle = (string) $bundle;
        if (strpos($relative, '..') !== false || substr($relative, -4) !== '.php') {
            throw new RuntimeException('Invalid theme JavaScript PHP bundle path.');
        }
        if (!preg_match('/^[a-z0-9][a-z0-9._-]*$/', $bundle)) {
            throw new RuntimeException('Invalid theme JavaScript bundle name.');
        }

        if (function_exists('mvc_theme_plain_asset_source')) {
            $source = mvc_theme_plain_asset_source($relative, 'js');
            $name = preg_quote($bundle, '/');
            $pattern = '/^[ \t]*\/\/[ \t]*\[%[ \t]*bundle:' . $name . '[ \t]*%\][ \t]*\r?$\R(.*?)^[ \t]*\/\/[ \t]*\[%[ \t]*endbundle[ \t]*%\][ \t]*\r?$/ms';
            if (preg_match($pattern, $source, $match)) {
                return rtrim((string) $match[1]) . "\n";
            }
        }

        throw new RuntimeException('Theme JavaScript bundle not found: ' . $relative . ' -> ' . $bundle);
    }
}

if (!function_exists('mvc_theme_script_bundle_url')) {
    function mvc_theme_script_bundle_url($relative, $bundle)
    {
        $source = mvc_theme_script_bundle_source($relative, $bundle);
        $translated = mvc_theme_script_translate_source($source);
        $version = mvc_theme_asset_hash($translated);
        $url = mvc_theme_asset_url($relative);
        return $url . (strpos($url, '?') === false ? '?' : '&')
            . 'bundle=' . rawurlencode((string) $bundle)
            . '&v=' . rawurlencode($version);
    }
}

if (!function_exists('mvc_theme_script_tag')) {
    function mvc_theme_script_tag($relative, $bundle = 'default', $configName = '', array $scope = array(), $attrs = '')
    {
        static $runtimePrinted = false;

        $html = '';
        if ($configName !== '') {
            if (!preg_match('/^[a-z][a-z_]*$/', $configName)) {
                throw new RuntimeException('Invalid script config name.');
            }
            $file = dirname(__DIR__) . '/TemplateRuntime/ScriptConfigs/' . $configName . '.php';
            if (!is_file($file)) {
                throw new RuntimeException('Script config not found: ' . $configName);
            }
            $factory = require $file;
            if (!is_callable($factory)) {
                throw new RuntimeException('Invalid script config: ' . $configName);
            }
            $data = (array) call_user_func($factory, $scope);
            $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
            if ($json === false) {
                $json = '{}';
            }
            $nameJson = json_encode((string) $configName, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $html .= '<script>window.ZonelyScriptData=window.ZonelyScriptData||{};window.ZonelyScriptData[' . $nameJson . ']=' . $json . ';</script>';
        }

        if (!$runtimePrinted) {
            $runtimeRelative = 'Scripts/runtime-client.php';
            $runtimeUrl = mvc_theme_script_bundle_url($runtimeRelative, 'runtime');
            $html .= '<script src="' . mvc_e($runtimeUrl) . '" data-zonely-theme-script="1" data-zonely-source="' . mvc_e($runtimeRelative) . '" data-zonely-bundle="runtime"></script>';
            $runtimePrinted = true;
        }

        $url = mvc_theme_script_bundle_url($relative, $bundle);

        $safeAttrs = trim((string) $attrs);
        if ($safeAttrs !== '' && preg_match('/[<>]/', $safeAttrs)) {
            $safeAttrs = '';
        }

        return $html . '<script src="' . mvc_e($url) . '"'
            . ($safeAttrs !== '' ? ' ' . $safeAttrs : '')
            . ' data-zonely-theme-script="1"'
            . ' data-zonely-spa-replay="1"'
            . ' data-zonely-source="' . mvc_e($relative) . '"'
            . ' data-zonely-bundle="' . mvc_e($bundle) . '"'
            . $requiresAttr . '></script>';
    }
}

if (!function_exists('mvc_theme_style_tag')) {
    function mvc_theme_style_tag($relative, $attrs = '')
    {
        $relative = ltrim(str_replace('\\', '/', (string) $relative), '/');
        if (strpos($relative, '..') !== false || substr($relative, -4) !== '.css') {
            throw new RuntimeException('Invalid theme CSS path.');
        }

        $themeRoot = rtrim(mvc_tpl_current_theme_root(), '/\\');
        $styleFile = $themeRoot . '/' . $relative;
        if (!is_file($styleFile)) {
            throw new RuntimeException('Theme CSS file not found: ' . $relative);
        }
        $source = file_get_contents($styleFile);
        if ($source === false) {
            throw new RuntimeException('Theme CSS file could not be read: ' . $relative);
        }
        $url = mvc_theme_publish_asset($relative, 'css', $source);

        $safeAttrs = trim((string) $attrs);
        if ($safeAttrs !== '' && preg_match('/[<>]/', $safeAttrs)) {
            $safeAttrs = '';
        }
        return '<link rel="stylesheet" href="' . mvc_e($url) . '"'
            . ($safeAttrs !== '' ? ' ' . $safeAttrs : '') . '>';
    }
}

if (!function_exists('mvc_request_domain')) {
    function mvc_request_domain()
    {
        $raw = '';
        if (defined('ZONELY_TENANT_DOMAIN') && (string) ZONELY_TENANT_DOMAIN !== '') {
            $raw = (string) ZONELY_TENANT_DOMAIN;
        } elseif (isset($_ENV['ZONELY_TENANT_DOMAIN']) && $_ENV['ZONELY_TENANT_DOMAIN'] !== '') {
            $raw = (string) $_ENV['ZONELY_TENANT_DOMAIN'];
        } elseif (function_exists('getenv') && getenv('ZONELY_TENANT_DOMAIN')) {
            $raw = (string) getenv('ZONELY_TENANT_DOMAIN');
        }
        if ($raw === '') {
            $raw = isset($_SERVER['HTTP_HOST'])
                ? (string) $_SERVER['HTTP_HOST']
                : (isset($_SERVER['SERVER_NAME']) ? (string) $_SERVER['SERVER_NAME'] : 'localhost');
        }
        if (strpos($raw, ',') !== false)
            $raw = trim((string) explode(',', $raw)[0]);
        $raw = preg_replace('~^https?://~i', '', trim($raw));
        $raw = preg_replace('~^//~', '', $raw);
        $raw = preg_replace('~/.*$~', '', $raw);
        $raw = preg_replace('~:\d+$~', '', $raw);
        $raw = strtolower(preg_replace('~^www\.~i', '', $raw));
        $domain = preg_replace('/[^a-z0-9.\-]/', '', $raw);
        return $domain !== '' ? $domain : 'localhost';
    }
}

if (!function_exists('mvc_theme_locator')) {
    function mvc_theme_locator()
    {
        static $locator = null;
        if ($locator === null) {
            $locator = new \Zonely\MVC\Services\ThemeLocator(defined('__ROOT__') ? __ROOT__ : null, function_exists('mvc_request_domain') ? mvc_request_domain() : null);
        }
        return $locator;
    }
}

if (!function_exists('mvc_theme_base_name')) {
    function mvc_theme_base_name()
    {
        return mvc_theme_locator()->baseThemeName();
    }
}

if (!function_exists('mvc_active_theme_name')) {
    function mvc_active_theme_name()
    {
        return mvc_theme_locator()->activeThemeName();
    }
}

if (!function_exists('mvc_core_themes_root')) {
    function mvc_core_themes_root()
    {
        return mvc_theme_locator()->coreThemesRoot();
    }
}

if (!function_exists('mvc_theme_chain_names')) {
    function mvc_theme_chain_names($themeName = '')
    {
        if ((string) $themeName === '')
            $themeName = mvc_active_theme_name();
        return mvc_theme_locator()->chainNames($themeName);
    }
}

if (!function_exists('mvc_theme_read_roots')) {
    function mvc_theme_read_roots($themeName = '')
    {
        if ((string) $themeName === '')
            $themeName = mvc_active_theme_name();
        return mvc_theme_locator()->readRoots($themeName);
    }
}

if (!function_exists('mvc_theme_source_root')) {
    function mvc_theme_source_root($themeName)
    {
        $themeName = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $themeName);
        if ($themeName === '')
            $themeName = mvc_theme_base_name();
        return mvc_theme_locator()->sourceRoot($themeName);
    }
}

if (!function_exists('mvc_theme_available_for_domain')) {
    function mvc_theme_available_for_domain($themeName, $domain = '')
    {
        $themeName = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $themeName);
        if ($themeName === '')
            return false;
        $domain = $domain !== '' ? preg_replace('/[^a-z0-9.\-]/', '', strtolower((string) $domain)) : mvc_request_domain();
        $private = rtrim(str_replace('\\', '/', (string) __ROOT__), '/') . '/Files/Templates/' . $domain . '/Views/Themes/' . $themeName;
        if (is_dir($private) && is_file($private . '/theme.json')) {
            $manifest = json_decode((string) @file_get_contents($private . '/theme.json'), true);
            $owner = is_array($manifest) ? strtolower(trim((string) ($manifest['ownerDomain'] ?? $manifest['domain'] ?? ''))) : '';
            $source = is_array($manifest) ? strtolower(trim((string) ($manifest['source'] ?? ''))) : '';
            $ownedCustom = ($owner !== '' && $owner === strtolower($domain)) || in_array($source, array('created', 'zip', 'domain', 'custom'), true);
            $isPrivate = is_array($manifest) &&
                !empty($manifest) &&
                empty($manifest['public']) &&
                strtolower((string) ($manifest['visibility'] ?? 'private')) !== 'public' &&
                $ownedCustom;
            if ($isPrivate)
                return true;
        }
        return mvc_theme_source_root($themeName) !== '';
    }
}

if (!function_exists('mvc_domain_template_override_path')) {
    function mvc_domain_template_override_path($sourcePath)
    {
        $sourcePath = str_replace('\\', '/', (string) $sourcePath);
        $root = rtrim(str_replace('\\', '/', (string) __ROOT__), '/');

        $relative = '';
        $sharedPrefix = $root . '/Files/Templates/_shared/';
        $srcPrefix = $root . '/Files/Src/';
        $legacyPrefix = $root . '/Files/';
        if (strpos($sourcePath, $sharedPrefix) === 0) {
            $relative = ltrim(substr($sourcePath, strlen($sharedPrefix)), '/');
        } elseif (strpos($sourcePath, $srcPrefix) === 0) {
            $relative = ltrim(substr($sourcePath, strlen($srcPrefix)), '/');
        } elseif (strpos($sourcePath, $legacyPrefix) === 0) {
            $relative = ltrim(substr($sourcePath, strlen($legacyPrefix)), '/');
        } else {
            return $sourcePath;
        }
        if (!preg_match('~^(?:Views/Themes|Admin)/~', $relative))
            return $sourcePath;

        $domain = mvc_request_domain();
        $overrideRoot = $root . '/Files/Templates/' . $domain;

        $relativeCandidates = array();
        if (preg_match('~^Views/Themes/([^/]+)/(.*)$~', $relative, $match)) {
            $active = isset($GLOBALS['themeName']) ? trim((string) $GLOBALS['themeName']) : '';
            if ($active !== '' && preg_match('/^[A-Za-z0-9_-]+$/', $active) && strcasecmp($active, $match[1]) !== 0) {
                $relativeCandidates[] = 'Views/Themes/' . $active . '/' . $match[2];
            }
        }
        $relativeCandidates[] = $relative;
        $relativeCandidates = array_values(array_unique($relativeCandidates));

        static $sftpSyncChecked = array();
        static $sftpTemplateManager = null;

        $skipSftpPull = !empty($GLOBALS['ZONELY_WORKSPACE_SKIP_SFTP_PULL']);
        if (!$skipSftpPull) {
            foreach ($relativeCandidates as $candidateRelative) {
                $mirrorRelative = preg_replace('/\.php$/i', '.tpl', (string) $candidateRelative);
                $mirrorRelative = preg_replace('~^Views/Themes/~i', 'Themes/', (string) $mirrorRelative);
                $mirrorPath = $root . '/Files/Templates/.sftp-converted/' . $domain . '/' . ltrim((string) $mirrorRelative, '/');
                $syncKey = strtolower($domain . '|' . (string) $candidateRelative);
                if (!isset($sftpSyncChecked[$syncKey]) && is_file($mirrorPath)) {
                    if (!class_exists('ZonelyTemplateManager')) {
                        $managerCandidates = array(
                            $root . '/Files/Src/MVC/Workspace/Engine/TemplateManager.php',
                            $root . '/Files/MVC/Workspace/Engine/TemplateManager.php',
                        );
                        foreach ($managerCandidates as $managerPath) {
                            if (is_file($managerPath)) {
                                require_once $managerPath;
                                break;
                            }
                        }
                    }
                    if (!class_exists('ZonelyTemplateManager'))
                        continue;
                    $sftpSyncChecked[$syncKey] = true;
                    try {
                        if (!$sftpTemplateManager instanceof \ZonelyTemplateManager)
                            $sftpTemplateManager = new \ZonelyTemplateManager($root);
                        $syncTheme = null;
                        if (preg_match('~^Views/Themes/([^/]+)/~i', (string) $candidateRelative, $themeMatch))
                            $syncTheme = (string) $themeMatch[1];
                        $sftpTemplateManager->syncMirrorTemplate($domain, (string) $candidateRelative, $syncTheme);
                    } catch (\Throwable $ignoredSftpSyncError) {
                    }
                }
            }
        }

        foreach ($relativeCandidates as $candidateRelative) {
            $candidate = $overrideRoot . '/' . $candidateRelative;
            if (is_file($candidate))
                return $candidate;
        }

        if (preg_match('~^Views/Themes/([^/]+)/(.*)$~', $relative, $sharedMatch)) {
            $sharedRoot = function_exists('mvc_theme_source_root') ? mvc_theme_source_root((string) $sharedMatch[1]) : '';
            if ($sharedRoot !== '' && strpos(str_replace('\\', '/', $sharedRoot), '/Files/Templates/_shared/Views/Themes/') !== false) {
                $sharedFile = rtrim($sharedRoot, '/\\') . '/' . ltrim((string) $sharedMatch[2], '/');
                if (is_file($sharedFile))
                    return $sharedFile;
            }
        }
        return $sourcePath;
    }
}

if (!function_exists('mvc_asset_context_roots')) {
    function mvc_asset_context_roots()
    {
        $currentRoot = rtrim(str_replace('\\', '/', (string) mvc_tpl_current_theme_root()), '/');
        $siteRoot = rtrim(str_replace('\\', '/', (string) (defined('__ROOT__') ? __ROOT__ : '')), '/');
        $domain = function_exists('mvc_request_domain') ? mvc_request_domain() : 'localhost';
        $roots = array();

        $forcedContext = strtolower(trim((string) ($GLOBALS['__zonely_virtual_asset_context'] ?? '')));
        $forcedTheme = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($GLOBALS['__zonely_virtual_asset_theme'] ?? ''));
        if ($forcedContext === 'drawers') {
            $source = is_dir($siteRoot . '/Files/Src/Views/Themes/Drawers') ? $siteRoot . '/Files/Src/Views/Themes/Drawers' : $siteRoot . '/Files/Views/Themes/Drawers';
            if (is_dir($source))
                $roots[] = $source;
            $override = $siteRoot . '/Files/Templates/' . $domain . '/Views/Themes/Drawers';
            if (is_dir($override))
                $roots[] = $override;
            return array_values(array_unique($roots));
        }
        if ($forcedContext === 'theme' && $forcedTheme !== '') {
            $roots = function_exists('mvc_theme_read_roots') ? mvc_theme_read_roots($forcedTheme) : array();
            return array_values(array_unique($roots));
        }

        if (preg_match('~/Admin/AdminDrawers$~', $currentRoot)) {
            $source = is_dir($siteRoot . '/Files/Src/Admin/AdminDrawers') ? $siteRoot . '/Files/Src/Admin/AdminDrawers' : $siteRoot . '/Files/Admin/AdminDrawers';
            $roots[] = $source;
            $override = $siteRoot . '/Files/Templates/' . $domain . '/Admin/AdminDrawers';
            if (is_dir($override))
                $roots[] = $override;
            return array_values(array_unique($roots));
        }
        if (preg_match('~/Admin$~', $currentRoot)) {
            $source = is_dir($siteRoot . '/Files/Src/Admin') ? $siteRoot . '/Files/Src/Admin' : $siteRoot . '/Files/Admin';
            $roots[] = $source;
            $override = $siteRoot . '/Files/Templates/' . $domain . '/Admin';
            if (is_dir($override))
                $roots[] = $override;
            return array_values(array_unique($roots));
        }
        if (preg_match('~/Views/Themes/Drawers$~', $currentRoot)) {
            $source = is_dir($siteRoot . '/Files/Src/Views/Themes/Drawers') ? $siteRoot . '/Files/Src/Views/Themes/Drawers' : $siteRoot . '/Files/Views/Themes/Drawers';
            $roots[] = $source;
            $override = $siteRoot . '/Files/Templates/' . $domain . '/Views/Themes/Drawers';
            if (is_dir($override))
                $roots[] = $override;
            return array_values(array_unique($roots));
        }

        $themeName = '';
        if (function_exists('mvc_theme_locator'))
            $themeName = mvc_theme_locator()->themeNameFromRoot($currentRoot);
        if ($themeName === '')
            $themeName = isset($GLOBALS['themeName']) ? preg_replace('/[^A-Za-z0-9_-]/', '', (string) $GLOBALS['themeName']) : '';
        if ($themeName === '' && function_exists('mvc_active_theme_name'))
            $themeName = mvc_active_theme_name();
        $roots = function_exists('mvc_theme_read_roots') ? mvc_theme_read_roots($themeName) : array();
        if (!$roots && $currentRoot !== '' && is_dir($currentRoot))
            $roots[] = $currentRoot;
        return array_values(array_unique($roots));
    }
}

if (!function_exists('mvc_unified_asset_extract')) {
    function mvc_unified_asset_extract($file, $relative)
    {
        if (!is_file($file))
            return null;
        $relative = ltrim(str_replace('\\', '/', (string) $relative), '/');
        if ($relative === '')
            return null;

        static $fileCache = array();
        static $sliceCache = array();
        $mtime = (int) @filemtime($file);
        $size = (int) @filesize($file);
        $fingerprint = $file . '|' . $mtime . '|' . $size;
        $sliceKey = $fingerprint . '|' . $relative;
        if (array_key_exists($sliceKey, $sliceCache))
            return $sliceCache[$sliceKey];

        $apcuEnabled = function_exists('apcu_fetch') && filter_var(ini_get('apc.enabled'), FILTER_VALIDATE_BOOLEAN);
        $apcuKey = 'zonely:unified-slice:v1646:' . hash('sha256', $sliceKey);
        if ($apcuEnabled) {
            $ok = false;
            $cached = apcu_fetch($apcuKey, $ok);
            if ($ok && is_string($cached))
                return $sliceCache[$sliceKey] = $cached;
            if ($ok && $cached === false)
                return $sliceCache[$sliceKey] = null;
        }

        if (!isset($fileCache[$fingerprint])) {
            foreach (array_keys($fileCache) as $key) {
                if (strpos($key, $file . '|') === 0 && $key !== $fingerprint)
                    unset($fileCache[$key]);
            }
            $source = @file_get_contents($file);
            if ($source === false)
                return $sliceCache[$sliceKey] = null;
            $fileCache[$fingerprint] = (string) $source;
        }
        $source = $fileCache[$fingerprint];

        $begin = '/*@@ZONELY_ASSET:' . $relative . '@@*/';
        $end = '/*@@END_ZONELY_ASSET@@*/';
        static $assetOffsets = [];
        if (!isset($assetOffsets[$fingerprint])) {
            $offsets = [];
            $cursor = 0;
            while (($offset = strpos($source, '/*@@ZONELY_ASSET:', $cursor)) !== false) {
                $last = strpos($source, '@@*/', $offset + 17);
                if ($last === false) break;
                $cursor = $last + 4;
                $offsets[substr($source, $offset, $cursor - $offset)] ??= $offset;
            }
            $assetOffsets[$fingerprint] = $offsets;
        }
        $start = $assetOffsets[$fingerprint][$begin] ?? false;
        if ($start === false) {
            if ($apcuEnabled)
                @apcu_store($apcuKey, false, 600);
            return $sliceCache[$sliceKey] = null;
        }
        $start += strlen($begin);
        if (isset($source[$start]) && $source[$start] === "\r")
            $start++;
        if (isset($source[$start]) && $source[$start] === "\n")
            $start++;
        $finish = strpos($source, $end, $start);
        if ($finish === false)
            return $sliceCache[$sliceKey] = null;
        $payload = rtrim((string) substr($source, $start, $finish - $start), "\r\n") . "\n";
        $sliceCache[$sliceKey] = $payload;
        if ($apcuEnabled)
            @apcu_store($apcuKey, $payload, 3600);
        return $payload;
    }
}

if (!function_exists('mvc_theme_repair_unified_asset_source')) {
    function mvc_theme_repair_unified_asset_source($relative, $kind, array $roots = array())
    {
        $relative = ltrim(str_replace('\\', '/', (string) $relative), '/');
        $kind = strtolower((string) $kind);
        $prefix = $kind === 'js' ? 'Scripts/' : ($kind === 'css' ? 'Styles/' : ($kind === 'icon' ? 'Icons/' : ''));
        if ($prefix === '' || $relative === '' || strpos($relative, $prefix) !== 0 || strpos($relative, '..') !== false)
            return null;
        if (!$roots)
            $roots = function_exists('mvc_asset_context_roots') ? mvc_asset_context_roots() : array();

        foreach (array_reverse($roots) as $root) {
            $root = rtrim((string) $root, '/\\');
            if ($root === '' || !is_dir($root))
                continue;
            $manifestFile = $root . '/theme.json';
            if (!is_file($manifestFile))
                continue;
            $manifest = json_decode((string) @file_get_contents($manifestFile), true);
            if (!is_array($manifest))
                continue;
            $sourceType = strtolower(trim((string) ($manifest['source'] ?? '')));
            $owner = trim((string) ($manifest['ownerDomain'] ?? $manifest['domain'] ?? ''));
            $isCustom = in_array($sourceType, array('created', 'zip', 'domain', 'custom', 'shared', 'managed'), true) || $owner !== '';
            if (!$isCustom)
                continue;

            $targetContainer = $root . '/' . $prefix . 'theme.php';
            $existing = mvc_unified_asset_extract($targetContainer, $relative);
            if ($existing !== null)
                return $existing;

            $starter = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($manifest['starterTheme'] ?? $manifest['baseTheme'] ?? ''));
            if ($starter === '')
                continue;
            $starterRoots = function_exists('mvc_theme_read_roots') ? mvc_theme_read_roots($starter) : array();
            foreach (array_reverse($starterRoots) as $starterRoot) {
                $starterRoot = rtrim((string) $starterRoot, '/\\');
                if ($starterRoot === '' || strcasecmp($starterRoot, $root) === 0)
                    continue;
                $starterContainer = $starterRoot . '/' . $prefix . 'theme.php';
                $payload = mvc_unified_asset_extract($starterContainer, $relative);
                if ($payload === null)
                    continue;

                $dir = dirname($targetContainer);
                if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir))
                    return $payload;
                $current = is_file($targetContainer) ? (string) @file_get_contents($targetContainer) : '';
                if (mvc_unified_asset_extract($targetContainer, $relative) !== null) {
                    return mvc_unified_asset_extract($targetContainer, $relative);
                }
                $block = ($current !== '' && substr($current, -1) !== "\n" ? "\n" : '')
                    . '/*@@ZONELY_ASSET:' . $relative . "@@*/\n"
                    . rtrim((string) $payload, "\r\n") . "\n"
                    . "/*@@END_ZONELY_ASSET@@*/\n";
                @file_put_contents($targetContainer, $block, FILE_APPEND | LOCK_EX);
                return $payload;
            }
        }
        return null;
    }
}

if (!function_exists('mvc_theme_open_managed_asset_payload')) {
    function mvc_theme_open_managed_asset_payload($payload, $relative, $kind, $root)
    {
        $payload = (string) $payload;
        if ($kind === 'js' && str_contains($payload, 'zonely-cookie-runtime')) {
            $payload = str_replace("info.href = '/kvkk'", "info.href = '/terms/privacy'", $payload);
        }
        if (strpos($payload, '@@ZONELY_MANAGED_PAYLOAD:') === false)
            return $payload;

        $root = rtrim((string) $root, '/\\');
        $manifestFile = $root . '/theme.json';
        if (!is_file($manifestFile))
            throw new RuntimeException(\mvc_i18n_label('ui_c9f93623c9d1f313'));
        $manifest = json_decode((string) @file_get_contents($manifestFile), true);
        if (!is_array($manifest))
            throw new RuntimeException(\mvc_i18n_label('ui_33a1622263cc211b'));
        if (!class_exists('Zonely\\MVC\\Workspace\\Services\\ThemeProtectionService')) {
            throw new RuntimeException(\mvc_i18n_label('ui_255aeaf70d1c5fbd'));
        }
        $domain = function_exists('mvc_request_domain') ? mvc_request_domain() : '';
        $service = new \Zonely\MVC\Workspace\Services\ThemeProtectionService($domain);
        return $service->openManagedPayload($payload, $kind, $relative, $manifest);
    }
}

if (!function_exists('mvc_theme_plain_asset_source')) {
    function mvc_theme_plain_asset_source($relative, $kind)
    {
        $relative = ltrim(str_replace('\\', '/', (string) $relative), '/');
        $kind = strtolower((string) $kind);
        if ($relative === '' || strpos($relative, '..') !== false)
            throw new RuntimeException('Invalid MVC asset source path.');
        $prefix = $kind === 'js' ? 'Scripts/' : ($kind === 'css' ? 'Styles/' : ($kind === 'icon' ? 'Icons/' : ''));
        if ($prefix === '' || strpos($relative, $prefix) !== 0)
            throw new RuntimeException('MVC asset source is outside the expected directory.');

        $roots = mvc_asset_context_roots();
        foreach (array_reverse($roots) as $root) {
            $root = rtrim((string) $root, '/\\');
            $exact = $root . '/' . $relative;
            if (is_file($exact)) {
                $payload = @file_get_contents($exact);
                if ($payload !== false) {
                    return mvc_theme_open_managed_asset_payload((string) $payload, $relative, $kind, $root);
                }
            }
            $unified = $root . '/' . $prefix . 'theme.php';
            $payload = mvc_unified_asset_extract($unified, $relative);
            if ($payload !== null) {
                return mvc_theme_open_managed_asset_payload($payload, $relative, $kind, $root);
            }
        }
        $repaired = mvc_theme_repair_unified_asset_source($relative, $kind, $roots);
        if ($repaired !== null)
            return $repaired;
        throw new RuntimeException('MVC asset source not found: ' . $relative);
    }
}

if (!function_exists('mvc_theme_plain_asset_path')) {
    function mvc_theme_plain_asset_path($relative, $kind)
    {
        $relative = ltrim(str_replace('\\', '/', (string) $relative), '/');
        $kind = strtolower((string) $kind);
        $prefix = $kind === 'js' ? 'Scripts/' : ($kind === 'css' ? 'Styles/' : '');
        if ($prefix === '' || strpos($relative, $prefix) !== 0 || strpos($relative, '..') !== false)
            throw new RuntimeException('Invalid MVC theme asset source path.');
        $roots = mvc_asset_context_roots();
        foreach (array_reverse($roots) as $root) {
            $exact = rtrim((string) $root, '/\\') . '/' . $relative;
            if (is_file($exact))
                return $exact;
            $unified = rtrim((string) $root, '/\\') . '/' . $prefix . 'theme.php';
            if (mvc_unified_asset_extract($unified, $relative) !== null)
                return $unified;
        }
        $repaired = mvc_theme_repair_unified_asset_source($relative, $kind, $roots);
        if ($repaired !== null) {
            foreach (array_reverse($roots) as $root) {
                $unified = rtrim((string) $root, '/\\') . '/' . $prefix . 'theme.php';
                if (mvc_unified_asset_extract($unified, $relative) !== null)
                    return $unified;
            }
        }
        throw new RuntimeException('MVC theme asset source not found: ' . $relative);
    }
}

if (!function_exists('mvc_theme_plain_script_bundle')) {
    function mvc_theme_plain_script_bundle($relative, $bundle)
    {
        $bundle = (string) $bundle;
        if (!preg_match('/^[a-z0-9][a-z0-9._-]*$/', $bundle)) {
            throw new RuntimeException('Invalid MVC JavaScript bundle name.');
        }
        $relative = ltrim(str_replace('\\', '/', (string) $relative), '/');
        static $cache = array();
        $key = strtolower($relative . '|' . $bundle);
        if (isset($cache[$key]))
            return $cache[$key];

        $source = mvc_theme_plain_asset_source($relative, 'js');
        $name = preg_quote($bundle, '/');
        $pattern = '/^[ \t]*\/\/[ \t]*\[%[ \t]*bundle:' . $name . '[ \t]*%\][ \t]*\r?$\R(.*?)^[ \t]*\/\/[ \t]*\[%[ \t]*endbundle[ \t]*%\][ \t]*\r?$/ms';
        if (!preg_match($pattern, $source, $m)) {
            throw new RuntimeException('MVC JavaScript bundle not found: ' . $relative . ' -> ' . $bundle);
        }
        require_once dirname(__DIR__) . '/Services/AccountStateRuntime.php';
        return $cache[$key] = \Zonely\MVC\Services\AccountStateRuntime::script($relative, $bundle, rtrim((string) $m[1]) . "\n");
    }
}

if (!function_exists('mvc_theme_plain_asset_replace_values')) {
    function mvc_theme_plain_asset_replace_values($source, array $scope, $kind)
    {
        $source = (string) $source;
        $source = preg_replace_callback('/%icon:([A-Za-z0-9._\/-]+)%/', function ($m) use ($kind) {
            $value = mvc_theme_icon($m[1]);
            if ($kind === 'js') {
                $value = str_replace(array('\\', "\r", "\n", "\t", "'", '"', '`', '${'), array('\\\\', '\\r', '\\n', '\\t', "\\'", '\\"', '\\`', '\\${'), $value);
            }
            return $value;
        }, $source);
        $source = preg_replace_callback('/%endpoint:([A-Za-z][A-Za-z0-9_.-]*)%/', function ($m) use ($kind) {
            $value = mvc_endpoint_url($m[1]);
            if ($kind === 'js') {
                $value = str_replace(array('\\', "\r", "\n", "\t", "'", '"', '`', '${'), array('\\\\', '\\r', '\\n', '\\t', "\\'", '\\"', '\\`', '\\${'), $value);
            }
            return $value;
        }, $source);
        $source = preg_replace_callback('/%value:([A-Za-z][A-Za-z0-9_.-]*)%/', function ($m) use ($scope, $kind) {
            $value = mvc_tpl_value($m[1], $scope, '');
            $value = is_scalar($value) || $value === null ? (string) $value : '';
            if ($kind === 'js') {
                $value = str_replace(array('\\', "\r", "\n", "\t", "'", '"', '`', '${'), array('\\\\', '\\r', '\\n', '\\t', "\\'", '\\"', '\\`', '\\${'), $value);
            }
            return $value;
        }, $source);
        return $source;
    }
}

if (!function_exists('mvc_theme_plain_asset_translate')) {
    function mvc_theme_plain_asset_translate($source, $kind)
    {
        $source = (string) $source;
        for ($pass = 0; $pass < 3; $pass++) {
            $before = $source;
            $source = preg_replace_callback('/%([a-z][a-z0-9_]*)%/', function ($m) use ($kind) {
                $value = (string) mvc_theme_text($m[1], $m[0]);
                if ($kind === 'js') {
                    $value = str_replace(array('\\', "\r", "\n", "\t", "'", '"', '`', '${'), array('\\\\', '\\r', '\\n', '\\t', "\\'", '\\"', '\\`', '\\${'), $value);
                }
                return $value;
            }, $source);
            if ($before === $source)
                break;
        }
        return $source;
    }
}

if (!function_exists('mvc_theme_runtime_namespace')) {
    function mvc_theme_runtime_namespace()
    {
        $currentRoot = rtrim(str_replace('\\', '/', (string) mvc_tpl_current_theme_root()), '/');
        if ($currentRoot !== '' && preg_match('~/Admin(?:/|$)~', $currentRoot))
            return '_admin';
        if ($currentRoot !== '' && preg_match('~/Views/Themes/Drawers(?:/|$)~', $currentRoot))
            return '_drawers';

        $themeName = '';
        if (function_exists('mvc_theme_locator')) {
            try {
                $themeName = (string) mvc_theme_locator()->themeNameFromRoot($currentRoot);
            } catch (\Throwable $ignore) {
            }
        }
        if ($themeName === '' || strcasecmp($themeName, 'Drawers') === 0) {
            $themeName = isset($GLOBALS['themeName']) ? (string) $GLOBALS['themeName'] : '';
        }
        if ($themeName === '' && function_exists('mvc_active_theme_name')) {
            try {
                $themeName = (string) mvc_active_theme_name();
            } catch (\Throwable $ignore) {
            }
        }
        $themeName = preg_replace('/[^A-Za-z0-9_-]/', '', $themeName);
        if ($themeName === '')
            $themeName = '_theme';

        return $themeName;
    }
}

if (!function_exists('mvc_theme_runtime_root')) {
    function mvc_theme_runtime_root()
    {
        $siteRoot = rtrim(str_replace('\\', '/', (string) (defined('__ROOT__') ? __ROOT__ : dirname(__DIR__, 4))), '/');
        if ($siteRoot === '')
            throw new RuntimeException('Theme runtime root could not be resolved.');
        return $siteRoot . '/Files/ThemeRuntime';
    }
}

if (!function_exists('mvc_theme_runtime_retire')) {
    function mvc_theme_runtime_retire()
    {
        return;
    }
}

if (!function_exists('mvc_runtime_cache_remove_tree')) {
    function mvc_runtime_cache_remove_tree($path)
    {
        $path = rtrim(str_replace('\\', '/', (string) $path), '/');
        if ($path === '' || !is_dir($path))
            return;
        foreach ((array) @scandir($path) as $entry) {
            if ($entry === '.' || $entry === '..')
                continue;
            $child = $path . '/' . $entry;
            if (is_dir($child) && !is_link($child))
                mvc_runtime_cache_remove_tree($child);
            else
                @unlink($child);
        }
        @rmdir($path);
    }
}

if (!function_exists('mvc_theme_runtime_cleanup_domain_namespaces')) {
    function mvc_theme_runtime_cleanup_domain_namespaces()
    {
        static $done = false;
        if ($done)
            return;
        $done = true;
        $root = mvc_theme_runtime_root();
        if (!is_dir($root))
            return;

        foreach ((array) @scandir($root) as $entry) {
            if ($entry === '.' || $entry === '..' || $entry === '.htaccess')
                continue;
            $path = $root . '/' . $entry;
            if (!is_dir($path) || is_link($path))
                continue;

            if (preg_match('/^.+-[a-f0-9]{10}$/i', $entry)) {
                mvc_runtime_cache_remove_tree($path);
            }
        }
    }
}

if (!function_exists('mvc_theme_runtime_prepare')) {
    function mvc_theme_runtime_prepare($dir)
    {
        $dir = rtrim((string) $dir, '/\\');
        if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new RuntimeException('Theme runtime directory could not be created.');
        }

        $root = mvc_theme_runtime_root();
        if (!is_dir($root) && !@mkdir($root, 0775, true) && !is_dir($root)) {
            throw new RuntimeException('Theme runtime root could not be created.');
        }
        mvc_theme_runtime_cleanup_domain_namespaces();

        $htaccess = $root . '/.htaccess';
        $rules = "Options -Indexes\n"
            . "<IfModule mod_authz_core.c>\n"
            . "  <FilesMatch \"^\\.\">\n"
            . "    Require all denied\n"
            . "  </FilesMatch>\n"
            . "</IfModule>\n"
            . "<IfModule mod_headers.c>\n"
            . "  <FilesMatch \"\\.(?:css|js)$\">\n"
            . "    Header set Cache-Control \"public, max-age=31536000, immutable\"\n"
            . "  </FilesMatch>\n"
            . "</IfModule>\n";
        $existingRules = is_file($htaccess) ? (string) @file_get_contents($htaccess) : '';
        if ($existingRules === '' || strpos($existingRules, 'Require all denied') === false) {
            @file_put_contents($htaccess, $rules, LOCK_EX);
        }
    }
}

if (!function_exists('mvc_theme_runtime_prune')) {
    function mvc_theme_runtime_prune($dir, $keepFile = '')
    {
        static $done = array();
        $key = strtolower(str_replace('\\', '/', (string) $dir));
        if (isset($done[$key]))
            return;
        $done[$key] = true;
        if (!is_dir($dir))
            return;

        $now = time();
        $files = (array) @glob(rtrim((string) $dir, '/\\') . '/*.{css,js}', GLOB_BRACE);
        if (count($files) < 120)
            return;

        usort($files, function ($a, $b) {
            return (int) @filemtime($a) <=> (int) @filemtime($b);
        });
        $removeBudget = max(0, count($files) - 96);
        foreach ($files as $file) {
            if ($removeBudget <= 0)
                break;
            if (!is_file($file) || $file === $keepFile)
                continue;
            $age = $now - (int) @filemtime($file);
            if ($age < 7 * 86400)
                continue;
            @unlink($file);
            $removeBudget--;
        }
    }
}

if (!function_exists('mvc_theme_asset_request_volatile')) {
    function mvc_theme_asset_request_volatile($relative, $kind, $label = '')
    {
        $relative = ltrim(str_replace('\\', '/', (string) $relative), '/');
        $kind = strtolower((string) $kind);
        if ($kind !== 'js' && $kind !== 'css')
            return false;

        static $memo = array();
        $theme = function_exists('mvc_theme_current_name') ? (string) mvc_theme_current_name() : (string) ($GLOBALS['themeName'] ?? '');
        $context = function_exists('mvc_theme_asset_controller_context') ? mvc_theme_asset_controller_context() : 'theme';
        $memoKey = strtolower($context . '|' . $theme . '|' . $kind . '|' . $relative . '|' . (string) $label);
        if (array_key_exists($memoKey, $memo))
            return (bool) $memo[$memoKey];

        if (stripos($relative, 'Protected/') === 0)
            return $memo[$memoKey] = true;

        $sourceRelative = $relative;
        if (stripos($sourceRelative, 'Protected/') === 0) {
            $sourceRelative = substr($sourceRelative, strlen('Protected/'));
        }

        $apcuEnabled = function_exists('apcu_fetch') && filter_var(ini_get('apc.enabled'), FILTER_VALIDATE_BOOLEAN);
        $apcuKey = '';
        if ($apcuEnabled && function_exists('mvc_theme_asset_controller_revision')) {
            try {
                $rev = mvc_theme_asset_controller_revision($theme !== '' ? $theme : 'Default', $sourceRelative, $kind, $context);
                $apcuKey = 'zonely:volatile:v1647:' . hash('sha256', $memoKey . '|' . $rev);
                $ok = false;
                $cached = apcu_fetch($apcuKey, $ok);
                if ($ok)
                    return $memo[$memoKey] = (bool) $cached;
            } catch (\Throwable $ignore) {
            }
        }

        $raw = '';
        try {
            if ($kind === 'js' && $label !== '' && preg_match('/^[a-z0-9][a-z0-9._-]*$/i', (string) $label) && function_exists('mvc_theme_plain_script_bundle')) {
                $raw = (string) mvc_theme_plain_script_bundle($sourceRelative, (string) $label);
            } elseif (function_exists('mvc_theme_plain_asset_source')) {
                $raw = (string) mvc_theme_plain_asset_source($sourceRelative, $kind);
            }
        } catch (\Throwable $ignore) {
            $raw = '';
        }

        $volatile = false;
        if ($raw !== '') {
            $volatile = strpos($raw, '[% server:') !== false ||
                (bool) preg_match('/%value:[A-Za-z][A-Za-z0-9_.-]*%/', $raw);
        }
        $memo[$memoKey] = $volatile;
        if ($apcuEnabled && $apcuKey !== '')
            @apcu_store($apcuKey, $volatile ? 1 : 0, 21600);
        return $volatile;
    }
}

if (!function_exists('mvc_theme_request_asset_register')) {
    function mvc_theme_request_asset_register($relative, $kind, $content = '', $label = '', $volatile = false, array $meta = array())
    {
        $kind = strtolower((string) $kind);
        if ($kind !== 'js' && $kind !== 'css')
            throw new RuntimeException('Invalid request theme asset kind.');
        $relative = ltrim(str_replace('\\', '/', (string) $relative), '/');
        $label = (string) $label;
        $sourceKind = strtolower((string) ($meta['sourceKind'] ?? $kind));
        if ($sourceKind !== 'js' && $sourceKind !== 'css')
            $sourceKind = $kind;
        $protected = !empty($meta['protected']);
        $styleMeta = isset($meta['styleMeta']) && is_array($meta['styleMeta']) ? $meta['styleMeta'] : array();
        $context = function_exists('mvc_theme_asset_controller_context') ? mvc_theme_asset_controller_context() : 'theme';
        if ($context !== 'drawers')
            $context = 'theme';
        $assetTheme = $context === 'drawers' ? '_drawers' : (function_exists('mvc_theme_current_name') ? (string) mvc_theme_current_name() : (string) ($GLOBALS['themeName'] ?? 'Default'));
        $assetTheme = preg_replace('/[^A-Za-z0-9_-]/', '', $assetTheme);
        if ($assetTheme === '')
            $assetTheme = $context === 'drawers' ? '_drawers' : 'Default';
        $descriptor = json_encode(array($context, $assetTheme, $kind, $sourceKind, $relative, $label, $protected, $styleMeta), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if (!is_string($descriptor))
            $descriptor = $kind . '|' . $relative . '|' . $label;
        $token = substr(hash('sha256', $descriptor), 0, 32);
        if (!isset($GLOBALS['__zonely_theme_request_assets']) || !is_array($GLOBALS['__zonely_theme_request_assets'])) {
            $GLOBALS['__zonely_theme_request_assets'] = array();
        }
        $GLOBALS['__zonely_theme_request_assets'][$token] = array(
            'token' => $token,
            'relative' => $relative,
            'kind' => $kind,
            'sourceKind' => $sourceKind,
            'label' => $label,
            'volatile' => (bool) $volatile,
            'protected' => $protected,
            'styleMeta' => $styleMeta,
            'context' => $context,
            'theme' => $assetTheme,
        );
        return '/__zonely-theme-asset/' . $kind . '/' . $token;
    }
}

if (!function_exists('mvc_theme_request_asset_get')) {
    function mvc_theme_request_asset_get($token, $kind = '')
    {
        $token = preg_replace('/[^a-f0-9]/i', '', (string) $token);
        if ($token === '' || empty($GLOBALS['__zonely_theme_request_assets'][$token]) || !is_array($GLOBALS['__zonely_theme_request_assets'][$token]))
            return null;
        $asset = $GLOBALS['__zonely_theme_request_assets'][$token];
        if ($kind !== '' && strtolower((string) $kind) !== strtolower((string) ($asset['kind'] ?? '')))
            return null;
        return $asset;
    }
}

if (!function_exists('mvc_theme_runtime_locale_key')) {
    function mvc_theme_runtime_locale_key()
    {
        $signature = implode('|', array(
            (string) mvc_theme_text('save', 'save'),
            (string) mvc_theme_text('cancel', 'cancel'),
            (string) mvc_theme_text('loading', 'loading'),
            (string) mvc_theme_text('close', 'close'),
        ));
        return substr(hash('sha256', $signature), 0, 8);
    }
}

if (!function_exists('mvc_theme_publish_main_bundle')) {
    function mvc_theme_publish_main_bundle($kind, $content, $group = 'main')
    {
        throw new RuntimeException('ThemeRuntime disk publishing is retired; use the virtual bundle controller.');
    }
}

if (!function_exists('mvc_theme_publish_stable_bundle')) {
    function mvc_theme_publish_stable_bundle($kind, $content, $slot = 'main')
    {
        throw new RuntimeException('ThemeRuntime disk publishing is retired; use the virtual bundle controller.');
    }
}

if (!function_exists('mvc_theme_runtime_cleanup_legacy_files')) {
    function mvc_theme_runtime_cleanup_legacy_files()
    {
        return;
    }
}

if (!function_exists('mvc_theme_asset_base64url_encode')) {
    function mvc_theme_asset_base64url_encode($value)
    {
        return rtrim(strtr(base64_encode((string) $value), '+/', '-_'), '=');
    }
}

if (!function_exists('mvc_theme_asset_base64url_decode')) {
    function mvc_theme_asset_base64url_decode($value)
    {
        $value = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $value);
        if ($value === '')
            return '';
        $pad = strlen($value) % 4;
        if ($pad)
            $value .= str_repeat('=', 4 - $pad);
        $decoded = base64_decode(strtr($value, '-_', '+/'), true);
        return $decoded === false ? '' : (string) $decoded;
    }
}

if (!function_exists('mvc_theme_asset_controller_secret')) {
    function mvc_theme_asset_controller_secret()
    {
        foreach (array('ZONELY_THEME_ASSET_SECRET', 'ZONELY_THEME_PROTECTION_SECRET') as $name) {
            if (isset($_ENV[$name]) && trim((string) $_ENV[$name]) !== '')
                return hash('sha256', (string) $_ENV[$name], true);
            if (function_exists('getenv')) {
                $value = getenv($name);
                if ($value !== false && trim((string) $value) !== '')
                    return hash('sha256', (string) $value, true);
            }
        }
        $root = rtrim(str_replace('\\', '/', (string) (defined('__ROOT__') ? __ROOT__ : dirname(__DIR__, 4))), '/');
        return hash('sha256', 'zonely-theme-asset-controller-v1647|' . $root, true);
    }
}

if (!function_exists('mvc_theme_memory_cache_store')) {
    function mvc_theme_memory_cache_store($key, $value, $ttl = 86400)
    {
        $key = (string) $key;
        $value = (string) $value;
        $ttl = max(60, (int) $ttl);
        if ($key === '')
            return false;

        $packed = $value;
        $compressed = false;
        if (strlen($value) > 1024 && function_exists('gzdeflate')) {
            $candidate = @gzdeflate($value, 5);
            if (is_string($candidate) && $candidate !== '' && strlen($candidate) < strlen($value) * 0.94) {
                $packed = $candidate;
                $compressed = true;
            }
        }
        $entry = array('k' => $key, 'e' => time() + $ttl, 'z' => $compressed ? 1 : 0, 'd' => $packed);

        $apcuEnabled = function_exists('apcu_store') && (
            (function_exists('apcu_enabled') && @apcu_enabled()) ||
            filter_var((string) ini_get('apc.enabled'), FILTER_VALIDATE_BOOLEAN)
        );
        if ($apcuEnabled) {
            return (bool) @apcu_store($key, $entry, $ttl);
        }

        if (function_exists('shm_attach') && function_exists('shm_put_var')) {
            $project = defined('__ROOT__') ? (string) __ROOT__ : dirname(__DIR__, 4);
            $sysKey = function_exists('ftok') ? @ftok(__FILE__, 'Z') : false;
            if (!is_int($sysKey) || $sysKey <= 0) {
                $sysKey = (int) (hexdec(substr(hash('sha256', $project . '|zonely-v1647'), 0, 7)) + 4096);
            }
            $segment = @shm_attach($sysKey, 33554432, 0660);
            if ($segment !== false) {
                $varKey = (int) (hexdec(substr(hash('sha256', $key), 0, 7)) + 1000);
                $catalogKey = 2;
                $catalog = @shm_has_var($segment, $catalogKey) ? @shm_get_var($segment, $catalogKey) : array();
                if (!is_array($catalog))
                    $catalog = array();
                $now = time();
                foreach ($catalog as $oldKey => $expires) {
                    if ((int) $expires < $now) {
                        @shm_remove_var($segment, (int) $oldKey);
                        unset($catalog[$oldKey]);
                    }
                }
                if (count($catalog) >= 80) {
                    asort($catalog, SORT_NUMERIC);
                    while (count($catalog) > 64) {
                        $oldKey = (int) array_key_first($catalog);
                        @shm_remove_var($segment, $oldKey);
                        unset($catalog[$oldKey]);
                    }
                }
                $ok = (bool) @shm_put_var($segment, $varKey, $entry);
                if ($ok) {
                    $catalog[$varKey] = (int) $entry['e'];
                    @shm_put_var($segment, $catalogKey, $catalog);
                }
                @shm_detach($segment);
                return $ok;
            }
        }
        return false;
    }
}

if (!function_exists('mvc_theme_memory_cache_fetch')) {
    function mvc_theme_memory_cache_fetch($key, &$found = null)
    {
        $key = (string) $key;
        $found = false;
        if ($key === '')
            return '';
        $entry = null;

        $apcuEnabled = function_exists('apcu_fetch') && (
            (function_exists('apcu_enabled') && @apcu_enabled()) ||
            filter_var((string) ini_get('apc.enabled'), FILTER_VALIDATE_BOOLEAN)
        );
        if ($apcuEnabled) {
            $ok = false;
            $candidate = @apcu_fetch($key, $ok);
            if ($ok && is_array($candidate))
                $entry = $candidate;
        } elseif (function_exists('shm_attach') && function_exists('shm_get_var')) {
            $project = defined('__ROOT__') ? (string) __ROOT__ : dirname(__DIR__, 4);
            $sysKey = function_exists('ftok') ? @ftok(__FILE__, 'Z') : false;
            if (!is_int($sysKey) || $sysKey <= 0) {
                $sysKey = (int) (hexdec(substr(hash('sha256', $project . '|zonely-v1647'), 0, 7)) + 4096);
            }
            $segment = @shm_attach($sysKey, 33554432, 0660);
            if ($segment !== false) {
                $varKey = (int) (hexdec(substr(hash('sha256', $key), 0, 7)) + 1000);
                if (@shm_has_var($segment, $varKey)) {
                    $candidate = @shm_get_var($segment, $varKey);
                    if (is_array($candidate))
                        $entry = $candidate;
                }
                if (is_array($entry) && (int) ($entry['e'] ?? 0) < time()) {
                    @shm_remove_var($segment, $varKey);
                    $catalogKey = 2;
                    if (@shm_has_var($segment, $catalogKey)) {
                        $catalog = @shm_get_var($segment, $catalogKey);
                        if (is_array($catalog) && isset($catalog[$varKey])) {
                            unset($catalog[$varKey]);
                            @shm_put_var($segment, $catalogKey, $catalog);
                        }
                    }
                    $entry = null;
                }
                @shm_detach($segment);
            }
        }

        if (!is_array($entry) || !isset($entry['k']) || !hash_equals((string) $entry['k'], $key))
            return '';
        if ((int) ($entry['e'] ?? 0) < time())
            return '';
        $payload = (string) ($entry['d'] ?? '');
        if (!empty($entry['z'])) {
            if (!function_exists('gzinflate'))
                return '';
            $decoded = @gzinflate($payload);
            if (!is_string($decoded))
                return '';
            $payload = $decoded;
        }
        $found = true;
        return $payload;
    }
}

if (!function_exists('mvc_theme_volatile_style_render_cache_key')) {
    function mvc_theme_volatile_style_render_cache_key($relative, array $scope, array $protection = array())
    {
        $theme = function_exists('mvc_theme_current_name') ? (string) mvc_theme_current_name() : (string) ($GLOBALS['themeName'] ?? 'Default');
        $context = function_exists('mvc_theme_asset_controller_context') ? mvc_theme_asset_controller_context() : 'theme';
        $state = array(
            'host' => function_exists('mvc_request_domain') ? mvc_request_domain() : (string) ($_SERVER['HTTP_HOST'] ?? ''),
            'path' => parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH),
            'locale' => function_exists('mvc_theme_runtime_locale_key') ? mvc_theme_runtime_locale_key() : 'default',
        );
        foreach ($scope as $name => $value) {
            if (!is_string($name) || $name === '' || strlen($name) > 80)
                continue;
            if (is_scalar($value) || $value === null)
                $state['s'][$name] = $value;
        }
        foreach (array('getSettings', 'addons', 'themesArray', 'getAccount') as $name) {
            $value = array_key_exists($name, $scope) ? $scope[$name] : ($GLOBALS[$name] ?? null);
            if (is_array($value))
                $state['a'][$name] = $value;
        }
        $policy = array(
            'apply' => !empty($protection['apply']) ? 1 : 0,
            'encode' => !empty($protection['encode']) ? 1 : 0,
            'domain' => (string) ($protection['domain'] ?? ''),
            'license' => (string) ($protection['licenseId'] ?? ''),
            'methods' => (array) ($protection['methods'] ?? array()),
        );
        $rev = '';
        try {
            $rev = mvc_theme_asset_controller_revision($theme !== '' ? $theme : 'Default', $relative, 'css', $context);
        } catch (\Throwable $ignore) {
        }
        $json = json_encode(array($state, $policy), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if (!is_string($json))
            $json = serialize(array($state, $policy));
        return 'zonely:volatile-render:v1647:' . hash('sha256', $theme . '|' . $context . '|' . $relative . '|' . $rev . '|' . $json);
    }
}

if (!function_exists('mvc_theme_snapshot_asset_url')) {
    function mvc_theme_snapshot_asset_url($content, $kind, $relative, $label = '')
    {
        $content = (string) $content;
        $kind = strtolower((string) $kind);
        if (($kind !== 'css' && $kind !== 'js') || $content === '')
            return '';
        $relative = ltrim(str_replace('\\', '/', (string) $relative), '/');
        $label = (string) $label;
        $theme = function_exists('mvc_theme_current_name') ? (string) mvc_theme_current_name() : (string) ($GLOBALS['themeName'] ?? 'Default');
        $theme = preg_replace('/[^A-Za-z0-9_-]/', '', $theme);
        if ($theme === '')
            $theme = 'Default';
        $host = function_exists('mvc_request_domain') ? (string) mvc_request_domain() : (string) ($_SERVER['HTTP_HOST'] ?? '');
        $host = strtolower(trim(preg_replace('~:\\d+$~', '', preg_replace('~^www\\.~', '', $host))));
        if ($host === '')
            $host = 'localhost';
        $hash = substr(hash('sha256', $content), 0, 40);
        $id = substr(hash('sha256', implode("\0", array('snapshot-v1647', $host, $theme, $kind, $relative, $label, $hash))), 0, 40);
        $cacheKey = 'zonely:snapshot:v1647:' . $id;
        if (!mvc_theme_memory_cache_store($cacheKey, $content, 172800))
            return '';
        $payload = implode("\0", array('snapshot-v1647', $host, $theme, $kind, $id, $hash));
        $sig = substr(hash_hmac('sha256', $payload, mvc_theme_asset_controller_secret()), 0, 40);
        $stem = strtolower(trim(preg_replace('/[^A-Za-z0-9._-]+/', '-', preg_replace('/\\.php$/i', '', basename($relative))), '-'));
        if ($stem === '')
            $stem = 'theme';
        $file = $stem . '-' . substr($hash, 0, 16) . '.' . $kind;
        return '/Files/Src/MVC/Http/ThemeAsset.php?zonely_snapshot=1'
            . '&theme=' . rawurlencode($theme)
            . '&kind=' . rawurlencode($kind)
            . '&id=' . rawurlencode($id)
            . '&v=' . rawurlencode($hash)
            . '&sig=' . rawurlencode($sig)
            . '&file=' . rawurlencode($file);
    }
}

if (!function_exists('mvc_theme_snapshot_controller_maybe_serve')) {
    function mvc_theme_snapshot_controller_maybe_serve()
    {
        if (empty($_GET['zonely_snapshot']))
            return false;
        $fail = function ($status) {
            if (!headers_sent()) {
                http_response_code((int) $status);
                header('Cache-Control: no-store, max-age=0');
                header('X-Content-Type-Options: nosniff');
            }
            return true;
        };
        $theme = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($_GET['theme'] ?? ''));
        $kind = strtolower((string) ($_GET['kind'] ?? ''));
        $id = preg_replace('/[^a-f0-9]/i', '', (string) ($_GET['id'] ?? ''));
        $hash = preg_replace('/[^a-f0-9]/i', '', (string) ($_GET['v'] ?? ''));
        $sig = preg_replace('/[^a-f0-9]/i', '', (string) ($_GET['sig'] ?? ''));
        if ($theme === '' || ($kind !== 'css' && $kind !== 'js') || strlen($id) !== 40 || strlen($hash) !== 40 || strlen($sig) !== 40)
            return $fail(400);
        $host = function_exists('mvc_request_domain') ? (string) mvc_request_domain() : (string) ($_SERVER['HTTP_HOST'] ?? '');
        $host = strtolower(trim(preg_replace('~:\\d+$~', '', preg_replace('~^www\\.~', '', $host))));
        if ($host === '')
            $host = 'localhost';
        $payload = implode("\0", array('snapshot-v1647', $host, $theme, $kind, $id, $hash));
        $expected = substr(hash_hmac('sha256', $payload, mvc_theme_asset_controller_secret()), 0, 40);
        if (!hash_equals($expected, $sig))
            return $fail(403);

        $etag = '"' . substr(hash('sha256', $id . '|' . $hash), 0, 32) . '"';
        $sendHeaders = function () use ($kind, $etag) {
            if (headers_sent())
                return;
            header('Content-Type: ' . ($kind === 'css' ? 'text/css' : 'application/javascript') . '; charset=UTF-8');
            header('X-Content-Type-Options: nosniff');
            header('Vary: Accept-Encoding');
            header('ETag: ' . $etag);
            header('Cache-Control: private, max-age=86400, immutable');
            header('CDN-Cache-Control: private, no-store');
            header('X-Zonely-Memory-Snapshot: 1');
        };
        if (trim((string) ($_SERVER['HTTP_IF_NONE_MATCH'] ?? '')) === $etag) {
            $sendHeaders();
            http_response_code(304);
            return true;
        }
        $found = false;
        $content = mvc_theme_memory_cache_fetch('zonely:snapshot:v1647:' . $id, $found);
        if (!$found || substr(hash('sha256', $content), 0, 40) !== $hash)
            return $fail(410);
        $sendHeaders();
        echo $content;
        return true;
    }
}

if (!function_exists('mvc_theme_guard_report_signature')) {
    function mvc_theme_guard_report_signature($themeName, $licensedDomain, $licenseId)
    {
        $themeName = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $themeName);
        $licensedDomain = strtolower(trim((string) $licensedDomain));
        $licensedDomain = preg_replace('~^https?://~i', '', $licensedDomain);
        $licensedDomain = preg_replace('~/.*$~', '', $licensedDomain);
        $licensedDomain = preg_replace('~:\d+$~', '', $licensedDomain);
        $licensedDomain = preg_replace('~^www\.~', '', $licensedDomain);
        $licenseId = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $licenseId);
        $payload = implode("\0", array('zonely-host-guard-v1', $themeName, $licensedDomain, $licenseId));
        return substr(hash_hmac('sha256', $payload, mvc_theme_asset_controller_secret()), 0, 48);
    }
}

if (!function_exists('mvc_theme_guard_report_url')) {
    function mvc_theme_guard_report_url($themeName, array $policy)
    {
        $themeName = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $themeName);
        $domain = strtolower(trim((string) ($policy['domain'] ?? '')));
        $domain = preg_replace('~^https?://~i', '', $domain);
        $domain = preg_replace('~/.*$~', '', $domain);
        $domain = preg_replace('~:\d+$~', '', $domain);
        $domain = preg_replace('~^www\.~', '', $domain);
        $licenseId = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($policy['licenseId'] ?? ''));
        if ($themeName === '' || $domain === '' || $licenseId === '' || !preg_match('/^[a-z0-9.-]+$/', $domain))
            return '';
        $sig = mvc_theme_guard_report_signature($themeName, $domain, $licenseId);
        return 'https://' . $domain . '/Files/Controllers/ControllersAll.php?main=Handlers&container=MainHandlers&zonely_guard_report=1'
            . '&theme=' . rawurlencode($themeName)
            . '&licensed_domain=' . rawurlencode($domain)
            . '&license=' . rawurlencode($licenseId)
            . '&sig=' . rawurlencode($sig);
    }
}

if (!function_exists('mvc_theme_guard_report_maybe_serve')) {
    function mvc_theme_guard_report_maybe_serve()
    {
        if (empty($_GET['zonely_guard_report']))
            return false;
        $finish = function ($status = 204) {
            if (!headers_sent()) {
                http_response_code((int) $status);
                header('Cache-Control: no-store, max-age=0');
                header('Pragma: no-cache');
                header('Access-Control-Allow-Origin: *');
                header('X-Content-Type-Options: nosniff');
                header('Content-Length: 0');
            }
            return true;
        };
        if (strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET')) === 'OPTIONS')
            return $finish(204);

        $themeName = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($_GET['theme'] ?? ''));
        $licensedDomain = strtolower(trim((string) ($_GET['licensed_domain'] ?? '')));
        $licensedDomain = preg_replace('~^https?://~i', '', $licensedDomain);
        $licensedDomain = preg_replace('~/.*$~', '', $licensedDomain);
        $licensedDomain = preg_replace('~:\d+$~', '', $licensedDomain);
        $licensedDomain = preg_replace('~^www\.~', '', $licensedDomain);
        $licenseId = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($_GET['license'] ?? ''));
        $sig = preg_replace('/[^a-f0-9]/i', '', (string) ($_GET['sig'] ?? ''));
        if ($themeName === '' || $licensedDomain === '' || $licenseId === '' || $sig === '' || !preg_match('/^[a-z0-9.-]+$/', $licensedDomain))
            return $finish(400);
        $expected = mvc_theme_guard_report_signature($themeName, $licensedDomain, $licenseId);
        if (!hash_equals($expected, $sig))
            return $finish(403);

        $requestDomain = function_exists('mvc_request_domain') ? strtolower((string) mvc_request_domain()) : strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
        $requestDomain = preg_replace('~:\d+$~', '', preg_replace('~^www\.~', '', $requestDomain));
        if ($requestDomain !== '' && strcasecmp($requestDomain, $licensedDomain) !== 0)
            return $finish(403);

        $attemptedHost = substr(trim((string) ($_GET['attempt'] ?? 'unknown')), 0, 190);
        $attemptedProtocol = substr(trim((string) ($_GET['proto'] ?? '')), 0, 20);
        $normalizedAttempt = strtolower($attemptedHost);
        $normalizedAttempt = preg_replace('~^https?://~i', '', $normalizedAttempt);
        $normalizedAttempt = preg_replace('~/.*$~', '', $normalizedAttempt);
        $normalizedAttempt = preg_replace('~:\d+$~', '', $normalizedAttempt);
        $normalizedAttempt = preg_replace('~^www\.~', '', $normalizedAttempt);
        if (($attemptedProtocol === 'http:' || $attemptedProtocol === 'https:') && strcasecmp($normalizedAttempt, $licensedDomain) === 0)
            return $finish(204);

        $ip = '';
        foreach (array($_SERVER['HTTP_CF_CONNECTING_IP'] ?? '', $_SERVER['REMOTE_ADDR'] ?? '') as $candidate) {
            $candidate = trim((string) $candidate);
            if ($candidate !== '' && filter_var($candidate, FILTER_VALIDATE_IP)) {
                $ip = $candidate;
                break;
            }
        }
        try {
            if (class_exists('Zonely\\MVC\\Workspace\\Services\\ThemeProtectionService')) {
                \Zonely\MVC\Workspace\Services\ThemeProtectionService::recordHostMismatch(
                    $themeName, $licensedDomain, $licenseId, $attemptedHost, $attemptedProtocol, $ip
                );
            }
        } catch (\Throwable $ignore) {
        }
        return $finish(204);
    }
}

if (!function_exists('mvc_theme_asset_controller_context')) {
    function mvc_theme_asset_controller_context()
    {
        $root = rtrim(str_replace('\\', '/', (string) mvc_tpl_current_theme_root()), '/');
        if ($root !== '' && preg_match('~/Views/Themes/Drawers$~i', $root))
            return 'drawers';
        return 'theme';
    }
}

if (!function_exists('mvc_theme_asset_controller_revision')) {
    function mvc_theme_asset_controller_revision($themeName, $relative, $kind, $context = 'theme', $localeKey = null)
    {
        $kind = strtolower((string) $kind);
        $locale = $localeKey !== null ? (string) $localeKey : (function_exists('mvc_theme_runtime_locale_key') ? mvc_theme_runtime_locale_key() : 'default');
        $context = strtolower(trim((string) $context));
        if ($context !== 'drawers')
            $context = 'theme';
        static $cache = array();
        $cacheKey = strtolower($context . '|' . (string) $themeName . '|' . (string) $relative . '|' . $kind . '|' . (string) $locale);
        if (isset($cache[$cacheKey]))
            return $cache[$cacheKey];
        $parts = array($context, (string) $themeName, (string) $relative, $kind, (string) $locale, class_exists('Zonely\MVC\TemplateRuntime\Compiler') ? (string) \Zonely\MVC\TemplateRuntime\Compiler::VERSION : '0');
        if ($kind === 'js') {
            require_once __DIR__ . '/../Services/AccountStateRuntime.php';
            $parts[] = 'account-state-' . \Zonely\MVC\Services\AccountStateRuntime::VERSION;
        }
        try {
            $path = mvc_theme_plain_asset_path($relative, $kind);
            if (is_file($path))
                $parts[] = (int) @filemtime($path) . ':' . (int) @filesize($path);
        } catch (\Throwable $ignore) {
        }
        return $cache[$cacheKey] = substr(hash('sha256', implode('|', $parts)), 0, 20);
    }
}

if (!function_exists('mvc_theme_asset_controller_url')) {
    function mvc_theme_asset_controller_url($relative, $kind, $label = '', $protected = false, array $styleMeta = array())
    {
        $kind = strtolower((string) $kind);
        if ($kind !== 'css' && $kind !== 'js')
            throw new RuntimeException('Invalid virtual theme asset kind.');
        $relative = ltrim(str_replace('\\', '/', (string) $relative), '/');
        $expected = $kind === 'css' ? 'Styles/' : 'Scripts/';
        if ($relative === '' || strpos($relative, '..') !== false || strpos($relative, $expected) !== 0) {
            throw new RuntimeException('Invalid virtual theme asset path.');
        }
        $label = (string) $label;
        $context = function_exists('mvc_theme_asset_controller_context') ? mvc_theme_asset_controller_context() : 'theme';
        if ($context !== 'drawers')
            $context = 'theme';
        if ($context === 'drawers') {
            $themeName = '_drawers';
        } else {
            $themeName = function_exists('mvc_theme_current_name') ? (string) mvc_theme_current_name() : (string) ($GLOBALS['themeName'] ?? '');
            if ($themeName === '' || strcasecmp($themeName, 'Drawers') === 0)
                $themeName = (string) ($GLOBALS['themeName'] ?? '');
            if (($themeName === '' || strcasecmp($themeName, 'Drawers') === 0) && function_exists('mvc_active_theme_name'))
                $themeName = (string) mvc_active_theme_name();
            $themeName = preg_replace('/[^A-Za-z0-9_-]/', '', $themeName);
            if ($themeName === '')
                $themeName = 'Default';
        }
        $metaJson = $styleMeta ? json_encode($styleMeta, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) : '';
        if (!is_string($metaJson))
            $metaJson = '';
        $rev = mvc_theme_asset_controller_revision($themeName, $relative, $kind, $context);
        $payload = implode("\0", array($context, $themeName, $relative, $kind, $label, $protected ? '1' : '0', $metaJson, $rev));
        $sig = substr(hash_hmac('sha256', $payload, mvc_theme_asset_controller_secret()), 0, 40);
        $file = preg_replace('/[^A-Za-z0-9._-]+/', '-', basename(preg_replace('/\.php$/i', '', $relative))) . '.' . ($protected ? 'js' : $kind);
        return '/Files/Src/MVC/Http/ThemeAsset.php?zonely_asset=1'
            . '&context=' . rawurlencode($context)
            . '&theme=' . rawurlencode($themeName)
            . '&kind=' . rawurlencode($kind)
            . '&path=' . rawurlencode(mvc_theme_asset_base64url_encode($relative))
            . '&label=' . rawurlencode(mvc_theme_asset_base64url_encode($label))
            . '&protected=' . ($protected ? '1' : '0')
            . '&meta=' . rawurlencode(mvc_theme_asset_base64url_encode($metaJson))
            . '&v=' . rawurlencode($rev)
            . '&sig=' . rawurlencode($sig)
            . '&file=' . rawurlencode($file);
    }
}

if (!function_exists('mvc_theme_bundle_manifest_encode')) {
    function mvc_theme_bundle_manifest_encode(array $manifest)
    {
        $json = json_encode($manifest, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        if (!is_string($json))
            return '';
        if (function_exists('gzdeflate')) {
            $packed = @gzdeflate($json, 6);
            if (is_string($packed) && $packed !== '')
                return 'z' . mvc_theme_asset_base64url_encode($packed);
        }
        return 'j' . mvc_theme_asset_base64url_encode($json);
    }
}

if (!function_exists('mvc_theme_bundle_manifest_decode')) {
    function mvc_theme_bundle_manifest_decode($encoded)
    {
        $encoded = (string) $encoded;
        if ($encoded === '' || strlen($encoded) > 24000)
            return null;
        $mode = substr($encoded, 0, 1);
        $raw = mvc_theme_asset_base64url_decode(substr($encoded, 1));
        if ($raw === '')
            return null;
        if ($mode === 'z') {
            if (!function_exists('gzinflate'))
                return null;
            $raw = @gzinflate($raw);
            if (!is_string($raw))
                return null;
        } elseif ($mode !== 'j') {
            return null;
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : null;
    }
}

if (!function_exists('mvc_theme_bundle_controller_url')) {
    function mvc_theme_bundle_controller_url($bucket, array $assets)
    {
        $bucket = strtolower(trim((string) $bucket));
        if (!preg_match('/^(?:css|headjs|mainjs)(?:-dynamic)?$/', $bucket))
            return '';
        $rows = array();
        $context = '';
        $themeName = '';
        $revParts = array();
        foreach ($assets as $asset) {
            if (!is_array($asset))
                continue;
            $relative = ltrim(str_replace('\\', '/', (string) ($asset['relative'] ?? '')), '/');
            $sourceKind = strtolower((string) ($asset['sourceKind'] ?? $asset['kind'] ?? ''));
            $kind = strtolower((string) ($asset['kind'] ?? ''));
            $label = (string) ($asset['label'] ?? '');
            $token = preg_replace('/[^a-f0-9]/i', '', (string) ($asset['token'] ?? ''));
            $assetContext = strtolower((string) ($asset['context'] ?? 'theme'));
            if ($assetContext !== 'drawers')
                $assetContext = 'theme';
            $assetTheme = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($asset['theme'] ?? ''));
            if ($assetContext === 'drawers')
                $assetTheme = '_drawers';
            if ($relative === '' || $token === '' || ($sourceKind !== 'css' && $sourceKind !== 'js') || ($kind !== 'css' && $kind !== 'js'))
                continue;
            if ($context === '') {
                $context = $assetContext;
                $themeName = $assetTheme;
            }
            if ($assetContext !== $context || $assetTheme !== $themeName)
                continue;
            $styleMeta = isset($asset['styleMeta']) && is_array($asset['styleMeta']) ? $asset['styleMeta'] : array();
            $row = array(
                't' => $token,
                'r' => $relative,
                'l' => $label,
                'k' => $kind,
                's' => $sourceKind,
                'p' => !empty($asset['protected']) ? 1 : 0,
                'v' => !empty($asset['volatile']) ? 1 : 0,
            );
            if ($styleMeta)
                $row['m'] = $styleMeta;
            $rows[] = $row;
            $revKey = strtolower($relative . '|' . $sourceKind);
            if (!isset($revParts[$revKey])) {
                $revParts[$revKey] = mvc_theme_asset_controller_revision($themeName, $relative, $sourceKind, $context);
            }
        }
        if (!$rows)
            return '';
        if ($context === '')
            $context = 'theme';
        if ($themeName === '')
            $themeName = $context === 'drawers' ? '_drawers' : (function_exists('mvc_theme_current_name') ? mvc_theme_current_name() : 'Default');
        $manifest = array('a' => $rows);
        if (mvc_public_shop_static_assets())
            $manifest['loc'] = mvc_theme_runtime_locale_key();
        $encoded = mvc_theme_bundle_manifest_encode($manifest);
        if ($encoded === '')
            return '';
        ksort($revParts, SORT_STRING);
        $locale = function_exists('mvc_theme_runtime_locale_key') ? mvc_theme_runtime_locale_key() : 'default';
        $rev = substr(hash('sha256', $bucket . "\0" . $context . "\0" . $themeName . "\0" . $locale . "\0" . implode('|', $revParts) . "\0" . $encoded), 0, 20);
        $payload = implode("\0", array('bundle-v1647', $bucket, $context, $themeName, $rev, $encoded));
        $sig = substr(hash_hmac('sha256', $payload, mvc_theme_asset_controller_secret()), 0, 40);
        $ext = strpos($bucket, 'css') === 0 ? 'css' : 'js';
        $file = $bucket . '-' . $rev . '.' . $ext;
        return '/Files/Src/MVC/Http/ThemeAsset.php?zonely_bundle=1'
            . '&bucket=' . rawurlencode($bucket)
            . '&context=' . rawurlencode($context)
            . '&theme=' . rawurlencode($themeName)
            . '&manifest=' . rawurlencode($encoded)
            . '&v=' . rawurlencode($rev)
            . '&sig=' . rawurlencode($sig)
            . '&file=' . rawurlencode($file);
    }
}

if (!function_exists('mvc_theme_bundle_controller_maybe_serve')) {
    function mvc_theme_bundle_controller_maybe_serve()
    {
        if (empty($_GET['zonely_bundle']))
            return false;
        $fail = function ($status) {
            if (!headers_sent()) {
                http_response_code((int) $status);
                header('Cache-Control: no-store, max-age=0');
                header('X-Content-Type-Options: nosniff');
            }
            return true;
        };
        $bucket = strtolower(trim((string) ($_GET['bucket'] ?? '')));
        if (!preg_match('/^(?:css|headjs|mainjs)(?:-dynamic)?$/', $bucket))
            return $fail(400);
        $context = strtolower(trim((string) ($_GET['context'] ?? 'theme')));
        if ($context !== 'drawers')
            $context = 'theme';
        $themeName = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($_GET['theme'] ?? ''));
        if ($context === 'drawers')
            $themeName = '_drawers';
        if ($themeName === '')
            return $fail(400);
        $encoded = (string) ($_GET['manifest'] ?? '');
        $rev = preg_replace('/[^a-f0-9]/i', '', (string) ($_GET['v'] ?? ''));
        $sig = preg_replace('/[^a-f0-9]/i', '', (string) ($_GET['sig'] ?? ''));
        $manifest = mvc_theme_bundle_manifest_decode($encoded);
        if (!is_array($manifest) || empty($manifest['a']) || !is_array($manifest['a']) || count($manifest['a']) > 180)
            return $fail(400);
        $bundleLocale = $manifest['loc'] ?? null;
        if ($bundleLocale !== null && (!is_string($bundleLocale) || !preg_match('/^[a-f0-9]{8}$/', $bundleLocale)))
            return $fail(400);

        $revParts = array();
        foreach ($manifest['a'] as $row) {
            if (!is_array($row))
                return $fail(400);
            $relative = ltrim(str_replace('\\', '/', (string) ($row['r'] ?? '')), '/');
            $sourceKind = strtolower((string) ($row['s'] ?? ''));
            $token = preg_replace('/[^a-f0-9]/i', '', (string) ($row['t'] ?? ''));
            if ($relative === '' || $token === '' || ($sourceKind !== 'css' && $sourceKind !== 'js') || strpos($relative, '..') !== false)
                return $fail(400);
            $expectedPrefix = $sourceKind === 'css' ? 'Styles/' : 'Scripts/';
            if (strpos($relative, $expectedPrefix) !== 0)
                return $fail(400);
            $revKey = strtolower($relative . '|' . $sourceKind);
            if (!isset($revParts[$revKey]))
                $revParts[$revKey] = mvc_theme_asset_controller_revision($themeName, $relative, $sourceKind, $context, $bundleLocale);
        }
        ksort($revParts, SORT_STRING);
        $locale = $bundleLocale ?? (function_exists('mvc_theme_runtime_locale_key') ? mvc_theme_runtime_locale_key() : 'default');
        $expectedRev = substr(hash('sha256', $bucket . "\0" . $context . "\0" . $themeName . "\0" . $locale . "\0" . implode('|', $revParts) . "\0" . $encoded), 0, 20);
        $payload = implode("\0", array('bundle-v1647', $bucket, $context, $themeName, $expectedRev, $encoded));
        $expectedSig = substr(hash_hmac('sha256', $payload, mvc_theme_asset_controller_secret()), 0, 40);
        if ($rev !== $expectedRev || $sig === '' || !hash_equals($expectedSig, $sig))
            return $fail(403);

        $hadContext = array_key_exists('__zonely_virtual_asset_context', $GLOBALS);
        $oldContext = $hadContext ? $GLOBALS['__zonely_virtual_asset_context'] : null;
        $hadTheme = array_key_exists('__zonely_virtual_asset_theme', $GLOBALS);
        $oldTheme = $hadTheme ? $GLOBALS['__zonely_virtual_asset_theme'] : null;
        $GLOBALS['__zonely_virtual_asset_context'] = $context;
        $GLOBALS['__zonely_virtual_asset_theme'] = $context === 'theme' ? $themeName : '';
        try {
            if ($context === 'theme') {
                $activeTheme = (string) ($GLOBALS['themeName'] ?? '');
                if (($activeTheme === '' || strcasecmp($activeTheme, 'Drawers') === 0) && function_exists('mvc_active_theme_name'))
                    $activeTheme = (string) mvc_active_theme_name();
                $activeTheme = preg_replace('/[^A-Za-z0-9_-]/', '', $activeTheme);
                if ($activeTheme !== '' && strcasecmp($activeTheme, $themeName) !== 0)
                    return $fail(403);
            }

            $isDynamicBucket = substr($bucket, -8) === '-dynamic';
            $isCssBucket = strpos($bucket, 'css') === 0;
            $anyProtected = false;
            $anyVolatile = $isDynamicBucket;
            foreach ($manifest['a'] as $row) {
                if (!empty($row['p']))
                    $anyProtected = true;
                if (!empty($row['v']))
                    $anyVolatile = true;
            }
            $cacheable = !$anyProtected && !$anyVolatile;
            if ($anyVolatile)
                require_once dirname(__DIR__) . '/Http/runtime.php';
            $etag = '"' . substr(hash('sha256', 'bundle-v1647|' . $bucket . '|' . $context . '|' . $themeName . '|' . $expectedRev . '|' . $encoded), 0, 32) . '"';
            $sendHeaders = function () use ($isCssBucket, $cacheable, $etag, $context) {
                if (headers_sent())
                    return;
                header('Content-Type: ' . ($isCssBucket ? 'text/css' : 'application/javascript') . '; charset=UTF-8');
                header('X-Content-Type-Options: nosniff');
                header('Vary: Accept-Encoding');
                header('ETag: ' . $etag);
                header('X-Zonely-Virtual-Bundle: 1');
                if ($context === 'drawers')
                    header('X-Zonely-Asset-Context: drawers');
                if ($cacheable) {
                    header('Cache-Control: public, max-age=31536000, immutable');
                    header('CDN-Cache-Control: public, max-age=31536000, immutable');
                } else
                    header('Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0');
            };
            if ($cacheable && trim((string) ($_SERVER['HTTP_IF_NONE_MATCH'] ?? '')) === $etag) {
                $sendHeaders();
                http_response_code(304);
                return true;
            }
            $cacheKey = 'zonely:bundle:v1647:' . hash('sha256', $bucket . '|' . $context . '|' . $themeName . '|' . $expectedRev . '|' . $encoded);
            $apcuEnabled = function_exists('apcu_fetch') && filter_var(ini_get('apc.enabled'), FILTER_VALIDATE_BOOLEAN);
            if ($cacheable && $apcuEnabled) {
                $ok = false;
                $cached = apcu_fetch($cacheKey, $ok);
                if ($ok && is_string($cached)) {
                    $sendHeaders();
                    echo $cached;
                    return true;
                }
            }

            $scope = $GLOBALS;
            $chunks = array();
            $cssParts = array();
            foreach ($manifest['a'] as $row) {
                $relative = (string) $row['r'];
                $label = (string) ($row['l'] ?? '');
                $sourceKind = strtolower((string) $row['s']);
                $token = (string) $row['t'];
                $protected = !empty($row['p']);
                $styleMeta = isset($row['m']) && is_array($row['m']) ? $row['m'] : array();
                if ($context === 'drawers') {
                    $protection = array('authorized' => true, 'protectedDelivery' => false, 'encryptionEnabled' => false, 'apply' => false, 'encode' => false, 'methods' => array());
                } else {
                    $protection = mvc_theme_protection_policy($relative, $sourceKind);
                    if (empty($protection['authorized']) && !empty($protection['encryptionEnabled']))
                        return $fail(403);
                }

                if ($bundleLocale !== null) {
                    $raw = $sourceKind === 'js' ? mvc_theme_plain_script_bundle($relative, $label !== '' ? $label : 'default') : mvc_theme_plain_asset_source($relative, 'css');
                    if (!empty($row['p']) || !empty($row['v']) || strpos($raw, '[% server:') !== false || preg_match('/%value:|%[a-z][a-z0-9_]*%/', $raw))
                        return $fail(409);
                }
                if ($sourceKind === 'css') {
                    $source = mvc_theme_plain_style_source($relative, $scope);
                    if (!empty($protection['apply'])) {
                        $source = \Zonely\MVC\Workspace\Services\ThemeProtectionService::transformSource($source, 'css', $protection, $relative, $label !== '' ? $label : 'style');
                    }
                    if ($protected && !empty($protection['encode'])) {
                        $source = \Zonely\MVC\Workspace\Services\ThemeProtectionService::encodedLoader($source, 'css', $protection, $relative, $label !== '' ? $label : 'style', $styleMeta);
                        $chunks[$token] = (string) $source;
                    } elseif ($isCssBucket) {
                        $cssParts[] = trim((string) $source);
                    } else {
                        return $fail(409);
                    }
                    continue;
                }

                if ($isCssBucket)
                    return $fail(409);
                $bundle = $label !== '' ? $label : 'default';
                $source = mvc_theme_plain_script_bundle($relative, $bundle);
                $source = mvc_theme_plain_script_resolve_server_blocks($relative, $source, $scope);
                $source = mvc_theme_plain_asset_replace_values($source, $scope, 'js');
                $source = mvc_theme_plain_asset_translate($source, 'js');
                if (!empty($protection['apply'])) {
                    $source = \Zonely\MVC\Workspace\Services\ThemeProtectionService::transformSource($source, 'js', $protection, $relative, $bundle);
                }
                if ($protected && !empty($protection['apply']) && \Zonely\MVC\Workspace\Services\ThemeProtectionService::shouldEncode('js', $protection)) {
                    $source = \Zonely\MVC\Workspace\Services\ThemeProtectionService::encodedLoader($source, 'js', $protection, $relative, $bundle);
                }
                $chunks[$token] = (string) $source;
            }

            if ($isCssBucket) {
                $out = implode("\n\n", array_filter($cssParts, 'strlen')) . "\n";
            } else {
                $globalName = strpos($bucket, 'headjs') === 0 ? 'ZonelyThemeHeadBundle' : 'ZonelyThemeBundle';
                $json = json_encode($chunks, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
                if (!is_string($json))
                    $json = '{}';
                $out = '(function(w){var N=' . $json . ',B=w.' . $globalName . '||{},C=B.chunks||{};for(var k in N)if(Object.prototype.hasOwnProperty.call(N,k))C[k]=N[k];B.chunks=C;B.run=B.run||function(k){var s=C[k];if(typeof s!=="string")return false;try{(0,eval)(s+"\\n//# sourceURL=zonely-theme-chunk-"+k+".js");return true;}catch(e){if(w.ZonelyDebug===true&&w.console&&console.error)console.error("[' . $globalName . ']",e);throw e;}};w.' . $globalName . '=B;})(window);' . "\n";
            }
            if ($cacheable && $apcuEnabled)
                @apcu_store($cacheKey, $out, 21600);
            $sendHeaders();
            echo $out;
            return true;
        } catch (\Throwable $error) {
            if (defined('ZONELY_DEBUG') && ZONELY_DEBUG)
                @error_log('[Zonely Virtual Bundle] ' . $bucket . ' :: ' . $error->getMessage());
            return $fail(404);
        } finally {
            if ($hadContext)
                $GLOBALS['__zonely_virtual_asset_context'] = $oldContext;
            else
                unset($GLOBALS['__zonely_virtual_asset_context']);
            if ($hadTheme)
                $GLOBALS['__zonely_virtual_asset_theme'] = $oldTheme;
            else
                unset($GLOBALS['__zonely_virtual_asset_theme']);
        }
    }
}

if (!function_exists('mvc_theme_asset_controller_maybe_serve')) {
    function mvc_theme_asset_controller_maybe_serve()
    {
        if (!empty($_GET['zonely_snapshot']))
            return mvc_theme_snapshot_controller_maybe_serve();
        if (!empty($_GET['zonely_bundle']))
            return mvc_theme_bundle_controller_maybe_serve();
        if (empty($_GET['zonely_asset']))
            return false;
        $fail = function ($status) {
            if (!headers_sent()) {
                http_response_code((int) $status);
                header('Cache-Control: no-store, max-age=0');
                header('X-Content-Type-Options: nosniff');
            }
            return true;
        };

        $context = strtolower(trim((string) ($_GET['context'] ?? '')));
        $themeName = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($_GET['theme'] ?? ''));
        if ($context === '' && (strcasecmp($themeName, 'Drawers') === 0 || strcasecmp($themeName, '_drawers') === 0))
            $context = 'drawers';
        if ($context !== 'drawers')
            $context = 'theme';
        if ($context === 'drawers')
            $themeName = '_drawers';

        $kind = strtolower((string) ($_GET['kind'] ?? ''));
        $relative = mvc_theme_asset_base64url_decode((string) ($_GET['path'] ?? ''));
        $label = mvc_theme_asset_base64url_decode((string) ($_GET['label'] ?? ''));
        $protected = !empty($_GET['protected']);
        $metaJson = mvc_theme_asset_base64url_decode((string) ($_GET['meta'] ?? ''));
        $rev = preg_replace('/[^a-f0-9]/i', '', (string) ($_GET['v'] ?? ''));
        $sig = preg_replace('/[^a-f0-9]/i', '', (string) ($_GET['sig'] ?? ''));
        if (($kind !== 'css' && $kind !== 'js') || $themeName === '' || $relative === '' || strpos($relative, '..') !== false)
            return $fail(400);
        $expectedPrefix = $kind === 'css' ? 'Styles/' : 'Scripts/';
        if (strpos($relative, $expectedPrefix) !== 0)
            return $fail(400);

        $styleMeta = array();
        if ($metaJson !== '') {
            $decodedMeta = json_decode($metaJson, true);
            if (is_array($decodedMeta))
                $styleMeta = $decodedMeta;
        }

        $hadContext = array_key_exists('__zonely_virtual_asset_context', $GLOBALS);
        $oldContext = $hadContext ? $GLOBALS['__zonely_virtual_asset_context'] : null;
        $hadTheme = array_key_exists('__zonely_virtual_asset_theme', $GLOBALS);
        $oldTheme = $hadTheme ? $GLOBALS['__zonely_virtual_asset_theme'] : null;
        $GLOBALS['__zonely_virtual_asset_context'] = $context;
        $GLOBALS['__zonely_virtual_asset_theme'] = $context === 'theme' ? $themeName : '';

        try {
            $expectedRev = mvc_theme_asset_controller_revision($themeName, $relative, $kind, $context);
            $payload = implode("\0", array($context, $themeName, $relative, $kind, $label, $protected ? '1' : '0', $metaJson, $expectedRev));
            $expectedSig = substr(hash_hmac('sha256', $payload, mvc_theme_asset_controller_secret()), 0, 40);
            if ($rev !== $expectedRev || $sig === '' || !hash_equals($expectedSig, $sig))
                return $fail(403);

            if ($context === 'theme') {
                $activeTheme = (string) ($GLOBALS['themeName'] ?? '');
                if (($activeTheme === '' || strcasecmp($activeTheme, 'Drawers') === 0) && function_exists('mvc_active_theme_name'))
                    $activeTheme = (string) mvc_active_theme_name();
                $activeTheme = preg_replace('/[^A-Za-z0-9_-]/', '', $activeTheme);
                if ($activeTheme !== '' && strcasecmp($activeTheme, $themeName) !== 0)
                    return $fail(403);
            }

            try {
                if (mvc_theme_asset_request_volatile($relative, $kind, $label)) {
                    require_once dirname(__DIR__) . '/Http/runtime.php';
                }
                $scope = $GLOBALS;
                if ($context === 'drawers') {
                    $protection = array(
                        'authorized' => true,
                        'protectedDelivery' => false,
                        'encryptionEnabled' => false,
                        'apply' => false,
                        'encode' => false,
                        'methods' => array(),
                    );
                } else {
                    $protection = mvc_theme_protection_policy($relative, $kind);
                    if (empty($protection['authorized']) && !empty($protection['encryptionEnabled']))
                        return $fail(403);
                }

                $volatile = function_exists('mvc_theme_asset_request_volatile') ? mvc_theme_asset_request_volatile($relative, $kind, $label) : false;
                $isProtected = $context === 'theme' && ($protected || !empty($protection['encode']) || !empty($protection['apply']));
                $cacheable = !$volatile && !($kind === 'js' && $isProtected);
                $outKind = ($kind === 'css' && $protected && !empty($protection['encode'])) ? 'js' : $kind;
                $cacheIdentity = $context . "\0" . $themeName . "\0" . $relative . "\0" . $kind . "\0" . $label . "\0" . $expectedRev;
                if ($isProtected) {
                    $cacheIdentity .= "\0protected\0" . (string) ($protection['domain'] ?? '')
                        . "\0" . (string) ($protection['licenseId'] ?? '')
                        . "\0" . (string) ($protection['fingerprint'] ?? '')
                        . "\0" . implode(',', (array) ($protection['methods'] ?? array()))
                        . "\0" . $metaJson;
                }
                $cacheKey = 'zonely:themeasset:v1645:' . hash('sha256', $cacheIdentity);
                $etag = $cacheable ? '"' . substr(hash('sha256', 'asset-etag-v1645|' . $cacheIdentity), 0, 32) . '"' : '';
                $sendHeaders = function ($etagValue) use ($outKind, $isProtected, $volatile, $context) {
                    if (headers_sent())
                        return;
                    header('Content-Type: ' . ($outKind === 'css' ? 'text/css' : 'application/javascript') . '; charset=UTF-8');
                    header('X-Content-Type-Options: nosniff');
                    header('Vary: Accept-Encoding');
                    if ($etagValue !== '')
                        header('ETag: ' . $etagValue);
                    if ($isProtected)
                        header('X-Zonely-Protected-Asset: 1');
                    if ($context === 'drawers')
                        header('X-Zonely-Asset-Context: drawers');
                    if ($volatile)
                        header('Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0');
                    elseif ($isProtected && $outKind === 'js')
                        header('Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0');
                    elseif ($isProtected)
                        header('Cache-Control: private, no-cache, must-revalidate, max-age=0');
                    else {
                        header('Cache-Control: public, max-age=31536000, immutable');
                        header('CDN-Cache-Control: public, max-age=31536000, immutable');
                    }
                };

                if ($cacheable && trim((string) ($_SERVER['HTTP_IF_NONE_MATCH'] ?? '')) === $etag) {
                    $sendHeaders($etag);
                    if (!headers_sent())
                        http_response_code(304);
                    else
                        @http_response_code(304);
                    return true;
                }

                if ($cacheable && function_exists('apcu_fetch') && filter_var(ini_get('apc.enabled'), FILTER_VALIDATE_BOOLEAN)) {
                    $ok = false;
                    $cached = apcu_fetch($cacheKey, $ok);
                    if ($ok && is_string($cached)) {
                        $sendHeaders($etag);
                        echo $cached;
                        return true;
                    }
                }

                if ($kind === 'css') {
                    $source = mvc_theme_plain_style_source($relative, $scope);
                    if (!empty($protection['apply'])) {
                        $source = \Zonely\MVC\Workspace\Services\ThemeProtectionService::transformSource($source, 'css', $protection, $relative, $label !== '' ? $label : 'style');
                    }
                    if ($protected && !empty($protection['encode'])) {
                        $source = \Zonely\MVC\Workspace\Services\ThemeProtectionService::encodedLoader($source, 'css', $protection, $relative, $label !== '' ? $label : 'style', $styleMeta);
                    }
                } else {
                    $bundle = $label !== '' ? $label : 'default';
                    $source = mvc_theme_plain_script_bundle($relative, $bundle);
                    $source = mvc_theme_plain_script_resolve_server_blocks($relative, $source, $scope);
                    $source = mvc_theme_plain_asset_replace_values($source, $scope, 'js');
                    $source = mvc_theme_plain_asset_translate($source, 'js');
                    if (!empty($protection['apply'])) {
                        $source = \Zonely\MVC\Workspace\Services\ThemeProtectionService::transformSource($source, 'js', $protection, $relative, $bundle);
                    }
                    if ($protected && !empty($protection['apply']) && \Zonely\MVC\Workspace\Services\ThemeProtectionService::shouldEncode('js', $protection)) {
                        $source = \Zonely\MVC\Workspace\Services\ThemeProtectionService::encodedLoader($source, 'js', $protection, $relative, $bundle);
                    }
                }

                $source = (string) $source;
                if (!$cacheable)
                    $etag = '"' . substr(hash('sha256', $source), 0, 32) . '"';
                if ($cacheable && function_exists('apcu_store') && filter_var(ini_get('apc.enabled'), FILTER_VALIDATE_BOOLEAN)) {
                    @apcu_store($cacheKey, $source, $isProtected ? 300 : 21600);
                }
                $sendHeaders($etag);
                echo $source;
                return true;
            } catch (\Throwable $error) {
                if (defined('ZONELY_DEBUG') && ZONELY_DEBUG)
                    @error_log('[Zonely Virtual Asset] ' . $context . ' :: ' . $relative . ' :: ' . $error->getMessage());
                return $fail(404);
            }
        } finally {
            if ($hadContext)
                $GLOBALS['__zonely_virtual_asset_context'] = $oldContext;
            else
                unset($GLOBALS['__zonely_virtual_asset_context']);
            if ($hadTheme)
                $GLOBALS['__zonely_virtual_asset_theme'] = $oldTheme;
            else
                unset($GLOBALS['__zonely_virtual_asset_theme']);
        }
    }
}

if (!function_exists('mvc_theme_current_name')) {
    function mvc_theme_current_name()
    {
        $root = rtrim(str_replace('\\', '/', (string) mvc_tpl_current_theme_root()), '/');
        $name = '';
        if (function_exists('mvc_theme_locator')) {
            try {
                $name = (string) mvc_theme_locator()->themeNameFromRoot($root);
            } catch (\Throwable $ignore) {
            }
        }
        if ($name === '' && isset($GLOBALS['themeName']))
            $name = (string) $GLOBALS['themeName'];
        if ($name === '' && function_exists('mvc_active_theme_name'))
            $name = (string) mvc_active_theme_name();
        return preg_replace('/[^A-Za-z0-9_-]/', '', $name);
    }
}

if (!function_exists('mvc_theme_asset_payload_at_root')) {
    function mvc_theme_asset_payload_at_root($root, $relative, $kind)
    {
        $root = rtrim((string) $root, '/\\');
        $relative = ltrim(str_replace('\\', '/', (string) $relative), '/');
        $kind = strtolower((string) $kind);
        $prefix = $kind === 'js' ? 'Scripts/' : ($kind === 'css' ? 'Styles/' : '');
        if ($root === '' || $prefix === '' || strpos($relative, $prefix) !== 0)
            return null;
        $exact = $root . '/' . $relative;
        if (is_file($exact)) {
            $payload = @file_get_contents($exact);
            if ($payload !== false)
                return (string) $payload;
        }
        return mvc_unified_asset_extract($root . '/' . $prefix . 'theme.php', $relative);
    }
}

if (!function_exists('mvc_theme_asset_is_creator_owned')) {
    function mvc_theme_asset_is_creator_owned($relative, $kind)
    {
        $relative = ltrim(str_replace('\\', '/', (string) $relative), '/');
        $kind = strtolower((string) $kind);
        if ($relative === '' || ($kind !== 'css' && $kind !== 'js'))
            return false;

        $forcedTheme = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($GLOBALS['__zonely_virtual_asset_theme'] ?? ''));
        $themeName = $forcedTheme !== '' ? $forcedTheme : (function_exists('mvc_theme_current_name') ? (string) mvc_theme_current_name() : '');
        $themeName = preg_replace('/[^A-Za-z0-9_-]/', '', $themeName);

        $root = rtrim(str_replace('\\', '/', (string) mvc_tpl_current_theme_root()), '/');
        if ($root === '' && $themeName !== '' && function_exists('mvc_theme_source_root')) {
            try {
                $root = rtrim(str_replace('\\', '/', (string) mvc_theme_source_root($themeName)), '/');
            } catch (\Throwable $ignore) {
                $root = '';
            }
        }

        $roots = array();
        if ($themeName !== '' && function_exists('mvc_theme_read_roots')) {
            try {
                $roots = (array) mvc_theme_read_roots($themeName);
            } catch (\Throwable $ignore) {
                $roots = array();
            }
        }
        if ($root !== '')
            $roots[] = $root;
        $roots = array_values(array_unique(array_filter(array_map(function ($v) {
            return rtrim(str_replace('\\', '/', (string) $v), '/');
        }, $roots))));

        $current = null;
        $assetRoot = '';
        foreach (array_reverse($roots) as $candidate) {
            $payload = mvc_theme_asset_payload_at_root($candidate, $relative, $kind);
            if ($payload === null)
                continue;
            $current = (string) $payload;
            $assetRoot = $candidate;
            break;
        }
        if ($current === null)
            return false;

        $manifest = array();
        foreach (array($root, $assetRoot) as $manifestRoot) {
            if ($manifestRoot === '' || !is_file($manifestRoot . '/theme.json'))
                continue;
            $decoded = json_decode((string) @file_get_contents($manifestRoot . '/theme.json'), true);
            if (is_array($decoded) && $decoded) {
                $manifest = $decoded;
                if (!empty($manifest['starterTheme']) || !empty($manifest['baseTheme']))
                    break;
            }
        }
        if (!$manifest && $themeName !== '' && function_exists('mvc_theme_locator')) {
            try {
                $manifest = (array) mvc_theme_locator()->manifest($themeName);
            } catch (\Throwable $ignore) {
                $manifest = array();
            }
        }
        if (!$manifest)
            return false;

        $source = strtolower(trim((string) ($manifest['source'] ?? '')));
        $owner = trim((string) ($manifest['ownerDomain'] ?? $manifest['domain'] ?? ''));
        if ($owner === '' && !in_array($source, array('created', 'zip', 'domain', 'custom', 'shared', 'managed'), true))
            return false;

        $starter = preg_replace('/[^A-Za-z0-9_-]/', '', (string) ($manifest['starterTheme'] ?? $manifest['baseTheme'] ?? ''));
        if ($starter === '')
            return true;
        $starterRoots = function_exists('mvc_theme_read_roots') ? (array) mvc_theme_read_roots($starter) : array();
        foreach (array_reverse($starterRoots) as $starterRoot) {
            if ($assetRoot !== '' && strcasecmp(rtrim((string) $starterRoot, '/\\'), $assetRoot) === 0)
                continue;
            $base = mvc_theme_asset_payload_at_root($starterRoot, $relative, $kind);
            if ($base === null)
                continue;
            $a = trim(str_replace(array("\r\n", "\r"), "\n", (string) $current));
            $b = trim(str_replace(array("\r\n", "\r"), "\n", (string) $base));
            return !hash_equals(hash('sha256', $b), hash('sha256', $a));
        }
        return true;
    }
}

if (!function_exists('mvc_theme_protection_policy')) {
    function mvc_theme_protection_policy($relative = '', $kind = '')
    {
        $assetContextRoot = rtrim(str_replace('\\', '/', (string) mvc_tpl_current_theme_root()), '/');
        if (preg_match('~/Admin(?:/|$)~i', $assetContextRoot) ||
                (function_exists('mvc_theme_asset_controller_context') && mvc_theme_asset_controller_context() === 'drawers')) {
            return array(
                'authorized' => true,
                'protectedDelivery' => false,
                'encryptionEnabled' => false,
                'methods' => array(),
                'creatorAsset' => false,
                'scope' => 'creator',
                'apply' => false,
                'encode' => false,
            );
        }
        static $cache = array();
        $theme = mvc_theme_current_name();
        $domain = function_exists('mvc_request_domain') ? mvc_request_domain() : '';
        $key = strtolower($theme . '|' . $domain);
        if (!isset($cache[$key])) {
            if ($theme === '' || !class_exists('Zonely\\MVC\\Workspace\\Services\\ThemeProtectionService')) {
                $cache[$key] = array('authorized' => true, 'protectedDelivery' => false, 'encryptionEnabled' => false, 'methods' => array());
            } else {
                $cache[$key] = \Zonely\MVC\Workspace\Services\ThemeProtectionService::runtimePolicy($theme, $domain);
            }
        }
        $policy = $cache[$key];
        $policy['creatorAsset'] = ($relative !== '' && $kind !== '') ? mvc_theme_asset_is_creator_owned($relative, $kind) : false;
        $scope = strtolower((string) ($policy['scope'] ?? 'creator'));
        $protectable = !($kind === 'js' && strcasecmp(ltrim(str_replace('\\', '/', (string) $relative), '/'), 'Scripts/runtime-client.php') === 0);
        $policy['apply'] = !empty($policy['protectedDelivery']) &&
            $protectable &&
            ($scope === 'theme' || !empty($policy['creatorAsset']));
        $policy['encode'] = $kind === 'css' &&
            $protectable &&
            !empty($policy['apply']) &&
            !empty($policy['encryptionEnabled']) &&
            class_exists('Zonely\MVC\Workspace\Services\ThemeProtectionService') &&
            \Zonely\MVC\Workspace\Services\ThemeProtectionService::shouldEncode('css', $policy);
        return $policy;
    }
}

if (!function_exists('mvc_theme_publish_protected_loader')) {
    function mvc_theme_publish_protected_loader($relative, $kind, $content, $label, array $policy, array $styleMeta = array())
    {
        if (!empty($GLOBALS['__zonely_theme_request_bundle_capture'])) {
            $volatile = function_exists('mvc_theme_asset_request_volatile') ? mvc_theme_asset_request_volatile($relative, $kind, $label) : false;
            return mvc_theme_request_asset_register($relative, 'js', '', $label, $volatile, array(
                'protected' => true,
                'sourceKind' => $kind,
                'styleMeta' => $styleMeta,
            ));
        }
        return mvc_theme_asset_controller_url($relative, $kind, $label, true, $styleMeta);
    }
}

if (!function_exists('mvc_admin_runtime_namespace')) {
    function mvc_admin_runtime_namespace()
    {
        return 'admin';
    }
}

if (!function_exists('mvc_admin_runtime_url')) {
    function mvc_admin_runtime_url()
    {
        return '/Files/Assets/runtime/' . mvc_admin_runtime_namespace();
    }
}

if (!function_exists('mvc_admin_runtime_root')) {
    function mvc_admin_runtime_root()
    {
        $siteRoot = rtrim(str_replace('\\', '/', (string) (defined('__ROOT__') ? __ROOT__ : dirname(__DIR__, 4))), '/');
        if ($siteRoot === '')
            throw new RuntimeException('Admin runtime root could not be resolved.');
        return $siteRoot . mvc_admin_runtime_url();
    }
}

if (!function_exists('mvc_admin_runtime_cleanup_domain_namespaces')) {
    function mvc_admin_runtime_cleanup_domain_namespaces()
    {
        static $done = false;
        if ($done)
            return;
        $done = true;
        $root = mvc_admin_runtime_root();
        if (!is_dir($root))
            return;
        foreach ((array) @scandir($root) as $entry) {
            if ($entry === '.' || $entry === '..' || $entry === '.htaccess' || $entry === 'css' || $entry === 'js')
                continue;
            $path = $root . '/' . $entry;
            if (!is_dir($path) || is_link($path))
                continue;
            if (preg_match('/^.+-[a-f0-9]{10}$/i', $entry)) {
                mvc_runtime_cache_remove_tree($path);
            }
        }
    }
}

if (!function_exists('mvc_admin_runtime_retire')) {
    function mvc_admin_runtime_retire()
    {
        static $done = false;
        if ($done)
            return;
        $done = true;
        $root = mvc_admin_runtime_root();
        if (is_dir($root) && function_exists('mvc_runtime_cache_remove_tree')) {
            mvc_runtime_cache_remove_tree($root);
        }
    }
}

if (!function_exists('mvc_admin_runtime_prepare')) {
    function mvc_admin_runtime_prepare($dir)
    {
        $dir = rtrim((string) $dir, '/\\');
        if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new RuntimeException('Admin runtime directory could not be created.');
        }

        $root = mvc_admin_runtime_root();
        if (!is_dir($root) && !@mkdir($root, 0775, true) && !is_dir($root)) {
            throw new RuntimeException('Admin runtime root could not be created.');
        }
        mvc_admin_runtime_cleanup_domain_namespaces();

        $htaccess = $root . '/.htaccess';
        if (!is_file($htaccess)) {
            $rules = "Options -Indexes\n"
                . "<IfModule mod_headers.c>\n"
                . "  <FilesMatch \"\\.(?:css|js)$\">\n"
                . "    Header set Cache-Control \"public, max-age=31536000, immutable\"\n"
                . "  </FilesMatch>\n"
                . "</IfModule>\n";
            @file_put_contents($htaccess, $rules, LOCK_EX);
        }
    }
}

if (!function_exists('mvc_admin_runtime_prune')) {
    function mvc_admin_runtime_prune($dir, $keepFile = '')
    {
        static $done = array();
        $key = strtolower(str_replace('\\', '/', (string) $dir));
        if (isset($done[$key]))
            return;
        $done[$key] = true;
        if (!is_dir($dir))
            return;

        $now = time();
        $files = (array) @glob(rtrim((string) $dir, '/\\') . '/*.{css,js}', GLOB_BRACE);
        if (count($files) < 160)
            return;

        usort($files, function ($a, $b) {
            return (int) @filemtime($a) <=> (int) @filemtime($b);
        });
        $removeBudget = max(0, count($files) - 128);
        foreach ($files as $file) {
            if ($removeBudget <= 0)
                break;
            if (!is_file($file) || $file === $keepFile)
                continue;
            $age = $now - (int) @filemtime($file);
            if ($age < 7 * 86400)
                continue;
            @unlink($file);
            $removeBudget--;
        }
    }
}

if (!function_exists('mvc_admin_publish_plain_asset')) {
    function mvc_admin_publish_plain_asset($relative, $kind, $content, $label = '')
    {
        $kind = strtolower((string) $kind);
        if ($kind !== 'js' && $kind !== 'css')
            throw new RuntimeException('Invalid admin asset kind.');
        $content = mvc_strip_browser_asset_comments((string) $content, $kind);
        $hash = mvc_theme_asset_hash($content);
        $stem = preg_replace('/\\.php$/i', '', ltrim(str_replace('\\', '/', (string) $relative), '/'));
        if ($label !== '')
            $stem .= '-' . $label;
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9._-]+/', '-', $stem), '-'));
        if ($slug === '')
            $slug = 'admin-' . $kind;
        if (strlen($slug) > 120)
            $slug = substr($slug, 0, 120);

        $fileName = $slug . '-' . $hash . '.' . $kind;
        $dir = mvc_admin_runtime_root() . '/' . $kind;
        mvc_admin_runtime_prepare($dir);
        $file = $dir . '/' . $fileName;

        if (!is_file($file)) {
            $tmp = $file . '.tmp-' . getmypid() . '-' . bin2hex(random_bytes(3));
            if (@file_put_contents($tmp, $content, LOCK_EX) === false) {
                throw new RuntimeException('Admin runtime asset payload could not be written.');
            }
            @chmod($tmp, 0664);
            if (!@rename($tmp, $file)) {
                @unlink($tmp);
                if (!is_file($file))
                    throw new RuntimeException('Admin runtime asset payload could not be published.');
            }
        }

        mvc_admin_runtime_prune($dir, $file);
        return mvc_admin_runtime_url() . '/' . rawurlencode($kind) . '/' . rawurlencode($fileName);
    }
}

if (!function_exists('mvc_theme_publish_plain_asset')) {
    function mvc_theme_publish_plain_asset($relative, $kind, $content, $label = '', $requestVolatile = null)
    {
        $kind = strtolower((string) $kind);
        if ($kind !== 'js' && $kind !== 'css')
            throw new RuntimeException('Invalid theme asset kind.');
        $currentRoot = rtrim(str_replace('\\', '/', (string) mvc_tpl_current_theme_root()), '/');
        if ($currentRoot !== '' && preg_match('~/Admin(?:/|$)~', $currentRoot)) {
            return mvc_admin_publish_plain_asset($relative, $kind, mvc_strip_browser_asset_comments((string) $content, $kind), $label);
        }
        if (!empty($GLOBALS['__zonely_theme_request_bundle_capture'])) {
            $volatile = $requestVolatile === null
                ? (function_exists('mvc_theme_asset_request_volatile') ? mvc_theme_asset_request_volatile($relative, $kind, $label) : false)
                : (bool) $requestVolatile;
            return mvc_theme_request_asset_register($relative, $kind, '', $label, $volatile, array('sourceKind' => $kind));
        }
        return mvc_theme_asset_controller_url($relative, $kind, $label, false);
    }
}

if (!function_exists('mvc_theme_plain_script_resolve_server_blocks')) {
    function mvc_theme_plain_script_resolve_server_blocks($relative, $source, array $scope)
    {
        static $map = null;
        if ($map === null) {
            $mapFile = dirname(__DIR__) . '/Config/script-sources.php';
            $map = is_file($mapFile) ? (array) require $mapFile : array();
        }
        $relative = (string) $relative;
        if (strpos((string) $source, '[% server:') === false || empty($map[$relative])) {
            return (string) $source;
        }
        $sourceFile = dirname(__DIR__) . '/' . ltrim((string) $map[$relative], '/');
        if (!is_file($sourceFile))
            throw new RuntimeException('MVC script backend source not found: ' . $relative);
        $blocks = (array) require $sourceFile;
        $compiler = new \Zonely\MVC\TemplateRuntime\Compiler();
        $compiled = $compiler->compile((string) $source, $blocks, false);
        extract($scope, EXTR_SKIP);
        ob_start();
        try {
            eval('?>' . $compiled);
            return (string) ob_get_clean();
        } catch (\Throwable $error) {
            ob_end_clean();
            throw $error;
        }
    }
}

if (!function_exists('mvc_theme_asset_mode')) {
    function mvc_theme_asset_mode()
    {
        $root = rtrim(str_replace('\\', '/', (string) mvc_tpl_current_theme_root()), '/');
        if ($root !== '' && preg_match('~/Admin(?:/|$)~', $root))
            return 'admin-static';

        $themeName = '';
        if (function_exists('mvc_theme_locator')) {
            try {
                $themeName = (string) mvc_theme_locator()->themeNameFromRoot($root);
            } catch (\Throwable $ignore) {
            }
        }
        if ($themeName === '' || strcasecmp($themeName, 'Drawers') === 0) {
            $themeName = isset($GLOBALS['themeName']) ? (string) $GLOBALS['themeName'] : '';
        }
        if ($themeName === '' && function_exists('mvc_active_theme_name')) {
            try {
                $themeName = (string) mvc_active_theme_name();
            } catch (\Throwable $ignore) {
            }
        }

        $mode = '';
        if ($themeName !== '' && function_exists('mvc_theme_locator')) {
            try {
                $manifest = (array) mvc_theme_locator()->manifest($themeName);
                $mode = strtolower(trim((string) ($manifest['assetMode'] ?? '')));
            } catch (\Throwable $ignore) {
            }
        }

        return $mode === 'inline' ? 'inline' : 'php-static';
    }
}

if (!function_exists('mvc_render_session_read_only')) {
    function mvc_render_session_read_only($scope, $closedId = null)
    {
        static $snapshots = array();
        if (!in_array($scope, ['site', 'admin'], true))
            return false;
        if ($closedId !== null)
            $snapshots[$scope] = (string) $closedId;
        return isset($snapshots[$scope]) && session_status() === PHP_SESSION_NONE && session_id() === $snapshots[$scope];
    }
}

if (!function_exists('mvc_public_render_session_read_only')) {
    function mvc_public_render_session_read_only($closedId = null)
    {
        return mvc_render_session_read_only('site', $closedId);
    }
}

if (!function_exists('mvc_admin_render_session_read_only')) {
    function mvc_admin_render_session_read_only($closedId = null)
    {
        return mvc_render_session_read_only('admin', $closedId);
    }
}

if (!function_exists('mvc_public_render_session_routes')) {
    function mvc_public_render_session_routes()
    {
        return ['main.home', 'main.shop', 'main.broadcasts.list', 'main.broadcasts.view', 'main.faqs', 'main.staffs', 'main.status', 'main.videos', 'main.page.terms', 'main.page.error', 'main.maintenance', 'main.consultations', 'main.appeals.list', 'main.auctions', 'main.crates', 'main.creatorcenter', 'main.credits', 'main.esports', 'main.games', 'main.forks', 'main.punishments', 'main.seasons', 'main.season-pass', 'main.suggestions', 'main.user', 'main.votepage', 'main.web-join', 'main.special.pages', 'profiles.home', 'profiles.myproducts', 'profiles.mycosmetics', 'profiles.logs', 'profiles.update', 'profiles.social', 'profiles.password-change', 'profiles.credit-give', 'profiles.goldbanks', 'profiles.livesupports', 'profiles.appeals', 'profiles.redemptions', 'profiles.advertising'];
    }
}

if (!function_exists('mvc_admin_render_session_release')) {
    function mvc_admin_render_session_release($route, $verifiedAccountId = 0)
    {
        if (mvc_admin_render_session_read_only())
            return true;
        if (session_status() !== PHP_SESSION_ACTIVE ||
            ($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' ||
            ($_GET['main'] ?? '') !== 'Handlers' ||
            ($_GET['container'] ?? '') !== 'AdminHandlers' ||
            (int) $verifiedAccountId <= 0 ||
            (int) ($GLOBALS['getAccount']['id'] ?? 0) !== (int) $verifiedAccountId ||
            empty($_SESSION['login']))
            return false;
        if ($route === 'graphics-api') {
            if (empty($_GET['zonely_graphics_api']) || !in_array((string) ($_GET['action'] ?? 'summary'), ['summary', 'chart', 'trend', 'auth-summary', 'auth-trend', 'support-summary', 'support-trend', 'top-users', 'products', 'pie', 'product-sales', 'credit-leaders', 'users', 'supports', 'supports-premium', 'orders'], true))
                return false;
        } else {
            $route = function_exists('zonely_admin_canonical_route') ? zonely_admin_canonical_route($route) : preg_replace('/^main\./', '', (string) $route);
            if (!in_array($route, ['graphics', 'statistics', 'logs', 'traffic', 'users', 'orders'], true) || !defined('__ROOT__'))
                return false;
            $core = rtrim(str_replace('\\', '/', (string) __ROOT__), '/') . '/Files/Src/Admin';
            $files = ['Pages/main.' . $route . '.php', 'Navigations/head.php', 'Navigations/header.php', 'Navigations/header.loader.php', 'Navigations/sidebar.php', 'Navigations/endbar.php', 'Navigations/footer.php', 'Navigations/scripts.php'];
            foreach ($files as $relative) {
                $file = $core . '/' . $relative;
                if (!is_file($file))
                    return false;
                if (function_exists('mvc_domain_template_override_path') && str_replace('\\', '/', (string) mvc_domain_template_override_path($file)) !== $file)
                    return false;
            }
        }
        $id = session_id();
        if ($id === '' || !session_write_close())
            return false;
        return mvc_admin_render_session_read_only($id);
    }
}

if (!function_exists('mvc_public_render_session_release')) {
    function mvc_public_render_session_release()
    {
        if (mvc_public_render_session_read_only())
            return true;
        if (session_status() !== PHP_SESSION_ACTIVE ||
            ($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' ||
            ($_GET['main'] ?? '') !== 'Handlers' ||
            ($_GET['container'] ?? '') !== 'MainHandlers' ||
            !in_array((string) ($_GET['route'] ?? ''), mvc_public_render_session_routes(), true) ||
            empty($GLOBALS['__zonely_theme_request_bundle_capture']))
            return false;

        $path = (string) (parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH) ?? '');
        if ($path === '' || $path[0] !== '/' || preg_match('~^/(?:admin|Files)(?:/|$)~i', $path))
            return false;
        if (strpos((string) ($_GET['route'] ?? ''), 'profiles.') === 0 && (int) ($GLOBALS['getAccount']['id'] ?? 0) <= 0)
            return false;
        $addons = $GLOBALS['getSettings']['addons'] ?? $GLOBALS['addons'] ?? array();
        if (is_string($addons))
            $addons = json_decode($addons, true);
        if ((int) ($GLOBALS['getAccount']['id'] ?? 0) > 0 &&
            empty($_SESSION['linked_accounts_csrf']) &&
            in_array(is_array($addons) ? ($addons['discordesle'] ?? 0) : 0, [true, 1, '1', 'true', 'on'], true))
            return false;
        $core = rtrim(str_replace('\\', '/', (string) mvc_core_themes_root()), '/');
        $current = rtrim(str_replace('\\', '/', (string) mvc_tpl_current_theme_root()), '/');
        $allowed = array();
        foreach (['Default', 'Norix', 'Velux', 'Brivn', 'Ovrix'] as $theme)
            $allowed[] = $core . '/' . $theme;
        if ($core === '' || !in_array($current, $allowed, true))
            return false;
        $roots = mvc_theme_read_roots(basename($current));
        if (!$roots)
            return false;
        foreach ($roots as $readRoot) {
            if (!in_array(rtrim(str_replace('\\', '/', (string) $readRoot), '/'), $allowed, true))
                return false;
        }

        $id = session_id();
        if ($id === '' || !session_write_close())
            return false;
        return mvc_public_render_session_read_only($id);
    }
}

if (!function_exists('mvc_public_shop_ordered_css')) {
    function mvc_public_shop_ordered_css($html)
    {
        $headEnd = stripos($html, '</head>');
        if ($headEnd === false)
            return $html;
        $head = substr($html, 0, $headEnd);
        $body = substr($html, $headEnd);
        $bodyScripts = array();
        $body = zonely_mvc_protect_script_blocks($body, $bodyScripts);
        $styles = array();
        $body = preg_replace_callback('~<style\b[^>]*>[\s\S]*?</style\s*>|<link\b[^>]*>~i', function ($match) use (&$styles) {
            $tag = $match[0];
            $managedInline = preg_match('~^<style\b[^>]*\bdata-zonely-theme-inline\s*=\s*(["\']?)1\1(?:\s|>)~i', $tag);
            $managedLink = stripos($tag, '<link') === 0 && preg_match('~\bhref\s*=\s*(["\'])(/__zonely-theme-asset/css/[a-f0-9]{32})\1~i', $tag);
            if (!$managedInline && !$managedLink)
                return $tag;
            $styles[] = $tag;
            return '';
        }, $body);
        if (!is_string($body))
            throw new RuntimeException('Shop stylesheet ordering failed.');
        $html = $head . implode("\n", $styles) . "\n" . zonely_mvc_restore_script_blocks($body, $bodyScripts);
        $scripts = array();
        $html = zonely_mvc_protect_script_blocks($html, $scripts);
        $index = 0;
        $html = preg_replace_callback('~(?:<link\b(?=[^>]*\bhref\s*=\s*["\']/__zonely-theme-asset/css/[a-f0-9]{32}["\'])[^>]*>[ \t\r\n]*)+~i', function ($run) use (&$index) {
            preg_match_all('~<link\b[^>]*>~i', $run[0], $tags);
            $assets = array();
            $special = false;
            foreach ($tags[0] as $tag) {
                preg_match('~\bhref\s*=\s*(["\'])(/__zonely-theme-asset/css/[a-f0-9]{32})\1~i', $tag, $href);
                $asset = zonely_mvc_theme_marker_asset($href[2] ?? '', 'css');
                if (!$asset)
                    throw new RuntimeException('Shop stylesheet descriptor missing.');
                $assets[] = $asset;
                if (preg_match('~\b(?:media|title|disabled|integrity|crossorigin|onload)\b~i', $tag))
                    $special = true;
            }
            if ($special) {
                $output = '';
                foreach ($tags[0] as $i => $tag) {
                    $url = mvc_theme_bundle_controller_url('css', array($assets[$i]));
                    $output .= preg_replace('~/__zonely-theme-asset/css/[a-f0-9]{32}~i', mvc_e($url), $tag) . "\n";
                }
                return $output;
            }
            $url = mvc_theme_bundle_controller_url('css', $assets);
            if ($url === '')
                throw new RuntimeException('Shop stylesheet bundle missing.');
            $owner = zonely_mvc_theme_assets_owner($assets);
            return '<link rel="stylesheet" id="zonely-shop-css-' . (++$index) . '" href="' . mvc_e($url) . '" data-zonely-theme-main-style="1" data-zonely-theme-style="1" data-zonely-page-style="1" data-zonely-theme-owner="' . mvc_e($owner) . '">' . "\n";
        }, $html);
        if (!is_string($html))
            throw new RuntimeException('Shop stylesheet bundling failed.');
        return zonely_mvc_restore_script_blocks($html, $scripts);
    }
}

if (!function_exists('mvc_public_shop_static_assets')) {
    function mvc_public_shop_static_assets()
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' ||
            ($_GET['main'] ?? '') !== 'Handlers' ||
            ($_GET['container'] ?? '') !== 'MainHandlers' ||
            ($_GET['route'] ?? '') !== 'main.shop' ||
            empty($GLOBALS['__zonely_theme_request_bundle_capture']))
            return false;
        $path = (string) (parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH) ?? '');
        if (!preg_match('~^/(?:default/|norix/|velux/|brivn/|ovrix/)?shop(?:/[a-z0-9_-]+)?/?$~i', $path))
            return false;
        $core = rtrim(str_replace('\\', '/', (string) mvc_core_themes_root()), '/');
        $current = rtrim(str_replace('\\', '/', (string) mvc_tpl_current_theme_root()), '/');
        if ($current === '') {
            $theme = (string) ($GLOBALS['themeName'] ?? '');
            if (in_array($theme, ['Default', 'Norix', 'Velux', 'Brivn', 'Ovrix'], true))
                $current = $core . '/' . $theme;
        }
        $allowed = array();
        foreach (['Default', 'Norix', 'Velux', 'Brivn', 'Ovrix'] as $theme)
            $allowed[] = $core . '/' . $theme;
        if ($core === '' || !in_array($current, $allowed, true))
            return false;
        static $decisions = array();
        $key = $core . "\0" . $current . "\0" . (string) ($_SERVER['HTTP_HOST'] ?? '') . "\0" . (string) ($GLOBALS['themeName'] ?? '');
        if (array_key_exists($key, $decisions))
            return $decisions[$key];
        $roots = mvc_theme_read_roots(basename($current));
        if (!$roots)
            return $decisions[$key] = false;
        foreach ($roots as $readRoot)
            if (!in_array(rtrim(str_replace('\\', '/', (string) $readRoot), '/'), $allowed, true))
                return $decisions[$key] = false;
        if (mvc_theme_asset_mode() !== 'php-static')
            return $decisions[$key] = false;
        $policy = mvc_theme_protection_policy();
        return $decisions[$key] = empty($policy['protectedDelivery']) && empty($policy['encryptionEnabled']) && !empty($policy['authorized']);
    }
}

if (!function_exists('mvc_theme_inline_public_assets')) {
    function mvc_theme_inline_public_assets()
    {
        $currentRoot = rtrim(str_replace('\\', '/', (string) mvc_tpl_current_theme_root()), '/');
        if ($currentRoot !== '' && preg_match('~/Admin(?:/|$)~', $currentRoot)) {
            if ((string) ($_SERVER['HTTP_X_ZONELY_SPA'] ?? '') === '1') {
                return false;
            }
            return true;
        }

        mvc_public_render_session_release();
        if (function_exists('mvc_theme_runtime_retire'))
            mvc_theme_runtime_retire();
        return true;
    }
}

if (!function_exists('mvc_theme_inline_script_payload')) {
    function mvc_theme_inline_script_payload($source, bool $reuse = false)
    {
        $source = (string) $source;
        $cacheKey = '';
        if ($reuse && strlen($source) >= 16384) {
            $cacheKey = 'zonely:inline-js:' . hash('sha256', __FILE__ . "\0" . filemtime(__FILE__)
                . "\0" . (string) setlocale(LC_CTYPE, '0') . "\0" . $source);
            $cached = mvc_theme_memory_cache_fetch($cacheKey, $found);
            if ($found)
                return $cached;
        }
        $source = mvc_strip_browser_asset_comments($source, 'js');
        $payload = preg_replace('~</script~i', '<\\/script', $source);
        if ($cacheKey !== '' && is_string($payload))
            mvc_theme_memory_cache_store($cacheKey, $payload, 3600);
        return $payload;
    }
}

if (!function_exists('mvc_theme_plain_script_requirements')) {
    function mvc_theme_plain_script_requirements($bundle, $source)
    {
        $requirements = array();
        $bundle = strtolower((string) $bundle);
        $source = (string) $source;

        $providesDataTables =
            strpos($source, 'window.zonelyEnsureDataTablesAssets') !== false ||
            strpos($source, '__ZONELY_DATATABLE_SPA_RUNTIME') !== false;

        if (
            !$providesDataTables &&
            (
                preg_match('/data[-_]?table|datatable/i', $bundle) ||
                preg_match('/\.(?:DataTable|dataTable)\s*\(/', $source)
            )
        ) {
            $requirements[] = 'datatables';
        }

        $providesFroala =
            strpos($source, 'window.zonelyEnsureFroalaAssets') !== false ||
            strpos($source, '__ZONELY_FROALA_UNIFIED') !== false;

        if (!$providesFroala && preg_match('/\.froalaEditor\s*\(/', $source)) {
            $requirements[] = 'froala';
        }

        return array_values(array_unique($requirements));
    }
}

if (!function_exists('mvc_theme_plain_dependency_tags')) {
    function mvc_theme_plain_dependency_tags($contextKey, array $requirements)
    {
        static $printed = array();
        $contextKey = (string) $contextKey;
        $normalizedContext = rtrim(str_replace('\\', '/', $contextKey), '/');
        $isAdminContext = (bool) preg_match('~/Admin(?:/|$)~i', $normalizedContext);
        if (!isset($printed[$contextKey]))
            $printed[$contextKey] = array();

        $html = '';

        foreach ($requirements as $requirement) {
            $requirement = strtolower(trim((string) $requirement));
            if ($requirement === '' || !empty($printed[$contextKey][$requirement]))
                continue;

            if ($requirement === 'datatables') {
                if ($isAdminContext) {
                    $printed[$contextKey][$requirement] = true;
                    continue;
                }
                $themeRoot = rtrim(str_replace('\\', '/', (string) mvc_tpl_current_theme_root()), '/');
                $themeName = (string) basename($themeRoot);
                $head = $themeRoot . '/Navigations/head.php';
                if (is_readable($head) && preg_match('~render_public_ui_runtime|/Files/Assets/js/zonely-ui-runtime\.js~', (string) file_get_contents($head))) {
                    $printed[$contextKey][$requirement] = true;
                    continue;
                }
                if (strcasecmp($themeName, 'Default') === 0 || strcasecmp($themeName, 'Velux') === 0 || strcasecmp($themeName, 'Brivn') === 0 || strcasecmp($themeName, 'Norix') === 0) {
                    $printed[$contextKey][$requirement] = true;
                    continue;
                }
                $themeCssRelative = 'Assets/runtime/zonely-ui-runtime.css';
                $themeJsRelative = 'Assets/runtime/zonely-ui-runtime.js';
                $themeCssPath = $themeRoot . '/' . $themeCssRelative;
                $themeJsPath = $themeRoot . '/' . $themeJsRelative;

                $cssUrl = '/Files/Assets/plugins/custom/datatables/datatables.bundle.css';
                $jsUrl = '/Files/Assets/plugins/custom/datatables/datatables.bundle.js';

                if (is_file($themeCssPath)) {
                    $cssUrl = mvc_theme_asset_url($themeCssRelative)
                        . '?v=' . rawurlencode((string) filemtime($themeCssPath) . '-' . (string) filesize($themeCssPath));
                }
                if (is_file($themeJsPath)) {
                    $jsUrl = mvc_theme_asset_url($themeJsRelative)
                        . '?v=' . rawurlencode((string) filemtime($themeJsPath) . '-' . (string) filesize($themeJsPath));
                }

                $html .= '<link rel="stylesheet" href="' . mvc_e($cssUrl) . '" data-zonely-page-style="1" data-zonely-dependency-style="datatables">';
                $html .= '<script src="' . mvc_e($jsUrl) . '" data-zonely-dependency-script="datatables"></script>';
                $printed[$contextKey][$requirement] = true;
                continue;
            }

            if ($requirement === 'froala') {
                if ($isAdminContext) {
                    $printed[$contextKey][$requirement] = true;
                    continue;
                }
                $html .= '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/froala-editor/2.9.1/css/froala_editor.pkgd.min.css" data-zonely-page-style="1" data-zonely-dependency-style="froala">';
                $html .= '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/froala-editor/2.9.1/css/froala_style.min.css" data-zonely-page-style="1" data-zonely-dependency-style="froala">';
                $html .= '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/froala-editor/2.9.1/css/themes/dark.min.css" data-zonely-page-style="1" data-zonely-dependency-style="froala">';
                $html .= '<script src="https://cdnjs.cloudflare.com/ajax/libs/froala-editor/2.9.1/js/froala_editor.pkgd.min.js" data-zonely-dependency-script="froala"></script>';
                $html .= '<script src="https://cdnjs.cloudflare.com/ajax/libs/froala-editor/2.9.1/js/languages/tr.js" data-zonely-dependency-script="froala-language"></script>';
                $printed[$contextKey][$requirement] = true;
            }
        }

        return $html;
    }
}

if (!function_exists('mvc_theme_plain_script_tag')) {
    function mvc_theme_plain_script_tag($relative, $bundle = 'default', $configName = '', array $scope = array(), $attrs = '')
    {
        if ($bundle === 'quick-profile' && !zonelyPublicProfilesEnabled($scope['getSettings'] ?? null)) {
            return '';
        }
        static $runtimePrinted = array();
        $html = '';
        if ($configName !== '') {
            if (!preg_match('/^[a-z][a-z_]*$/', $configName)) {
                throw new RuntimeException('Invalid script config name.');
            }
            $file = dirname(__DIR__) . '/TemplateRuntime/ScriptConfigs/' . $configName . '.php';
            if (!is_file($file))
                throw new RuntimeException('Script config not found: ' . $configName);
            $factory = require $file;
            if (!is_callable($factory))
                throw new RuntimeException('Invalid script config: ' . $configName);
            $data = (array) call_user_func($factory, $scope);
            $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
            if ($json === false)
                $json = '{}';
            $nameJson = json_encode((string) $configName, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $html .= '<script>window.ZonelyScriptData=window.ZonelyScriptData||{};window.ZonelyScriptData[' . $nameJson . ']=' . $json . ';</script>';
        }

        $inline = mvc_theme_inline_public_assets();
        $capture = !$inline && !empty($GLOBALS['__zonely_theme_request_bundle_capture']);
        $contextKey = rtrim(str_replace('\\', '/', (string) mvc_tpl_current_theme_root()), '/');
        if ($contextKey === '')
            $contextKey = 'public';

        if (empty($runtimePrinted[$contextKey])) {
            if ($capture) {
                $runtimeUrl = mvc_theme_request_asset_register('Scripts/runtime-client.php', 'js', '', 'runtime', false, array('sourceKind' => 'js'));
                $html .= '<script src="' . mvc_e($runtimeUrl) . '" data-zonely-runtime-client="1" data-zonely-theme-script="1" data-zonely-source="Scripts/runtime-client.php" data-zonely-bundle="runtime"></script>';
            } else {
                $runtimeSource = mvc_theme_plain_script_bundle('Scripts/runtime-client.php', 'runtime');
                $runtimeSource = mvc_theme_plain_asset_replace_values($runtimeSource, $scope, 'js');
                $runtimeSource = mvc_theme_plain_asset_translate($runtimeSource, 'js');
                if ($inline) {
                    $html .= '<script data-zonely-runtime-client="1">' . mvc_theme_inline_script_payload($runtimeSource) . '</script>';
                } else {
                    $runtimeUrl = mvc_theme_publish_plain_asset('Scripts/runtime-client.php', 'js', $runtimeSource, 'runtime');
                    $html .= '<script src="' . mvc_e($runtimeUrl) . '" data-zonely-runtime-client="1" data-zonely-theme-script="1" data-zonely-source="Scripts/runtime-client.php" data-zonely-bundle="runtime"></script>';
                }
            }
            $runtimePrinted[$contextKey] = true;
        }

        $safeAttrs = trim((string) $attrs);
        if ($safeAttrs !== '' && preg_match('/[<>]/', $safeAttrs))
            $safeAttrs = '';

        $protection = mvc_theme_protection_policy($relative, 'js');
        if (empty($protection['authorized']) && !empty($protection['encryptionEnabled'])) {
            throw new RuntimeException(\mvc_i18n_label('ui_f30a3f9e2fb4fdbb'));
        }

        $rawSource = '';
        $volatile = false;
        if ($capture) {
            $volatile = function_exists('mvc_theme_asset_request_volatile')
                ? mvc_theme_asset_request_volatile($relative, 'js', $bundle)
                : false;
            try {
                $rawSource = mvc_theme_plain_script_bundle($relative, $bundle);
            } catch (\Throwable $ignore) {
                $rawSource = '';
            }
            if (mvc_public_shop_static_assets() && preg_match('/%[a-z][a-z0-9_]*%/', $rawSource))
                $volatile = true;
        }

        if (!$capture && !$inline && mvc_theme_asset_controller_context() === 'drawers') {
            $volatile = function_exists('mvc_theme_asset_request_volatile')
                ? mvc_theme_asset_request_volatile($relative, 'js', $bundle)
                : false;
        }
        $encodedProtected = !empty($protection['apply']) &&
            class_exists('Zonely\\MVC\\Workspace\\Services\\ThemeProtectionService') &&
            \Zonely\MVC\Workspace\Services\ThemeProtectionService::shouldEncode('js', $protection);
        if ($capture && !empty($protection['apply']) && !$encodedProtected)
            $volatile = true;

        if ($capture && !$volatile) {
            $requirements = mvc_theme_plain_script_requirements($bundle, $rawSource);
            if ($requirements)
                $html .= mvc_theme_plain_dependency_tags($contextKey, $requirements);
            $softDependencyMode = $safeAttrs !== '' && preg_match('/(?:^|\\s)data-zonely-dependency-mode\\s*=\\s*(["\'])soft\\1/i', $safeAttrs);
            $requiresAttr = ($requirements && !$softDependencyMode)
                ? ' data-zonely-requires="' . mvc_e(implode(' ', $requirements)) . '"'
                : '';

            if ($encodedProtected) {
                $url = mvc_theme_request_asset_register($relative, 'js', '', $bundle, false, array(
                    'protected' => true,
                    'sourceKind' => 'js',
                ));
            } else {
                $url = mvc_theme_request_asset_register($relative, 'js', '', $bundle, false, array('sourceKind' => 'js'));
            }
            return $html . '<script src="' . mvc_e($url) . '"'
                . ($safeAttrs !== '' ? ' ' . $safeAttrs : '')
                . ' data-zonely-theme-script="1"'
                . ' data-zonely-spa-replay="1"'
                . ' data-zonely-source="' . mvc_e($relative) . '"'
                . ' data-zonely-bundle="' . mvc_e($bundle) . '"'
                . $requiresAttr . '></script>';
        }

        $source = $rawSource !== '' ? $rawSource : mvc_theme_plain_script_bundle($relative, $bundle);
        $source = mvc_theme_plain_script_resolve_server_blocks($relative, $source, $scope);
        $source = mvc_theme_plain_asset_replace_values($source, $scope, 'js');
        $source = mvc_theme_plain_asset_translate($source, 'js');
        if (!empty($protection['apply'])) {
            $source = \Zonely\MVC\Workspace\Services\ThemeProtectionService::transformSource($source, 'js', $protection, $relative, $bundle);
        }

        $requirements = mvc_theme_plain_script_requirements($bundle, $source);
        if ($requirements)
            $html .= mvc_theme_plain_dependency_tags($contextKey, $requirements);
        $softDependencyMode = $safeAttrs !== '' && preg_match('/(?:^|\\s)data-zonely-dependency-mode\\s*=\\s*(["\'])soft\\1/i', $safeAttrs);
        $requiresAttr = ($requirements && !$softDependencyMode)
            ? ' data-zonely-requires="' . mvc_e(implode(' ', $requirements)) . '"'
            : '';

        if ($inline || $capture || $volatile) {
            if ($encodedProtected) {
                $loader = \Zonely\MVC\Workspace\Services\ThemeProtectionService::encodedLoader($source, 'js', $protection, $relative, $bundle);
                return $html . '<script'
                    . ($safeAttrs !== '' ? ' ' . $safeAttrs : '')
                    . ' data-zonely-protected-runtime-loader="1" data-zonely-theme-script="1" data-zonely-spa-replay="1" data-zonely-volatile-script="1" data-zonely-source="' . mvc_e($relative) . '" data-zonely-bundle="' . mvc_e($bundle) . '"' . $requiresAttr . '>'
                    . mvc_theme_inline_script_payload($loader)
                    . '</script>';
            }
            $ghostcraft = $inline &&
                mvc_request_domain() === 'ghostcraft.com.tr' &&
                strcasecmp(mvc_theme_current_name(), 'Ovrix') === 0 &&
                empty($protection['apply']) &&
                empty($protection['protectedDelivery']) &&
                empty($protection['encryptionEnabled']);
            $reuse = $ghostcraft && in_array($relative . ':' . $bundle, [
                'Scripts/Global/jquery.php:default',
                'Scripts/Global/spa-core.php:spa-core',
                'Scripts/Global/scripts.php:direct-checkout',
                'Scripts/Global/scripts.php:modal-detail',
                'Scripts/Global/scripts.php:login-form',
                'Scripts/Global/scripts.php:icons-item',
            ], true);
            $payload = mvc_theme_inline_script_payload($source, $reuse);
            $static = '';
            if ($ghostcraft &&
                    $relative === 'Scripts/Global/spa-core.php' &&
                    $bundle === 'spa-core' &&
                    str_contains($safeAttrs, 'data-zonely-embedded-spa-core="1"')) {
                $static = 'spa';
            } elseif ($ghostcraft &&
                    $relative === 'Scripts/Global/scripts.php' &&
                    $bundle === 'direct-checkout' &&
                    str_contains($safeAttrs, 'data-zonely-lazy-shop-runtime="1"') &&
                    ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' &&
                    ($_SERVER['REQUEST_URI'] ?? '') === '/' &&
                    empty($_SERVER['HTTP_X_ZONELY_SPA']) &&
                    empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
                $static = 'cart';
            }
            if ($static !== '') {
                $hash = hash('sha256', $payload);
                $url = '/Files/Assets/js/ovrix-' . $static . '-' . substr($hash, 0, 16) . '.js';
                $file = (defined('__ROOT__') ? __ROOT__ : dirname(__DIR__, 4)) . $url;
                if (is_readable($file) && @hash_file('sha256', $file) === $hash) {
                    $safeAttrs .= ' data-zonely-' . $static . '-src="' . $url . '" data-zonely-' . $static . '-integrity="sha256-' . base64_encode(hex2bin($hash)) . '"';
                    $payload = '';
                }
            }
            return $html . '<script'
                . ($safeAttrs !== '' ? ' ' . $safeAttrs : '')
                . ' data-zonely-theme-script="1" data-zonely-spa-replay="1" data-zonely-volatile-script="1" data-zonely-source="' . mvc_e($relative) . '" data-zonely-bundle="' . mvc_e($bundle) . '"' . $requiresAttr . '>'
                . $payload
                . '</script>';
        }

        if ($encodedProtected) {
            $url = mvc_theme_publish_protected_loader($relative, 'js', $source, $bundle, $protection);
        } else {
            $url = mvc_theme_publish_plain_asset($relative, 'js', $source, $bundle, !empty($protection['apply']));
        }
        return $html . '<script src="' . mvc_e($url) . '"'
            . ($safeAttrs !== '' ? ' ' . $safeAttrs : '')
            . ' data-zonely-theme-script="1"'
            . ' data-zonely-spa-replay="1"'
            . ' data-zonely-source="' . mvc_e($relative) . '"'
            . ' data-zonely-bundle="' . mvc_e($bundle) . '"'
            . $requiresAttr . '></script>';
    }
}

if (!function_exists('mvc_theme_plain_style_resolve_server_blocks')) {
    function mvc_theme_plain_style_resolve_server_blocks($relative, $source, array $scope)
    {
        static $map = null;
        if ($map === null) {
            $mapFile = dirname(__DIR__) . '/Config/style-sources.php';
            $map = is_file($mapFile) ? (array) require $mapFile : array();
        }
        $relative = (string) $relative;
        if (strpos((string) $source, '[% server:') === false || empty($map[$relative])) {
            return (string) $source;
        }
        $sourceFile = dirname(__DIR__) . '/' . ltrim((string) $map[$relative], '/');
        if (!is_file($sourceFile)) {
            throw new RuntimeException('MVC style backend source not found: ' . $relative);
        }
        $blocks = (array) require $sourceFile;
        $compiler = new \Zonely\MVC\TemplateRuntime\Compiler();
        $compiled = $compiler->compile((string) $source, $blocks, false);
        extract($scope, EXTR_SKIP);
        ob_start();
        try {
            eval('?>' . $compiled);
            return (string) ob_get_clean();
        } catch (\Throwable $error) {
            ob_end_clean();
            throw $error;
        }
    }
}

if (!function_exists('mvc_theme_plain_style_source')) {
    function mvc_theme_plain_style_source($relative, array $scope = array(), $source = null)
    {
        $source ??= mvc_theme_plain_asset_source($relative, 'css');
        $source = mvc_theme_plain_style_resolve_server_blocks($relative, $source, $scope);
        $source = mvc_theme_plain_asset_replace_values($source, $scope, 'css');
        $source = mvc_theme_plain_asset_translate($source, 'css');
        return mvc_strip_browser_asset_comments((string) $source, 'css');
    }
}

if (!function_exists('mvc_theme_plain_style_url')) {
    function mvc_theme_plain_style_url($relative, array $scope = array())
    {
        return mvc_theme_publish_plain_asset($relative, 'css', mvc_theme_plain_style_source($relative, $scope));
    }
}

if (!function_exists('mvc_theme_plain_style_preload_tag')) {
    function mvc_theme_plain_style_preload_tag($relative, array $scope = array(), $attrs = '')
    {
        if (mvc_theme_inline_public_assets())
            return '';
        $protection = mvc_theme_protection_policy($relative, 'css');
        if (!empty($protection['encode']))
            return '';
        if (!empty($protection['apply'])) {
            $source = mvc_theme_plain_style_source($relative, $scope);
            $source = \Zonely\MVC\Workspace\Services\ThemeProtectionService::transformSource($source, 'css', $protection, $relative, 'style');
            $url = mvc_theme_publish_plain_asset($relative, 'css', $source, 'style', true);
        } else {
            $url = mvc_theme_plain_style_url($relative, $scope);
        }
        $safeAttrs = trim((string) $attrs);
        if ($safeAttrs !== '' && preg_match('/[<>]/', $safeAttrs))
            $safeAttrs = '';
        $normalizedRelative = ltrim(str_replace('\\', '/', (string) $relative), '/');
        return '<link rel="preload" as="style" href="' . mvc_e($url) . '"'
            . ' data-zonely-theme-style="1"'
            . ' data-zonely-source="' . mvc_e($normalizedRelative) . '"'
            . ' data-zonely-style-preload="1"'
            . ($safeAttrs !== '' ? ' ' . $safeAttrs : '')
            . '>';
    }
}

if (!function_exists('mvc_ghostcraft_base_style_url')) {
    function mvc_ghostcraft_base_style_url(string $source): string
    {
        $hash = hash('sha256', $source);
        $path = '/Files/Assets/css/ovrix-developer-' . substr($hash, 0, 16) . '.css';
        $root = defined('__ROOT__') ? __ROOT__ : dirname(__DIR__, 4);
        $file = $root . $path;

        if (!is_file($file) || !is_readable($file) || @hash_file('sha256', $file) !== $hash)
            return '';
        return $path;
    }
}

if (!function_exists('mvc_storefront_prepared_base_style')) {
    function mvc_storefront_prepared_base_style(string $theme, string $source): ?array
    {
        static $styles;
        $manifest = dirname(__DIR__) . '/Config/storefront-base-styles.php';
        $styles ??= is_file($manifest) ? (array) require $manifest : [];
        $entry = $styles[$theme] ?? null;
        if ($entry === null || hash('sha256', str_replace("\r\n", "\n", $source)) !== $entry['source'])
            return null;

        $digest = $entry['asset'];
        $url = '/Files/Assets/css/' . strtolower($theme) . '-developer-' . substr($digest, 0, 16) . '.css';
        $file = __ROOT__ . $url;
        if (!is_readable($file) || @hash_file('sha256', $file) !== $digest)
            return null;

        return [$url, 'sha256-' . base64_encode(hex2bin($digest))];
    }
}

if (!function_exists('mvc_storefront_preload_base_style')) {
    function mvc_storefront_preload_base_style(string $html): string
    {
        if (!empty($_SERVER['HTTP_X_ZONELY_SPA']) ||
            strcasecmp((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? ''), 'XMLHttpRequest') === 0)
            return $html;
        if (preg_match('~<head\b[^>]*>~i', $html, $head, PREG_OFFSET_CAPTURE) !== 1)
            return $html;
        $start = $head[0][1] + strlen($head[0][0]);
        $end = stripos($html, '</head>', $start);
        if ($end === false)
            return $html;
        $content = substr($html, $start, $end - $start);
        if (str_contains($content, 'data-zonely-base-style-hint="1"') ||
            preg_match('~<link rel="stylesheet" href="(/Files/Assets/css/[a-z0-9]+-developer-[a-f0-9]{16}\.css)"[^>]*\bintegrity="(sha256-[A-Za-z0-9+/=]+)"[^>]*\bdata-zonely-cached-base="1"~', $content, $css) !== 1)
            return $html;
        $hint = '<link rel="preload" as="style" href="' . $css[1] . '" integrity="' . $css[2] . '" fetchpriority="high" data-zonely-base-style-hint="1">';
        return substr_replace($html, $hint, $start, 0);
    }
}

if (!function_exists('mvc_ghostcraft_preload_base_style')) {
    function mvc_ghostcraft_preload_base_style(string $html): string
    {
        return mvc_storefront_preload_base_style($html);
    }
}

if (!function_exists('mvc_ghostcraft_optimize_storefront_images')) {
    function mvc_ghostcraft_optimize_storefront_images(string $html): string
    {
        if (mvc_request_domain() !== 'ghostcraft.com.tr')
            return $html;

        $logo = '/Files/Assets/img/logo/6f3b84976009fa193ea3fbb1c5a5bf08.png';
        $announcement = '/Files/Assets/img/broadcasts/3224ad770b817f5d608e7d0ddc219c1f.png';
        $compactLogo = '/Files/Assets/img/logo/6f3b84976009fa193ea3fbb1c5a5bf08-93af027d507bea6a-320.webp';
        $variants = [
            $logo => '/Files/Assets/img/logo/6f3b84976009fa193ea3fbb1c5a5bf08-abcb3399fb4ae735.webp',
            $announcement => '/Files/Assets/img/broadcasts/3224ad770b817f5d608e7d0ddc219c1f-2baea9626e168d9c.webp',
            '/Files/Assets/img/zonely-footer-wordmark.png?v=5' =>
                '/Files/Assets/img/zonely-footer-wordmark-5fe1e563ee01d2ed.webp',
        ];
        $root = defined('__ROOT__') ? __ROOT__ : dirname(__DIR__, 4);
        foreach ($variants as $original => $variant) {
            if (!str_contains($html, $original) || !is_readable($root . $variant))
                unset($variants[$original]);
        }
        if (!$variants)
            return $html;
        $responsive = isset($variants[$logo]) &&
            is_readable($root . $compactLogo) &&
            ($_SERVER['REQUEST_URI'] ?? '') === '/' &&
            preg_match('~<link\b[^>]*\bhref="' . preg_quote($logo, '~') . '"[^>]*>~i', $html) === 0;

        $optimized = preg_replace_callback(
            '~<img\b[^>]+>|<link\b(?=[^>]*\bas="image")[^>]+>~i',
            static function (array $image) use ($variants, $logo, $compactLogo, $responsive): string {
                $tag = $image[0];
                $attribute = strncasecmp($tag, '<img', 4) === 0 ? 'src' : 'href';
                $responsiveTag = $responsive && $attribute === 'src' && !preg_match('~\bsrcset\s*=~i', $tag);
                return preg_replace_callback(
                    '~(\s' . $attribute . '=")([^"]+)(")~i',
                    static function (array $source) use ($variants, $logo, $compactLogo, $responsiveTag): string {
                        if ($responsiveTag && $source[2] === $logo) {
                            return $source[1] . $compactLogo . $source[3]
                                . ' srcset="' . $compactLogo . ' 1x, ' . $variants[$logo] . ' 2x"';
                        }
                        return $source[1] . ($variants[$source[2]] ?? $source[2]) . $source[3];
                    },
                    $tag,
                    1
                ) ?? $tag;
            },
            $html
        ) ?? $html;
        if (isset($variants[$announcement]) &&
                ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' &&
                parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) === '/' &&
                preg_match('~<html\b[^>]*\bdata-zonely-theme="Ovrix"[^>]*\bdata-zonely-page-layout="home"~i', $optimized) === 1) {
            return mvc_ghostcraft_home_announcement_picture($optimized, $root, $variants[$announcement]);
        }
        return $optimized;
    }
}

if (!function_exists('mvc_ghostcraft_first_paint')) {
    function mvc_ghostcraft_first_paint(string $html, bool $signedIn): string
    {
        if ($signedIn ||
                mvc_request_domain() !== 'ghostcraft.com.tr' ||
                ($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' ||
                ($_SERVER['REQUEST_URI'] ?? '') !== '/' ||
                !empty($_SERVER['HTTP_X_ZONELY_SPA']) ||
                !empty($_SERVER['HTTP_X_REQUESTED_WITH']) ||
                preg_match('~<html\b[^>]*\bdata-zonely-theme="Ovrix"[^>]*\bdata-zonely-page-layout="home"~i', $html) !== 1) {
            return $html;
        }

        $headEnd = stripos($html, '</head>');
        if ($headEnd === false)
            return $html;
        $head = substr($html, 0, $headEnd);
        if (preg_match('~<main\b[^>]*\bdata-zonely-home-main(?:\s|>)~i', $html, $main, PREG_OFFSET_CAPTURE, $headEnd) !== 1)
            return $html;
        $pageStart = $main[0][1];
        $beforeMain = substr($html, $headEnd, $pageStart - $headEnd);
        if (!str_contains($beforeMain, 'class="ovrix-masthead"'))
            return $html;

        $scriptPattern = '~<script\b([^>]*)>([\s\S]*?)</script>~i';
        $runtime = [];
        $runtimeHint = '';
        $safe = true;
        $earlyIds = ['zonely-product-initial-guard', 'zonely-home-initial-styles', 'zonely-initial-color-theme', 'zonely-auth-route-bootstrap', 'ovrix-sticky-runtime'];
        $head = preg_replace_callback($scriptPattern, static function (array $script) use (&$runtime, &$runtimeHint, &$safe, $earlyIds): string {
            $attributes = $script[1];
            if (preg_match('~(?:^|\s)(?:async|defer)(?:\s|=|$)|\btype="application/ld\+json"~i', $attributes))
                return $script[0];
            if (preg_match('~(?:^|\s)id="([^"]+)"~i', $attributes, $id)) {
                if (!in_array($id[1], $earlyIds, true))
                    $safe = false;
                return $script[0];
            }
            $code = ltrim($script[2]);
            if (!preg_match('~\bdata-zonely-(?:ui-i18n|display-currency|control-labels|locale-preference|runtime-client|theme-script)="1"|\bdata-zonely-public-ui="(?:scroll|runtime|components)"|\bdata-zonely-source="BannerLayout"~', $attributes) &&
                    !str_starts_with($code, 'window.ZonelyScriptData=') &&
                    !str_contains($code, 'if (w.__zonelySafeFeatherBoot) return;') &&
                    !str_starts_with($code, "if ('scrollRestoration' in history) history.scrollRestoration = 'manual';")) {
                $safe = false;
                return $script[0];
            }
            if ($runtimeHint === '' && preg_match(
                '~^\s*data-zonely-public-ui="runtime" src="(/Files/Assets/js/zonely-ui-runtime\.js\?v=([a-f0-9]{16}))" integrity="sha256-([A-Za-z0-9+/]{43}=)"\s*$~D',
                $attributes, $asset
            ) === 1) {
                $digest = base64_decode($asset[3], true);
                if (is_string($digest) && substr(bin2hex($digest), 0, 16) === $asset[2]) {
                    $runtimeHint = '<link rel="preload" as="script" href="' . $asset[1] . '" integrity="sha256-'
                        . $asset[3] . '" fetchpriority="low" data-zonely-first-paint-runtime="1">';
                }
            }
            $runtime[] = $script[0];
            return '';
        }, $head);
        if (!$safe || !is_string($head) || count($runtime) < 8)
            return $html;

        preg_match_all($scriptPattern, $beforeMain, $headerScripts, PREG_SET_ORDER);
        foreach ($headerScripts as $script) {
            if (preg_match('~\bdata-zonely-source="(?:DiscordHeaderStatus|TrafficMonitor)"~', $script[1]) ||
                str_starts_with(ltrim($script[2]), 'function initZonelyFilter()') ||
                str_contains($script[2], 'function initializeMediaMute()') ||
                str_contains($script[2], 'd.__znxCopyIpDelegated'))
                continue;
            return $html;
        }

        $hint = '~<link\b[^>]*\bdata-zonely-base-style-hint="1"[^>]*>~i';
        $sheet = '~<link\b(?=[^>]*\brel="stylesheet")(?=[^>]*\bhref="/Files/Assets/css/ovrix-developer-24a3f0577de5a6a2\.css")(?=[^>]*\bdata-zonely-cached-base="1")[^>]*>~i';
        if (preg_match($hint, $head) !== 1 ||
            preg_match($sheet, $head, $full) !== 1 ||
            preg_match('~<meta\s+charset="utf-8"\s*>~i', $head) !== 1)
            return $html;
        $root = defined('__ROOT__') ? __ROOT__ : dirname(__DIR__, 4);
        $file = $root . '/Files/Assets/css/ovrix-first-paint-24a3f0577de5a6a2.css';
        $css = is_readable($file) ? file_get_contents($file) : false;
        if (!is_string($css) || $css === '' || stripos($css, '</style') !== false)
            return $html;

        $critical = '<style id="zonely-first-paint-style">' . $css . '</style>';
        $head = preg_replace($hint, '', $head, 1);
        $head = preg_replace_callback('~<meta\s+charset="utf-8"\s*>~i', static fn(array $meta): string => $meta[0] . $critical, $head, 1);
        $styles = substr($full[0], 0, -1)
            . ' media="print" fetchpriority="low" onload="this.media=\'all\';document.getElementById(\'zonely-first-paint-style\')?.remove()">';
        $styles .= '<noscript>' . preg_replace('~\sid="[^"]*"~i', '', $full[0], 1) . '</noscript>';
        $head = preg_replace_callback($sheet, static fn(): string => $styles, $head, 1);

        if ($runtimeHint !== '') {
            $head = str_replace('<link rel="preload" as="font" type="font/woff2" href="/Files/Src/Views/Themes/Ovrix/Assets/vendor/plus-jakarta-latin.woff2" crossorigin>', '', $head);
            $sora = '<link rel="preload" as="font" type="font/woff2" href="/Files/Src/Views/Themes/Ovrix/Assets/vendor/sora-latin.woff2" crossorigin>';
            $viewport = '<meta name="viewport" content="width=device-width, initial-scale=1">';
            if (str_contains($head, $sora) && str_contains($head, $viewport)) {
                $head = str_replace($sora, '', $head);
                $head = str_replace($viewport, $viewport . substr($sora, 0, -1) . ' media="(max-width: 389px)">', $head);
            }
            $head .= $runtimeHint;
        }
        $page = substr($html, $pageStart);
        $boot = implode("\n", $runtime);
        $featureEnd = mvc_ghostcraft_home_feature_end($page);
        if ($featureEnd !== null) {
            $page = substr_replace($page, "\n" . $boot . "\n", $featureEnd, 0);
            $boot = '';
        }
        return $head . $beforeMain . $boot . $page;
    }

    function mvc_ghostcraft_home_feature_end(string $page): ?int
    {
        $end = strpos($page, '</article>');
        if ($end === false || $end > 12000)
            return null;

        $card = '<article class="card announcement-card ovrix-feature-card h-100">';
        $firstArticle = strpos($page, '<article');
        if ($firstArticle === false || substr_compare($page, $card, $firstArticle, strlen($card)) !== 0)
            return null;

        $prefix = substr($page, 0, $end);
        if (preg_match('~<(?:script|iframe|object|embed|template|noscript|form|button)\b~i', $prefix) !== 0 ||
            !str_contains(substr($prefix, $firstArticle), '<picture data-zonely-home-announcement="1">'))
            return null;
        return $end + strlen('</article>');
    }
}

if (!function_exists('mvc_ghostcraft_home_announcement_picture')) {
    function mvc_ghostcraft_home_announcement_picture(string $page, string $root, string $fallback): string
    {
        $asset = '/Files/Assets/img/broadcasts/3224ad770b817f5d608e7d0ddc219c1f-';

        $desktop = $asset . '1428a5ee963c3051-264.avif';
        $mobile = $asset . '21ada853124775c9-448.avif';
        $full = $asset . '666d8abd75087b2b-640.avif';
        if (!is_readable($root . $desktop) || !is_readable($root . $mobile) || !is_readable($root . $full))
            return $page;

        $sources = '<picture data-zonely-home-announcement="1">'
            . '<source type="image/avif" media="(min-width: 576px)" srcset="' . $desktop . ' 1x, ' . $full . ' 2x">'
            . '<source type="image/avif" srcset="' . $mobile . ' 448w, ' . $full . ' 640w" sizes="calc(100vw - 3rem)">';
        $pattern = '~(<a\s+class="announcement-image"[^>]*>\s*)(<img\b(?=[^>]*\ssrc="' . preg_quote($fallback, '~') . '")'
            . '(?=[^>]*\sloading="eager")(?=[^>]*\sfetchpriority="high")(?![^>]*\s(?:srcset|onerror)\s*=)[^>]*>)~i';
        return preg_replace_callback($pattern, static function (array $match) use ($sources): string {
            $onError = ' onerror="this.onerror=null;this.parentElement.querySelectorAll(\'source\').forEach(function(source){source.remove()})"';
            return $match[1] . $sources . rtrim(substr($match[2], 0, -1), '/') . $onError . '></picture>';
        }, $page, 1) ?? $page;
    }
}

if (!function_exists('mvc_ghostcraft_share_spa_head')) {
    function mvc_ghostcraft_share_spa_head(string $html): string
    {
        if (mvc_request_domain() !== 'ghostcraft.com.tr' ||
            ($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET' ||
            preg_match('~<html\b[^>]*\bdata-zonely-theme="Ovrix"~i', $html) !== 1)
            return $html;

        $path = rtrim((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH), '/');
        if (!in_array($path, ['', '/shop', '/broadcasts'], true))
            return $html;

        $needsEditor = preg_match(
            '~<(?!script\b|style\b)[a-z][a-z0-9:-]*\b[^>]*(?:\bdata-toggle=["\']textEditor["\']|\bdata-zonely-froala-id\b|\bclass=["\'][^"\']*\b(?:fr-[a-z0-9-]+|codeEditor2?)\b)[^>]*>~i',
            $html
        ) !== 0;
        if ($path !== '' && !$needsEditor) {
            $html = preg_replace(
                '~<link\b[^>]*\bdata-zonely-dependency-style="froala"[^>]*>\s*|<script\b[^>]*\bdata-zonely-dependency-script="froala(?:-language)?"[^>]*>\s*</script>\s*~i',
                '',
                $html
            ) ?? $html;
        }

        $scripts = '<script\b(?=[^>]*(?:\bdata-zonely-ui-i18n="1"|\bdata-zonely-public-ui="(?:scroll|components)"|\bdata-zonely-source="Scripts/Global/jquery\.php"))[^>]*>[\s\S]*?</script>';
        $styles = '<style\b(?=[^>]*\bdata-zonely-public-ui="(?:countries|widgets)")[^>]*>[\s\S]*?</style>';
        $pattern = '~' . $scripts . '|' . $styles . '~i';
        $end = stripos($html, '</head>');
        if ($end === false)
            return $html;
        $head = substr($html, 0, $end);
        if (preg_match_all($pattern, $head, $blocks) !== 6)
            return $html;

        $initializers = '~<script\s+data-zonely-(?:runtime-client|control-labels|locale-preference)="1"\s*>[\s\S]*?</script>~i';
        if (preg_match_all($initializers, $head, $boot) === false)
            return $html;
        $fingerprint = hash('sha256', implode("\n", array_merge($blocks[0], $boot[0])));
        $spa = strcasecmp((string) ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? ''), 'XMLHttpRequest') === 0;
        $sharedHead = $spa && hash_equals($fingerprint, (string) ($_SERVER['HTTP_X_ZONELY_SHARED_HEAD'] ?? ''));
        if ($sharedHead) {
            if (!headers_sent())
                header('Cache-Control: private, no-store');
            $head = preg_replace([$pattern, $initializers], '', $head) ?? $head;
        }
        $head .= '<meta name="zonely-shared-head" content="' . $fingerprint . '">';
        $deferEditor = $sharedHead && !$needsEditor && in_array($path, ['/shop', '/broadcasts'], true);
        return $head . mvc_ghostcraft_share_spa_shell(substr($html, $end), $sharedHead, $needsEditor, $deferEditor);
    }
}

if (!function_exists('mvc_ghostcraft_share_spa_shell')) {
    function mvc_ghostcraft_share_spa_shell(string $body, bool $sharedHead, bool $needsEditor, bool $deferEditor = false): string
    {
        $footer = strripos($body, '</footer>');
        if ($footer === false)
            return $body;
        $footer += strlen('</footer>');

        $advertised = $sharedHead ? (string) ($_SERVER['HTTP_X_ZONELY_SHARED_SHELL'] ?? '') : '';
        $installed = strlen($advertised) <= 1560 && preg_match('~^[a-f0-9]{64}(?:,[a-f0-9]{64})*$~D', $advertised)
            ? array_fill_keys(explode(',', $advertised), true)
            : [];
        $bundles = [
            'zonely-cookie-runtime',
            'header-account',
            'modal-primary',
            'addeventlistener',
            'modal-alternate',
            'safetextureurl',
            'zonelyrefreshinjecteddrawer',
            'toast-audio',
            'filters',
            'spa-navigation-primary',
            'login-form',
            'modal-detail',
            'filters-alternate',
            'icons-primary',
            'filters-detail',
            'direct-checkout',
            'icons-item',
        ];
        $tail = substr($body, $footer);
        $pattern = '~<script\b([^>]*)>([\s\S]*?)</script>~i';
        $spaCore = null;
        $trimmed = preg_replace_callback($pattern, static function (array $match) use ($sharedHead, $installed, $bundles, $needsEditor, $deferEditor, &$spaCore): string {
            $attrs = $match[1];
            if ($sharedHead &&
                    str_contains($attrs, ' type="application/zonely-spa-core"') &&
                    str_contains($attrs, ' data-zonely-embedded-spa-core="1"') &&
                    str_contains($attrs, ' data-zonely-source="Scripts/Global/spa-core.php"') &&
                    str_contains($attrs, ' data-zonely-bundle="spa-core"')) {
                $spaCore = $match;
                return '';
            }

            if (!str_contains($attrs, ' data-zonely-source="Scripts/Global/scripts.php"') ||
                !str_contains($attrs, ' data-zonely-theme-script="1"') ||
                preg_match('~\s(?:src|type|id|async|defer|data-zonely-protected-runtime-loader|data-zonely-requires|data-zonely-shell-digest)(?:\s|=|$)~i', $attrs) ||
                preg_match('~\sdata-zonely-bundle="([^"]+)"~', $attrs, $bundle) !== 1 ||
                !in_array($bundle[1], $bundles, true) ||
                trim($match[2]) === '')
                return $match[0];

            $digest = hash('sha256', $match[0]);
            $editorDependency = $needsEditor && in_array($bundle[1], ['icons-item', 'modal-alternate'], true);
            if (!$editorDependency && isset($installed[$digest]))
                return '';
            $code = $match[2];
            if ($deferEditor && $bundle[1] === 'icons-item') {
                $fields = mvc_ghostcraft_spa_defer_editor($code);
                if ($fields !== $code) {
                    $digest = hash('sha256', $fields);
                    if (isset($installed[$digest]))
                        return '';
                    $attrs = str_replace(' data-zonely-bundle="icons-item"', ' data-zonely-bundle="icons-item-fields"', $attrs);
                    return '<script' . $attrs . ' data-zonely-shell-digest="' . $digest . '">' . $fields . '</script>';
                }
            }
            if ($bundle[1] === 'login-form' && $spaCore !== null) {
                $code = mvc_ghostcraft_spa_login_payload($code, $spaCore[1], $spaCore[2]);
            }
            return '<script' . $attrs . ' data-zonely-shell-digest="' . $digest . '">' . $code . '</script>';
        }, $tail);
        return substr($body, 0, $footer) . ($trimmed ?? $tail);
    }

    function mvc_ghostcraft_spa_defer_editor(string $code): string
    {
        if (preg_match('~^\s*\(function\(\) \{\s*if \(window\.__AI_ED_V4__\) return;~', $code) !== 1)
            return $code;
        $fieldsMarker = '(function() {' . "\n" . '    if (window.__ZONELY_FIELDS_EPHEMERAL_V1__) return;';
        $fieldsOffset = strpos($code, $fieldsMarker);
        if ($fieldsOffset === false)
            return $code;
        $editor = substr($code, 0, $fieldsOffset);
        $hash = hash('sha256', $editor);
        $path = '/Files/Assets/js/ovrix-editor-' . substr($hash, 0, 16) . '.js';
        $file = (defined('__ROOT__') ? __ROOT__ : dirname(__DIR__, 4)) . $path;
        if (!is_readable($file) || @hash_file('sha256', $file) !== $hash)
            return $code;

        $loader = <<<'JS'
(function (src, integrity) {
    if (window.__zonelyStorefrontEditorWatch || window.zonelyEnhanceFroalaInstance) return;
    window.__zonelyStorefrontEditorWatch = true;
    const selector = "[data-toggle='textEditor'], [data-zonely-froala-id], .codeEditor, .codeEditor2, .fr-box";
    let pending = false;
    let attempts = 0;
    const observer = new MutationObserver(records => {
        for (const record of records) {
            if (record.type === 'attributes') {
                if (record.target.matches(selector)) load();
                continue;
            }
            for (const node of record.addedNodes) {
                if (node.nodeType === 1 && (node.matches(selector) || node.querySelector(selector))) load();
            }
        }
    });
    function load() {
        if (window.zonelyEnhanceFroalaInstance) {
            observer.disconnect();
            return;
        }
        if (pending || attempts >= 2 || !document.querySelector(selector)) return;
        pending = true;
        attempts++;
        const script = document.createElement('script');
        script.src = src;
        script.integrity = integrity;
        script.onload = () => observer.disconnect();
        script.onerror = () => {
            script.remove();
            pending = false;
            if (attempts < 2) window.setTimeout(load, 250);
            else observer.disconnect();
        };
        document.head.appendChild(script);
    }
    observer.observe(document.body, {
        childList: true, subtree: true, attributes: true,
        attributeFilter: ['data-toggle', 'data-zonely-froala-id'],
    });
    load();
})
JS;
        return substr($code, $fieldsOffset) . "\n" . $loader . '("' . $path . '", "sha256-' . base64_encode(hex2bin($hash)) . '");';
    }

    function mvc_ghostcraft_spa_login_payload(string $code, string $attrs, string $inline): string
    {
        $spaCore = trim($inline);
        if ($spaCore === '' && preg_match(
            '~\sdata-zonely-spa-src="(/Files/Assets/js/ovrix-spa-([a-f0-9]{16})\.js)"\s+data-zonely-spa-integrity="sha256-([A-Za-z0-9+/]{43}=)"~',
            $attrs, $asset
        ) === 1) {
            $source = @file_get_contents((defined('__ROOT__') ? __ROOT__ : dirname(__DIR__, 4)) . $asset[1]);
            if ($source === false)
                return $code;
            $hash = hash('sha256', $source, true);
            if (substr(bin2hex($hash), 0, 16) !== $asset[2] || base64_encode($hash) !== $asset[3])
                return $code;
            $spaCore = trim($source);
        }
        if (preg_match('~^\(function\(\) \{\s+"use strict";\s+if \(window\.__ZNX_SPA_V2__\) return;~', $spaCore) !== 1)
            return $code;
        $offset = strpos($code, "\n" . $spaCore);
        if ($offset === false)
            return $code;
        $length = strlen($spaCore);
        if (preg_match('~^\r?\n\s*function closeDrawers\(\) \{~', substr($code, $offset + 1 + $length)) !== 1)
            return $code;

        return substr_replace($code, '', $offset + 1, $length);
    }
}

if (!function_exists('mvc_theme_plain_style_tag')) {
    function mvc_theme_plain_style_tag($relative, array $scope = array(), $attrs = '')
    {
        static $emitted = array();

        $normalizedRelative = ltrim(str_replace('\\', '/', (string) $relative), '/');
        $contextRoot = rtrim(str_replace('\\', '/', (string) mvc_tpl_current_theme_root()), '/');
        $emitKey = strtolower($contextRoot . '|' . $normalizedRelative);
        if ($normalizedRelative !== '' && isset($emitted[$emitKey]))
            return '';

        $safeAttrs = trim((string) $attrs);
        if ($safeAttrs !== '' && preg_match('/[<>]/', $safeAttrs))
            $safeAttrs = '';

        $isPageStyle = (bool) preg_match('~^Styles/(?:Main|Pages|Profiles|Entries)/~i', $normalizedRelative);
        if ($isPageStyle && stripos($safeAttrs, 'data-zonely-page-style') === false) {
            $safeAttrs = trim($safeAttrs . ' data-zonely-page-style="1"');
        }
        $isAdminSpaPageStyle = $isPageStyle &&
            preg_match('~/Admin(?:/|$)~i', $contextRoot) &&
            (string) ($_SERVER['HTTP_X_ZONELY_SPA'] ?? '') === '1';
        if ($isAdminSpaPageStyle && stripos($safeAttrs, 'data-zonely-style-bundle=') === false) {
            $safeAttrs = trim($safeAttrs . ' data-zonely-style-bundle="page"');
        }

        $idSlug = strtolower(trim(preg_replace('/[^A-Za-z0-9_-]+/', '-', preg_replace('/\.php$/i', '', $normalizedRelative)), '-'));
        if ($idSlug === '')
            $idSlug = 'theme-style';
        $styleId = 'zonely-css-' . $idSlug . '-' . substr(hash('sha1', $normalizedRelative), 0, 8);
        $hasId = (bool) preg_match('/(?:^|\s)id\s*=\s*(["\']).*?\1/i', $safeAttrs);
        $ownerTheme = function_exists('mvc_theme_current_name') ? (string) mvc_theme_current_name() : (string) ($GLOBALS['themeName'] ?? 'Default');
        $ownerTheme = preg_replace('/[^A-Za-z0-9_-]/', '', $ownerTheme);
        if ($ownerTheme === '')
            $ownerTheme = 'Default';

        if ($normalizedRelative !== '')
            $emitted[$emitKey] = true;

        $normalizedContextRoot = str_replace('\\', '/', $contextRoot);
        $forceInline = (bool) preg_match(
            '~/(?:Views/Themes/Drawers|Admin/AdminDrawers)(?:/|$)~i',
            $normalizedContextRoot
        );
        $inline = $forceInline || mvc_theme_inline_public_assets();
        $capture = !$inline && !empty($GLOBALS['__zonely_theme_request_bundle_capture']);
        $protection = mvc_theme_protection_policy($relative, 'css');
        if (empty($protection['authorized']) && !empty($protection['encryptionEnabled'])) {
            throw new RuntimeException(\mvc_i18n_label('ui_f30a3f9e2fb4fdbb'));
        }

        $volatile = false;
        if ($capture) {
            $volatile = function_exists('mvc_theme_asset_request_volatile')
                ? mvc_theme_asset_request_volatile($relative, 'css', 'style')
                : false;
            if (!empty($protection['apply']) && empty($protection['encode']))
                $volatile = true;
        }

        if ($capture && mvc_public_shop_static_assets()) {
            $rawStyle = mvc_theme_plain_asset_source($relative, 'css');
            if (preg_match('/%[a-z][a-z0-9_]*%/', $rawStyle))
                $volatile = true;
            if ($volatile) {
                $inline = true;
                $capture = false;
            }
        }

        if ($capture && $volatile) {
            $renderCacheKey = mvc_theme_volatile_style_render_cache_key($relative, $scope, $protection);
            $renderCacheHit = false;
            $source = mvc_theme_memory_cache_fetch($renderCacheKey, $renderCacheHit);
            if (!$renderCacheHit) {
                $source = mvc_theme_plain_style_source($relative, $scope);
                if (!empty($protection['apply'])) {
                    $source = \Zonely\MVC\Workspace\Services\ThemeProtectionService::transformSource($source, 'css', $protection, $relative, 'style');
                }
                mvc_theme_memory_cache_store($renderCacheKey, $source, 120);
            }
            if (!empty($protection['encode'])) {
                $loader = \Zonely\MVC\Workspace\Services\ThemeProtectionService::encodedLoader(
                    $source, 'css', $protection, $relative, 'style',
                    array('id' => $styleId, 'pageStyle' => $isPageStyle, 'staticStyle' => true)
                );
                $snapshotUrl = mvc_theme_snapshot_asset_url($loader, 'js', $relative, 'protected-style');
                if ($snapshotUrl !== '') {
                    return '<script src="' . mvc_e($snapshotUrl) . '" data-zonely-protected-style-loader="1" data-zonely-theme-script="1" data-zonely-spa-replay="1" data-zonely-volatile-style="1" data-zonely-theme-owner="' . mvc_e($ownerTheme) . '" data-zonely-source="' . mvc_e($normalizedRelative) . '"></script>';
                }
            } else {
                $snapshotUrl = mvc_theme_snapshot_asset_url($source, 'css', $relative, 'style');
                if ($snapshotUrl !== '') {
                    return '<link rel="stylesheet"'
                        . (!$hasId ? ' id="' . mvc_e($styleId) . '"' : '')
                        . ' href="' . mvc_e($snapshotUrl) . '"'
                        . ' data-zonely-theme-style="1" data-zonely-static-style="1" data-zonely-volatile-style="1"'
                        . ' data-zonely-theme-owner="' . mvc_e($ownerTheme) . '"'
                        . ' data-zonely-source="' . mvc_e($normalizedRelative) . '"'
                        . ($safeAttrs !== '' ? ' ' . $safeAttrs : '')
                        . '>';
                }
            }
        }

        if ($capture && !$volatile) {
            if (!empty($protection['encode'])) {
                $url = mvc_theme_request_asset_register($relative, 'js', '', 'style', false, array(
                    'protected' => true,
                    'sourceKind' => 'css',
                    'styleMeta' => array('id' => $styleId, 'pageStyle' => $isPageStyle, 'staticStyle' => true),
                ));
                return '<script src="' . mvc_e($url) . '" data-zonely-protected-style-loader="1" data-zonely-theme-script="1" data-zonely-spa-replay="1" data-zonely-theme-owner="' . mvc_e($ownerTheme) . '" data-zonely-source="' . mvc_e($normalizedRelative) . '"></script>';
            }

            $url = mvc_theme_request_asset_register($relative, 'css', '', 'style', false, array('sourceKind' => 'css'));
            return '<link rel="stylesheet"'
                . (!$hasId ? ' id="' . mvc_e($styleId) . '"' : '')
                . ' href="' . mvc_e($url) . '"'
                . ' data-zonely-theme-style="1"'
                . ' data-zonely-theme-owner="' . mvc_e($ownerTheme) . '"'
                . ' data-zonely-source="' . mvc_e($normalizedRelative) . '"'
                . ' data-zonely-static-style="1"'
                . ($safeAttrs !== '' ? ' ' . $safeAttrs : '')
                . '>';
        }

        $rawBase = null;
        $source = null;
        if ($inline &&
                !$forceInline &&
                $normalizedRelative === 'Styles/Global/developer.php' &&
                $safeAttrs === 'id="zonely-developer-ui"' &&
                preg_match('~/Files/Src/Views/Themes/[^/]+$~iD', $contextRoot) &&
                empty($protection['apply']) &&
                empty($protection['encode']) &&
                empty($protection['protectedDelivery']) &&
                empty($protection['encryptionEnabled'])) {
            $rawBase = mvc_theme_plain_asset_source($relative, 'css');
            $prepared = mvc_storefront_prepared_base_style($ownerTheme, $rawBase);
            if ($prepared === null && strcasecmp($ownerTheme, 'Ovrix') === 0 && mvc_request_domain() === 'ghostcraft.com.tr') {
                $source = mvc_theme_plain_style_source($relative, $scope, $rawBase);
                $url = mvc_ghostcraft_base_style_url($source);
                if ($url !== '')
                    $prepared = [$url, 'sha256-' . base64_encode(hash('sha256', $source, true))];
            }
            if ($prepared !== null) {
                [$url, $integrity] = $prepared;
                return '<link rel="stylesheet" href="' . mvc_e($url) . '"'
                    . (!$hasId ? ' id="' . mvc_e($styleId) . '"' : '')
                    . ' integrity="' . $integrity . '"'
                    . ' data-zonely-cached-base="1"'
                    . ' data-zonely-theme-style="1" data-zonely-static-style="1" data-zonely-volatile-style="1"'
                    . ' data-zonely-theme-owner="' . mvc_e($ownerTheme) . '"'
                    . ' data-zonely-source="' . mvc_e($normalizedRelative) . '"'
                    . ($safeAttrs !== '' ? ' ' . $safeAttrs : '') . '>';
            }
        }

        $source ??= mvc_theme_plain_style_source($relative, $scope, $rawBase);
        if (!empty($protection['apply'])) {
            $source = \Zonely\MVC\Workspace\Services\ThemeProtectionService::transformSource($source, 'css', $protection, $relative, 'style');
        }

        if ($inline || $capture) {
            if (!empty($protection['encode'])) {
                $loader = \Zonely\MVC\Workspace\Services\ThemeProtectionService::encodedLoader(
                    $source,
                    'css',
                    $protection,
                    $relative,
                    'style',
                    array('id' => $styleId, 'pageStyle' => $isPageStyle, 'staticStyle' => true)
                );
                return '<script data-zonely-protected-style-loader="1" data-zonely-theme-script="1" data-zonely-spa-replay="1" data-zonely-volatile-style="1" data-zonely-theme-owner="' . mvc_e($ownerTheme) . '" data-zonely-source="' . mvc_e($normalizedRelative) . '">'
                    . mvc_theme_inline_script_payload($loader)
                    . '</script>';
            }

            return '<style'
                . (!$hasId ? ' id="' . mvc_e($styleId) . '"' : '')
                . ' data-zonely-theme-inline="1" data-zonely-static-style="1" data-zonely-volatile-style="1" data-zonely-theme-owner="' . mvc_e($ownerTheme) . '"'
                . ($safeAttrs !== '' ? ' ' . $safeAttrs : '')
                . '>' . $source . '</style>';
        }

        if (!empty($protection['encode'])) {
            $url = mvc_theme_publish_protected_loader($relative, 'css', $source, 'style', $protection, array('id' => $styleId, 'pageStyle' => $isPageStyle, 'staticStyle' => true));
            return '<script src="' . mvc_e($url) . '" data-zonely-protected-style-loader="1" data-zonely-theme-script="1" data-zonely-spa-replay="1" data-zonely-theme-owner="' . mvc_e($ownerTheme) . '" data-zonely-source="' . mvc_e($normalizedRelative) . '"></script>';
        }
        if (!empty($protection['apply'])) {
            $url = mvc_theme_publish_plain_asset($relative, 'css', $source, 'style', true);
        } else {
            $url = mvc_theme_publish_plain_asset($relative, 'css', $source, 'style');
        }
        return '<link rel="stylesheet"'
            . (!$hasId ? ' id="' . mvc_e($styleId) . '"' : '')
            . ' href="' . mvc_e($url) . '"'
            . ' data-zonely-theme-style="1"'
            . ' data-zonely-theme-owner="' . mvc_e($ownerTheme) . '"'
            . ' data-zonely-source="' . mvc_e($normalizedRelative) . '"'
            . ' data-zonely-static-style="1"'
            . ($safeAttrs !== '' ? ' ' . $safeAttrs : '')
            . '>';
    }
}

if (!function_exists('mvc_currency_code')) {
    function mvc_currency_code($code, $fallback = 'TRY')
    {
        $code = strtoupper(trim((string) $code));
        $code = preg_replace('/[^A-Z0-9_-]/', '', $code);
        if ($code === '') {
            $code = strtoupper(trim((string) $fallback));
        }
        return $code !== '' ? $code : 'TRY';
    }
}

if (!function_exists('mvc_currency_symbol')) {
    function mvc_currency_symbol($code, $symbol = '')
    {
        $code = mvc_currency_code($code);
        $symbol = html_entity_decode(trim((string) $symbol), ENT_QUOTES | ENT_HTML5, 'UTF-8');

        if ($code === 'TRY') {
            return "\u{20BA}";
        }

        if ($symbol === '' || $symbol === '?') {
            return $code;
        }

        return $symbol;
    }
}

if (!function_exists('mvc_currency_normalize_row')) {
    function mvc_currency_normalize_row($row, $fallbackCode = 'TRY')
    {
        $row = is_array($row) ? $row : array();
        $code = mvc_currency_code($row['code'] ?? $fallbackCode, $fallbackCode);
        $row['code'] = $code;
        $row['symbol'] = mvc_currency_symbol($code, $row['symbol'] ?? '');
        return $row;
    }
}

if (!function_exists('mvc_endpoint_url')) {
    function mvc_endpoint_url($key)
    {
        static $map = null;
        if ($map === null) {
            $file = dirname(__DIR__) . '/Config/endpoints.php';
            $map = is_file($file) ? (array) require $file : array();
        }
        $key = (string) $key;
        if (!isset($map[$key]['public'])) {
            throw new RuntimeException('MVC endpoint not found: ' . $key);
        }
        $url = '/Files/Src/MVC/Http/Endpoints/' . rawurlencode((string) $map[$key]['public']);
        if (!empty($map[$key]['drawer'])) {
            $contextRoot = str_replace('\\', '/', (string) mvc_tpl_current_theme_root());
            $isAdminDrawerContext = (bool) preg_match('~/Admin(?:/|$)~', $contextRoot);
            if ($isAdminDrawerContext) {
                $url .= '?scope=admin';
            }
        }
        return $url;
    }
}

if (!function_exists('mvc_theme_icon')) {
    function mvc_theme_icon($relative)
    {
        $relative = ltrim(str_replace('\\', '/', (string) $relative), '/');
        if ($relative === '' || strpos($relative, '..') !== false || !preg_match('/^[A-Za-z0-9._\/-]+$/', $relative)) {
            throw new RuntimeException('Invalid MVC theme icon path.');
        }
        return mvc_theme_plain_asset_source('Icons/' . $relative . '.php', 'icon');
    }
}

if (!function_exists('mvc_plain_description')) {
    function mvc_plain_description($value)
    {
        $text = html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('~<(script|style)\b[^>]*>.*?</\1\s*>~is', '', $text);
        $text = preg_replace('~<br\s*/?>|</(?:p|div|li|h[1-6])\s*>~i', "\n", $text);
        $text = strip_tags($text);
        $text = preg_replace('/[\t ]+/', ' ', $text);
        $text = preg_replace('/\n\s*\n+/', "\n\n", trim($text));
        return nl2br(htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
    }
}
