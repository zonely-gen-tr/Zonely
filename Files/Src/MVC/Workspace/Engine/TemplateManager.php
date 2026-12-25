<?php
require_once __DIR__.'/../../I18n/Runtime.php';

if (!class_exists('ZonelyTemplateManager')) {
class ZonelyTemplateManager
    {
        private $root;
        private $templatesRoot;
        private $sourceRoots = [];
        private $adminRoots = [];
        private $allowedExtensions = [];
        private $baseCache = null;
        private $adminBaseCache = null;
        private $hasMbString = false;
        private $recentMirrorSyncChecked = [];

         
        private $disallowedFunctions = [
            'curl_exec',
            'curl_init',
            'curl_multi_exec',
            'curl_multi_init',
            'curl_setopt',
            'curl_setopt_array',
            'curl_multi_add_handle',
            'curl_multi_close',
            'eval',
            'assert',
            'shell_exec',
            'system',
            'proc_open',
            'popen',
            'passthru',
            'exec',
            'pcntl_exec',
            'base64_decode',
            'gzinflate',
            'gzdecode',
            'gzuncompress',
            'str_rot13',
            'create_function',
            'fsockopen',
            'pfsockopen',
            'stream_socket_client',
            'ftp_connect',
            'ftp_ssl_connect',
            'ftp_login',
            'ftp_put',
            'ftp_get',
            'ftp_nb_put',
            'ftp_nb_get',
            'ssh2_connect',
            'ssh2_exec',
            'ssh2_shell',
            'ssh2_scp_send',
            'ssh2_scp_recv',
            'ssh2_sftp',
            'file_put_contents',
            'fopen',
            'fwrite',
            'fputs',
            'copy',
            'rename',
            'unlink',
            'mkdir',
            'rmdir',
            'symlink',
            'link',
            'touch',
            'chmod',
            'chown',
            'chgrp',
            'move_uploaded_file',
            'phpinfo',
            'dl',
            'ioncube_loader_iversion',
            'ioncube_loader_version',
            'getenv',
            'putenv',
            'apache_getenv',
            'get_cfg_var'
        ];

        public function __construct($rootPath)
        {
            $this->root = rtrim((string) $rootPath, DIRECTORY_SEPARATOR);
            $this->templatesRoot = $this->root . '/Files/Templates';
            $this->sourceRoots = [
                'Views' => [
                    $this->root . '/Files/Src/Views',
                ],
                'ThemeSettings' => [
                    $this->root . '/Files/Src/Admin/Styles/ThemeSettings'
                ]
            ];
            $this->adminRoots = [
                $this->root . '/Files/Src/Admin'
            ];
            $registerAdminRoot = function ($path) {
                $path = (string)$path;
                if ($path !== '' && is_dir($path)) {
                    $this->adminRoots[] = $path;
                }
            };
            $legacyViews = $this->root . '/Files/Views';
            if (is_dir($legacyViews)) {
                $this->sourceRoots['Views'][] = $legacyViews;
            }
            $sharedViews = $this->root . '/Files/Templates/_shared/Views';
            if (is_dir($sharedViews)) {
                $this->sourceRoots['Views'][] = $sharedViews;
            }
            $legacyAdmin = $this->root . '/Files/Admin';
            $registerAdminRoot($legacyAdmin);


            $normalizedRoots = [];
            $dedupedAdminRoots = [];
            foreach ($this->adminRoots as $adminRootCandidate) {
                $key = strtolower(str_replace('\\', '/', rtrim((string)$adminRootCandidate, '/\\')));
                if ($key === '' || isset($normalizedRoots[$key])) {
                    continue;
                }
                $normalizedRoots[$key] = true;
                $dedupedAdminRoots[] = $adminRootCandidate;
            }
            $this->adminRoots = $dedupedAdminRoots;
            if (!is_dir($this->templatesRoot)) {
                @mkdir($this->templatesRoot, 0775, true);
            }
            $this->allowedExtensions = ['php', 'htm', 'html', 'css', 'js', 'json', 'xml', 'txt', 'ini', 'yml', 'yaml', 'twig'];
            $this->hasMbString = function_exists('mb_strtolower');
        }

        public function getTemplatesRoot()
        {
            return $this->templatesRoot;
        }

        public function sanitizeDomain($domain)
        {
            $domain = trim((string) $domain);
            if ($domain === '') {
                return '';
            }
            if (strpos($domain, ',') !== false) {
                $parts = explode(',', $domain);
                $domain = trim((string)($parts[0] ?? ''));
            }
            $domain = preg_replace('~^https?://~i', '', $domain);
            $domain = preg_replace('~^//~', '', $domain);
            $domain = preg_replace('~/.*$~', '', $domain);
            $domain = preg_replace('~:\d+$~', '', $domain);
            $domain = strtolower($domain);
            $domain = preg_replace('~^www\.~', '', $domain);
            return preg_replace('/[^a-z0-9\.\-]/', '', $domain);
        }

        private function baseThemeName()
        {
            if (function_exists('mvc_theme_base_name')) {
                try { return (string) mvc_theme_base_name(); } catch (\Throwable $e) {}
            }
            $roots = array($this->root . '/Files/Src/Views/Themes', $this->root . '/Files/Views/Themes');
            $fallback = '';
            foreach ($roots as $root) {
                if (!is_dir($root)) continue;
                foreach ((array) @scandir($root) as $entry) {
                    if ($entry === '.' || $entry === '..' || strcasecmp($entry, 'Drawers') === 0) continue;
                    $safe = preg_replace('/[^a-zA-Z0-9_\-]/', '', (string)$entry);
                    if ($safe === '' || !is_dir($root . '/' . $safe)) continue;
                    if ($fallback === '') $fallback = $safe;
                    $manifest = is_file($root . '/' . $safe . '/theme.json') ? json_decode((string)@file_get_contents($root . '/' . $safe . '/theme.json'), true) : array();
                    $source = is_array($manifest) ? strtolower(trim((string)($manifest['source'] ?? ''))) : '';
                    if (in_array($source, array('created','zip','domain','custom'), true)) continue;
                    if (!empty($manifest['base']) || strtolower((string)($manifest['role'] ?? '')) === 'base' || trim((string)($manifest['extends'] ?? '')) === '') return $safe;
                }
            }
            return $fallback;
        }

        public function sanitizeThemeName($themeName, $allowEmpty = false)
        {
            $themeName = trim((string)$themeName);
            $themeName = preg_replace('/[^a-zA-Z0-9_\-]/', '', $themeName);
            if ($themeName === '' && $allowEmpty) {
                return '';
            }
            return $themeName !== '' ? $themeName : $this->baseThemeName();
        }

        public function getActiveThemeName()
        {
            global $getSettings;

            if (class_exists('Zonely\MVC\Services\ThemeLocator')) {
                try {
                    $domain = class_exists('Zonely\MVC\Workspace\Core\Runtime')
                        ? \Zonely\MVC\Workspace\Core\Runtime::domain()
                        : null;
                    $locator = new \Zonely\MVC\Services\ThemeLocator($this->root, $domain);
                    return $this->sanitizeThemeName($locator->activeThemeName(
                        isset($getSettings) && is_array($getSettings) ? $getSettings : array(),
                        $_COOKIE
                    ));
                } catch (\Throwable $ignore) {
                }
            }

            return $this->baseThemeName();
        }

        public function resolveThemeFilter($themeName = null)
        {
            if ($themeName === null) {
                return $this->getActiveThemeName();
            }
            $themeName = trim((string)$themeName);
            if ($themeName === '') {
                return $this->getActiveThemeName();
            }
            $lower = strtolower($themeName);
            if ($lower === 'all' || $lower === '*') {
                return '';
            }
            return $this->sanitizeThemeName($themeName);
        }

        public function listAvailableThemes()
        {
            $themes = [];
            $coreRoots = [
                $this->root . '/Files/Src/Views/Themes',
                $this->root . '/Files/Views/Themes'
            ];
            $sharedThemes = $this->root . '/Files/Templates/_shared/Views/Themes';

            $rawDomain = '';
            global $getSettings;
            if (isset($getSettings) && is_array($getSettings)) {
                $rawDomain = (string)($getSettings['siteURL'] ?? ($getSettings['siteurl'] ?? ''));
            }
            if ($rawDomain === '') $rawDomain = (string)($_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? 'localhost'));
            $domain = $this->sanitizeDomain($rawDomain);
            if ($domain === '') $domain = 'localhost';
            $domainThemes = $this->root . '/Files/Templates/' . $domain . '/Views/Themes';

            foreach ($coreRoots as $themesRoot) {
                if (!is_dir($themesRoot)) continue;
                foreach (scandir($themesRoot) as $entry) {
                    if ($entry === '.' || $entry === '..' || strcasecmp($entry, 'Drawers') === 0) continue;
                    $full = $themesRoot . '/' . $entry;
                    if (!is_dir($full)) continue;
                    $safe = $this->sanitizeThemeName($entry, true);
                    if ($safe === '') continue;
                    $manifest = is_file($full . '/theme.json') ? json_decode((string) @file_get_contents($full . '/theme.json'), true) : array();
                    $source = is_array($manifest) ? strtolower(trim((string)($manifest['source'] ?? ''))) : '';
                    if (in_array($source, array('created', 'zip', 'domain', 'custom'), true)) continue;
                    $themes[$safe] = $safe;
                }
            }

            if (is_dir($sharedThemes)) {
                foreach (scandir($sharedThemes) as $entry) {
                    if ($entry === '.' || $entry === '..' || strcasecmp($entry, 'Drawers') === 0) continue;
                    $full = $sharedThemes . '/' . $entry;
                    if (!is_dir($full)) continue;
                    $safe = $this->sanitizeThemeName($entry, true);
                    if ($safe === '') continue;
                    $manifest = is_file($full . '/theme.json') ? json_decode((string) @file_get_contents($full . '/theme.json'), true) : array();
                    $isPublic = is_array($manifest) && (!empty($manifest['public']) || strtolower((string)($manifest['visibility'] ?? '')) === 'public');
                    if ($isPublic) $themes[$safe] = $safe;
                }
            }

            if (is_dir($domainThemes)) {
                foreach (scandir($domainThemes) as $entry) {
                    if ($entry === '.' || $entry === '..' || strcasecmp($entry, 'Drawers') === 0) continue;
                    $full = $domainThemes . '/' . $entry;
                    if (!is_dir($full)) continue;
                    $safe = $this->sanitizeThemeName($entry, true);
                    if ($safe === '') continue;
                    $manifest = is_file($full . '/theme.json') ? json_decode((string) @file_get_contents($full . '/theme.json'), true) : array();
                    $owner = is_array($manifest) ? strtolower(trim((string)($manifest['ownerDomain'] ?? $manifest['domain'] ?? ''))) : '';
                    $source = is_array($manifest) ? strtolower(trim((string)($manifest['source'] ?? ''))) : '';
                    $ownedCustom = ($owner !== '' && $owner === strtolower($domain)) || in_array($source, array('created', 'zip', 'domain', 'custom'), true);
                    $isPrivate = is_array($manifest) && !empty($manifest) && empty($manifest['public'])
                        && strtolower((string)($manifest['visibility'] ?? 'private')) !== 'public' && $ownedCustom;
                    if ($isPrivate) $themes[$safe] = $safe;
                }
            }

            $activeTheme = $this->getActiveThemeName();
            if ($activeTheme !== '') $themes[$activeTheme] = $activeTheme;
            $baseTheme = $this->baseThemeName();
            if ($baseTheme !== '') $themes[$baseTheme] = $baseTheme;
            ksort($themes, SORT_NATURAL | SORT_FLAG_CASE);
            return array_values($themes);
        }

        public function extractThemeFromRelative($relativePath)
        {
            if (preg_match('~^Views/Themes/([^/]+)/~', (string)$relativePath, $match)) {
                return $this->sanitizeThemeName($match[1]);
            }
            return null;
        }

        public function isAllowedForTheme($relativePath, $themeName)
        {
            $themeName = $this->sanitizeThemeName($themeName);
            $relativePath = $this->normalizeRelativePath($relativePath);
            $pathTheme = $this->extractThemeFromRelative($relativePath);
            if ($pathTheme === null) {
                return true;
            }
            return strcasecmp($pathTheme, $themeName) === 0;
        }

        public function replaceThemeInRelative($relativePath, $targetTheme)
        {
            $targetTheme = $this->sanitizeThemeName($targetTheme);
            $relativePath = $this->normalizeRelativePath($relativePath);
            if ($relativePath === '') {
                return $relativePath;
            }
            return preg_replace('~^(Views/Themes/)[^/]+/~', '$1' . $targetTheme . '/', $relativePath, 1);
        }

        private function normalizeRelativePath($relativePath)
        {
            $relativePath = str_replace('\\', '/', (string) $relativePath);
            $relativePath = preg_replace('~^/+~', '', $relativePath);
            $segments = explode('/', $relativePath);
            $safeSegments = [];
            foreach ($segments as $segment) {
                if ($segment === '' || $segment === '.') {
                    continue;
                }
                if ($segment === '..') {
                    array_pop($safeSegments);
                    continue;
                }
                $safeSegments[] = $segment;
            }
            return implode('/', $safeSegments);
        }

        private function toLower($value)
        {
            return $this->hasMbString ? mb_strtolower($value, 'UTF-8') : strtolower($value);
        }

        private function displayPath($relativePath)
        {
            $relativePath = $this->normalizeRelativePath($relativePath);
            if ($relativePath === '') {
                return '';
            }
            return preg_replace('/\.php$/i', '', $relativePath);
        }

        private function displayName($relativePath)
        {
            $base = basename($this->normalizeRelativePath($relativePath));
            if ($base === '') {
                return '';
            }
            return preg_replace('/\.php$/i', '', $base);
        }

        private function isAllowedExtension($filename)
        {
            $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            if ($extension === '') {
                return true;
            }
            return in_array($extension, $this->allowedExtensions, true);
        }

        private function collectBaseFiles()
        {
            if ($this->baseCache !== null) {
                return $this->baseCache;
            }

            $files = [];
            $seen = [];
            foreach ($this->sourceRoots as $prefix => $roots) {
                foreach ((array) $roots as $root) {
                    if (!is_dir($root)) {
                        continue;
                    }
                    $iterator = new \RecursiveIteratorIterator(
                        new \RecursiveDirectoryIterator($root, \RecursiveDirectoryIterator::SKIP_DOTS),
                        \RecursiveIteratorIterator::SELF_FIRST
                    );

                    foreach ($iterator as $item) {
                        if (!$item->isFile()) {
                            continue;
                        }
                        $filename = $item->getFilename();
                        if ($filename === '' || $filename[0] === '.') {
                            continue;
                        }
                        if (!$this->isAllowedExtension($filename)) {
                            continue;
                        }
                        $absolutePath = $item->getPathname();
                        $relativePart = substr($absolutePath, strlen($root));
                        $relativePart = str_replace('\\', '/', $relativePart);
                        $relative = $this->normalizeRelativePath($prefix . '/' . $relativePart);
                        if ($relative === '') {
                            continue;
                        }
                        if (isset($seen[$relative])) {
                            continue;
                        }
                        $seen[$relative] = true;
                        $files[] = [
                            'relative' => $relative,
                            'path' => $absolutePath,
                            'basename' => $item->getBasename()
                        ];
                    }
                }
            }

            usort($files, function ($a, $b) {
                return strcmp($a['relative'], $b['relative']);
            });

            $this->baseCache = $files;
            return $this->baseCache;
        }

        private function normalizeAdminRelativePath($relativePath)
        {
            $relative = $this->normalizeRelativePath($relativePath);
            if ($relative === '') {
                return '';
            }
            if (stripos($relative, 'Drawers/') === 0) {
                return 'Admin/Drawers/' . substr($relative, strlen('Drawers/'));
            }
            if (stripos($relative, 'Admin/') === 0) {
                return 'Admin/' . substr($relative, strlen('Admin/'));
            }
            return 'Admin/' . ltrim($relative, '/');
        }

        private function adminRootRelativePrefix($adminRoot)
        {
            $adminRootNorm = strtolower(str_replace('\\', '/', rtrim((string)$adminRoot, '/\\')));
            if ($adminRootNorm === '') {
                return '';
            }

            $drawerSuffixes = [
                '/files/controllers/drawers',
            ];
            foreach ($drawerSuffixes as $suffix) {
                if (substr($adminRootNorm, -strlen($suffix)) === $suffix) {
                    return 'Drawers/';
                }
            }
            return '';
        }

        private function collectAdminBaseFiles()
        {
            if ($this->adminBaseCache !== null) {
                return $this->adminBaseCache;
            }

            $files = [];
            $seen = [];

            foreach ($this->adminRoots as $adminRoot) {
                if (!is_dir($adminRoot)) {
                    continue;
                }
                $adminRootPrefix = $this->adminRootRelativePrefix($adminRoot);
                $iterator = new \RecursiveIteratorIterator(
                    new \RecursiveDirectoryIterator($adminRoot, \RecursiveDirectoryIterator::SKIP_DOTS),
                    \RecursiveIteratorIterator::SELF_FIRST
                );

                foreach ($iterator as $item) {
                    if (!$item->isFile()) {
                        continue;
                    }
                    $filename = $item->getFilename();
                    if ($filename === '' || $filename[0] === '.') {
                        continue;
                    }
                    if (!$this->isAllowedExtension($filename)) {
                        continue;
                    }

                    $absolutePath = $item->getPathname();
                    $relativePart = substr($absolutePath, strlen($adminRoot));
                    $relativePart = str_replace('\\', '/', $relativePart);
                    if (str_starts_with($relativePart, '/Styles/ThemeSettings/')) {
                        continue;
                    }
                    if ($adminRootPrefix !== '') {
                        $relativePart = $adminRootPrefix . ltrim((string)$relativePart, '/');
                    }
                    $relative = $this->normalizeAdminRelativePath($relativePart);
                    if ($relative === '') {
                        continue;
                    }
                    if (isset($seen[$relative])) {
                        continue;
                    }
                    $seen[$relative] = true;
                    $files[] = [
                        'relative' => $relative,
                        'path' => $absolutePath,
                        'basename' => $item->getBasename()
                    ];
                }
            }

            usort($files, function ($a, $b) {
                return strcmp($a['relative'], $b['relative']);
            });

            $this->adminBaseCache = $files;
            return $this->adminBaseCache;
        }

        public function listAdminTemplates($domain, $search = '')
        {
            $domain = $this->sanitizeDomain($domain);
            $search = trim((string)$search);
            $searchLower = $this->toLower($search);
            $templates = [];
            $changedCount = 0;

            foreach ($this->collectAdminBaseFiles() as $file) {
                if ($search !== '') {
                    $haystack = $this->toLower($file['relative'] . ' ' . $file['basename']);
                    if (strpos($haystack, $searchLower) === false) {
                        continue;
                    }
                }

                $hasChange = false;
                $changedAt = null;
                if ($domain !== '') {
                    $overridePath = $this->getOverridePath($domain, $file['relative']);
                    if ($overridePath && is_file($overridePath)) {
                        $hasChange = true;
                        $changedAt = date('d.m.Y H:i', filemtime($overridePath));
                        $changedCount++;
                    }
                }

                $templates[] = [
                    'path' => $file['relative'],
                    'displayPath' => $this->displayPath($file['relative']),
                    'name' => $this->displayName($file['relative']),
                    'basename' => $file['basename'],
                    'hasChange' => $hasChange,
                    'changedAt' => $changedAt
                ];
            }

            return [
                'templates' => $templates,
                'meta' => [
                    'domain' => $domain,
                    'total' => count($templates),
                    'changed' => $changedCount,
                    'scope' => 'admin'
                ]
            ];
        }

        public function resolveAdminBase($relativePath)
        {
            $relative = $this->normalizeAdminRelativePath($relativePath);
            if ($relative === '') {
                return null;
            }

            $extension = strtolower((string)pathinfo($relative, PATHINFO_EXTENSION));
            $candidates = [$relative];
            if ($extension === '') {
                $candidates[] = $relative . '.php';
            } elseif ($extension === 'tpl') {
                $withoutTpl = preg_replace('/\.tpl$/i', '', $relative);
                if (is_string($withoutTpl) && $withoutTpl !== '') {
                    $candidates[] = $withoutTpl;
                    $candidates[] = $withoutTpl . '.php';
                }
            }
            $candidates = array_values(array_unique(array_filter($candidates)));

            foreach ($candidates as $candidateRelative) {
                $candidateRelative = $this->normalizeAdminRelativePath($candidateRelative);
                if ($candidateRelative === '') {
                    continue;
                }
                $segments = explode('/', $candidateRelative);
                $prefix = array_shift($segments);
                if (strcasecmp((string)$prefix, 'Admin') !== 0) {
                    continue;
                }

                foreach ($this->adminRoots as $adminRoot) {
                    $adminRootPrefix = $this->adminRootRelativePrefix($adminRoot);
                    $segmentsForRoot = $segments;
                    if ($adminRootPrefix !== '') {
                        $prefixSegments = array_values(array_filter(explode('/', trim((string)$adminRootPrefix, '/')), 'strlen'));
                        $candidatePrefix = implode('/', array_slice($segmentsForRoot, 0, count($prefixSegments)));
                        if (strcasecmp($candidatePrefix, implode('/', $prefixSegments)) !== 0) {
                            continue;
                        }
                        $segmentsForRoot = array_slice($segmentsForRoot, count($prefixSegments));
                    }

                    $basePath = rtrim((string)$adminRoot, DIRECTORY_SEPARATOR);
                    if (!empty($segmentsForRoot)) {
                        $basePath .= DIRECTORY_SEPARATOR . implode(DIRECTORY_SEPARATOR, $segmentsForRoot);
                    }
                    $basePath = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $basePath);
                    if (is_file($basePath)) {
                        return [
                            'relative' => $candidateRelative,
                            'path' => $basePath
                        ];
                    }
                }
            }

            return null;
        }

        public function resolveBase($relativePath)
        {
            $relative = $this->normalizeRelativePath($relativePath);
            if ($relative === '') {
                return null;
            }
            $extension = strtolower((string)pathinfo($relative, PATHINFO_EXTENSION));
            $candidates = [$relative];
            if ($extension === '') {
                $candidates[] = $relative . '.php';
            } elseif ($extension === 'tpl') {
                $withoutTpl = preg_replace('/\.tpl$/i', '', $relative);
                if (is_string($withoutTpl) && $withoutTpl !== '') {
                    $candidates[] = $withoutTpl;
                    $candidates[] = $withoutTpl . '.php';
                }
            }
            $candidates = array_values(array_unique(array_filter($candidates)));

            foreach ($candidates as $candidateRelative) {
                $segments = explode('/', $candidateRelative);
                $prefix = array_shift($segments);
                if (!isset($this->sourceRoots[$prefix])) {
                    continue;
                }
                foreach ((array)$this->sourceRoots[$prefix] as $root) {
                    $basePath = rtrim($root, DIRECTORY_SEPARATOR);
                    if (!empty($segments)) {
                        $basePath .= DIRECTORY_SEPARATOR . implode(DIRECTORY_SEPARATOR, $segments);
                    }
                    $basePath = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $basePath);
                    if (is_file($basePath)) {
                        return [
                            'relative' => $candidateRelative,
                            'path' => $basePath
                        ];
                    }
                }
            }
            $adminResolved = $this->resolveAdminBase($relative);
            if ($adminResolved !== null) {
                return $adminResolved;
            }
            return null;
        }

        public function getActiveTemplate($domain, $relativePath, $themeName = null, $autoSync = true)
        {
            $domain = $this->sanitizeDomain($domain);
            $relative = $this->normalizeRelativePath($relativePath);
            if ($relative === '') {
                return null;
            }

            $baseInfo = $this->resolveBase($relative);
            if (!$baseInfo) {
                return null;
            }
            $themeFilter = $this->resolveThemeFilter($themeName);
            if ($themeFilter !== '' && !$this->isAllowedForTheme($baseInfo['relative'], $themeFilter)) {
                return null;
            }

            $overridePath = $this->getOverridePath($domain, $baseInfo['relative'], $autoSync);
            $hasOverride = $overridePath && is_file($overridePath);
            $activePath = $hasOverride ? $overridePath : $baseInfo['path'];

            if (!$activePath || !is_file($activePath)) {
                return null;
            }

            $content = @file_get_contents($activePath);
            if ($content === false) {
                return null;
            }

            return [
                'relative' => $baseInfo['relative'],
                'basePath' => is_file($baseInfo['path']) ? $baseInfo['path'] : null,
                'overridePath' => $hasOverride ? $overridePath : null,
                'hasOverride' => $hasOverride,
                'activePath' => $activePath,
                'content' => $content,
                'domain' => $domain,
                'theme' => $themeFilter
            ];
        }

        public function getConvertedTemplate($domain, $relativePath, $themeName = null, $autoSync = true)
        {
            $info = $this->getActiveTemplate($domain, $relativePath, $themeName, $autoSync);
            if (!$info) {
                return null;
            }
            $info['converted'] = $this->convertForDisplay($info['content'], $info['relative']);
            return $info;
        }
        public function getReferenceDisplayTemplate($domain, $relativePath, $themeName = null)
        {
            $domain = $this->sanitizeDomain($domain);
            $relativePath = $this->normalizeRelativePath($relativePath);

            $activeInfo = $this->getConvertedTemplate($domain, $relativePath, $themeName);
            $activeDisplay = ($activeInfo && isset($activeInfo['converted']))
                ? (string)$activeInfo['converted']
                : '';

            $baseInfo = $this->resolveBase($relativePath);
            $baseDisplay = '';
            $resolvedRelative = $relativePath;

            if ($baseInfo && !empty($baseInfo['relative']) && !empty($baseInfo['path']) && is_file($baseInfo['path'])) {
                $resolvedRelative = (string)$baseInfo['relative'];
                $baseContent = @file_get_contents($baseInfo['path']);
                if ($baseContent !== false) {
                    $baseDisplay = (string)$this->convertForDisplay((string)$baseContent, $resolvedRelative);
                }
            } elseif ($activeInfo && !empty($activeInfo['relative'])) {
                $resolvedRelative = (string)$activeInfo['relative'];
            }

            $activeScore = $this->countDisplayHiddenSegments($activeDisplay) + count($this->collectMainHiddenPayloads($activeDisplay));
            $baseScore   = $this->countDisplayHiddenSegments($baseDisplay) + count($this->collectMainHiddenPayloads($baseDisplay));

            if ($activeScore > 0) {
                $reference = $activeDisplay;
                $source = 'active';
            } elseif ($baseScore > 0) {
                $reference = $baseDisplay;
                $source = 'base';
            } else {
                $reference = $activeDisplay !== '' ? $activeDisplay : $baseDisplay;
                $source = $activeDisplay !== '' ? 'active-fallback' : 'base-fallback';
            }

            return [
                'relative' => $resolvedRelative,
                'converted' => (string)$reference,
                'source' => $source,
                'activeHiddenScore' => $activeScore,
                'baseHiddenScore' => $baseScore
            ];
        }
        private function normalizeSectionName($sectionName)
        {
            $sectionName = strtoupper(trim((string)$sectionName));
            $sectionName = preg_replace('/[^A-Z0-9_\-\.]/', '_', $sectionName);
            $sectionName = preg_replace('/_+/', '_', (string)$sectionName);
            return trim((string)$sectionName, '_');
        }

        private function getTemplateSectionDirectory($domain, $relativePath)
        {
            $domain = $this->sanitizeDomain($domain);
            if ($domain === '') {
                return '';
            }
            $relative = $this->normalizeRelativePath($relativePath);
            if ($relative === '') {
                return '';
            }

            $baseWithoutExt = preg_replace('/\.(php|tpl)$/i', '', $relative);
            $baseWithoutExt = is_string($baseWithoutExt) ? $baseWithoutExt : $relative;
            $baseWithoutExt = $this->normalizeRelativePath($baseWithoutExt);
            if ($baseWithoutExt === '') {
                return '';
            }

            return $this->getDomainRoot($domain) . '/.sections/' . $baseWithoutExt;
        }

        private function getTemplateSectionFilePath($domain, $relativePath, $sectionName)
        {
            $dir = $this->getTemplateSectionDirectory($domain, $relativePath);
            if ($dir === '') {
                return '';
            }
            $name = $this->normalizeSectionName($sectionName);
            if ($name === '' || $name === 'MAIN_TEMPLATE') {
                return '';
            }
            return $dir . '/' . $name . '.section.tpl';
        }

        private function extractDisplaySections($displayContent, $includeMain = false)
        {
            $displayContent = (string)$displayContent;
            if ($displayContent === '') {
                return [];
            }
            $sections = [];
            $pattern = '/<!--\s*ZONELY:SECTION\s+BEGIN\s+([A-Z0-9_\-\.]+)\s*-->([\s\S]*?)<!--\s*ZONELY:SECTION\s+END\s+\1\s*-->/i';
            if (!preg_match_all($pattern, $displayContent, $matches, PREG_SET_ORDER)) {
                return [];
            }
            foreach ($matches as $match) {
                $name = $this->normalizeSectionName($match[1] ?? '');
                if ($name === '') {
                    continue;
                }
                if (!$includeMain && $name === 'MAIN_TEMPLATE') {
                    continue;
                }
                $sections[$name] = [
                    'name' => $name,
                    'type' => 'BEGIN',
                    'content' => isset($match[2]) ? (string)$match[2] : ''
                ];
            }
            return array_values($sections);
        }

        private function syncTemplateSectionFiles($domain, $relativePath, $displayContent)
        {
            $domain = $this->sanitizeDomain($domain);
            if ($domain === '') {
                return;
            }
            $relativePath = $this->normalizeRelativePath($relativePath);
            if ($relativePath === '') {
                return;
            }

            $sections = $this->extractDisplaySections($displayContent, false);
            $sectionDir = $this->getTemplateSectionDirectory($domain, $relativePath);
            if ($sectionDir === '') {
                return;
            }

            if (!is_dir($sectionDir)) {
                @mkdir($sectionDir, 0775, true);
            }
            if (!is_dir($sectionDir)) {
                return;
            }

            $written = [];
            foreach ($sections as $section) {
                $name = isset($section['name']) ? (string)$section['name'] : '';
                if ($name === '' || $name === 'MAIN_TEMPLATE') {
                    continue;
                }
                $sectionContent = (string)($section['content'] ?? '');
                if (stripos($sectionContent, 'ZONELY:SECTION BEGIN') !== false || stripos($sectionContent, 'ZONELY:SECTION BLOCK') !== false) {
                    continue;
                }
                $path = $this->getTemplateSectionFilePath($domain, $relativePath, $name);
                if ($path === '') {
                    continue;
                }
                $written[strtolower($path)] = true;
                @file_put_contents($path, $this->stripDisplaySectionMarkers($sectionContent), LOCK_EX);
            }

            $existing = glob($sectionDir . '/*.section.tpl');
            if (is_array($existing)) {
                foreach ($existing as $filePath) {
                    $key = strtolower((string)$filePath);
                    if (isset($written[$key])) {
                        continue;
                    }
                    @unlink($filePath);
                }
            }
        }

        private function replaceDisplaySectionContent($displayContent, $sectionName, $sectionContent)
        {
            $displayContent = (string)$displayContent;
            $sectionName = $this->normalizeSectionName($sectionName);
            if ($displayContent === '' || $sectionName === '') {
                return [
                    'updated' => $displayContent,
                    'replaced' => false
                ];
            }

            $quoted = preg_quote($sectionName, '/');
            $pattern = '/(<!--\s*ZONELY:SECTION\s+BEGIN\s+' . $quoted . '\s*-->)([\s\S]*?)(<!--\s*ZONELY:SECTION\s+END\s+' . $quoted . '\s*-->)/i';
            $replaced = false;
            $updated = preg_replace_callback($pattern, function ($match) use (&$replaced, $sectionContent) {
                $replaced = true;
                $begin = isset($match[1]) ? (string)$match[1] : '';
                $end = isset($match[3]) ? (string)$match[3] : '';
                return $begin . (string)$sectionContent . $end;
            }, $displayContent, 1);

            if (!is_string($updated)) {
                $updated = $displayContent;
            }

            return [
                'updated' => $updated,
                'replaced' => $replaced
            ];
        }

        public function listTemplateSections($domain, $relativePath, $themeName = null)
        {
            $info = $this->getReferenceDisplayTemplate($domain, $relativePath, $themeName);
            if (!$info || !isset($info['converted'])) {
                return [
                    'sections' => [],
                    'meta' => [
                        'path' => '',
                        'domain' => $this->sanitizeDomain($domain),
                        'total' => 0
                    ]
                ];
            }

            $sections = $this->extractDisplaySections((string)$info['converted'], false);
            $relative = (string)$info['relative'];
            $domain = $this->sanitizeDomain($domain);
            $filteredSections = [];
            foreach ($sections as $section) {
                $name = $this->normalizeSectionName((string)($section['name'] ?? ''));
                $content = (string)($section['content'] ?? '');
                if ($name === '' || $name === 'MAIN_TEMPLATE') {
                    continue;
                }
                if (stripos($content, 'ZONELY:SECTION BEGIN') !== false || stripos($content, 'ZONELY:SECTION BLOCK') !== false) {
                    continue;
                }
                $filePath = $this->getTemplateSectionFilePath($domain, $relative, $name);
                $section['file'] = $filePath;
                $section['fileName'] = $filePath !== '' ? basename($filePath) : ($name . '.section.tpl');
                $filteredSections[] = $section;
            }

            return [
                'sections' => $filteredSections,
                'meta' => [
                    'path' => $relative,
                    'domain' => $domain,
                    'total' => count($filteredSections)
                ]
            ];
        }

        public function getTemplateSectionDisplay($domain, $relativePath, $sectionName, $themeName = null)
        {
            $sectionName = $this->normalizeSectionName($sectionName);
            if ($sectionName === '' || $sectionName === 'MAIN_TEMPLATE') {
                return null;
            }

            $info = $this->getConvertedTemplate($domain, $relativePath, $themeName);
            if (!$info || !isset($info['converted'])) {
                return null;
            }
            $relative = (string)$info['relative'];
            $display = (string)$info['converted'];
            $sections = $this->extractDisplaySections($display, false);
            $sectionMap = [];
            foreach ($sections as $section) {
                if (!isset($section['name'])) {
                    continue;
                }
                $sectionMap[$this->normalizeSectionName((string)$section['name'])] = (string)($section['content'] ?? '');
            }
            if (!isset($sectionMap[$sectionName])) {
                return null;
            }

            $filePath = $this->getTemplateSectionFilePath($domain, $relative, $sectionName);
            $sectionReferenceContent = (string)$sectionMap[$sectionName];
            $content = $sectionReferenceContent;
            if ($filePath !== '' && is_file($filePath)) {
                $read = @file_get_contents($filePath);
                if ($read !== false) {
                    $content = (string)$read;
                }
            }
            $content = $this->stripDisplaySectionMarkers($content);
            if ($this->hasHiddenSegmentLoss($content, $sectionReferenceContent)) {
                $content = $sectionReferenceContent;
            } elseif ($sectionReferenceContent !== '' && $this->containsMaskedHiddenToken($content)) {
                $content = $this->restoreMaskedHiddenSegments($content, $sectionReferenceContent);
            }

            return [
                'name' => $sectionName,
                'content' => $content,
                'path' => $relative,
                'domain' => $this->sanitizeDomain($domain),
                'file' => $filePath,
                'fileName' => $filePath !== '' ? basename($filePath) : ($sectionName . '.section.tpl')
            ];
        }

        public function saveTemplateSectionDisplay($domain, $relativePath, $sectionName, $sectionDisplayContent, $themeName = null)
        {
            $domain = $this->sanitizeDomain($domain);
            if ($domain === '') {
                throw new \InvalidArgumentException(_('Domain is required.'));
            }

            $sectionName = $this->normalizeSectionName($sectionName);
            if ($sectionName === '' || $sectionName === 'MAIN_TEMPLATE') {
                throw new \InvalidArgumentException(_('Section name is invalid.'));
            }

            $info = $this->getConvertedTemplate($domain, $relativePath, $themeName);
            if (!$info || !isset($info['converted'])) {
                throw new \InvalidArgumentException(_('Template could not be loaded.'));
            }
            $relative = (string)$info['relative'];
            $display = (string)$info['converted'];
            $sectionDisplayContent = $this->stripDisplaySectionMarkers((string)$sectionDisplayContent);

            $sections = $this->extractDisplaySections($display, false);
            $sectionReferenceContent = '';
            foreach ($sections as $section) {
                $name = $this->normalizeSectionName((string)($section['name'] ?? ''));
                if ($name !== $sectionName) {
                    continue;
                }
                $sectionReferenceContent = (string)($section['content'] ?? '');
                break;
            }
            $blockedSectionInput = $this->detectBlockedTemplateInput($sectionDisplayContent, $sectionReferenceContent);
            if ($blockedSectionInput !== null) {
                throw new \RuntimeException(sprintf(_('Direct executable template syntax is not allowed (%s).'), $blockedSectionInput));
            }
            if ($sectionReferenceContent !== '' && method_exists($this, 'attachCentralHiddenRefs')) {
                $sectionReferenceContent = $this->attachCentralHiddenRefs($domain, $sectionReferenceContent, $relative);
            }
            if ($display !== '' && method_exists($this, 'attachCentralHiddenRefs')) {
                $display = $this->attachCentralHiddenRefs($domain, $display, $relative);
            }
            if ($sectionReferenceContent !== '') {
                if ($this->hasHiddenSegmentLoss($sectionDisplayContent, $sectionReferenceContent)) {
                    $this->writeTemplateSaveLog('save_template_section_hidden_loss', [
                        'domain' => $domain,
                        'path' => $relative,
                        'section' => $sectionName,
                        'hiddenLoss' => $this->buildHiddenSegmentLossDebug($sectionDisplayContent, $sectionReferenceContent, 10)
                    ], $relative);
                    throw new \RuntimeException(_('Hidden backend blocks were removed in section content.'));
                }
                if ($this->containsMaskedHiddenToken($sectionDisplayContent)) {
                    $sectionDisplayContent = $this->restoreMaskedHiddenSegments($sectionDisplayContent, $sectionReferenceContent);
                }
            }
            $sectionDisplayContent = $this->prepareDisplayContentForSave(
                $sectionDisplayContent,
                $sectionReferenceContent
            );
            $replace = $this->replaceDisplaySectionContent($display, $sectionName, $sectionDisplayContent);
            if (empty($replace['replaced'])) {
                throw new \InvalidArgumentException(_('Section not found in template.'));
            }
            $updatedDisplay = isset($replace['updated']) ? (string)$replace['updated'] : $display;
            $updatedDisplay = $this->prepareDisplayContentForSave($updatedDisplay, $display);
            $rawContent = $this->convertFromDisplay($updatedDisplay, $display);

            if ($this->hasUnresolvedHiddenArtifacts($rawContent)) {
                throw new \RuntimeException(_('Hidden backend blocks could not be resolved during section save.'));
            }
            $blocked = $this->resolveUnsafeTemplateUsageForPath($rawContent, $relative);
            if ($blocked !== null) {
                $blockedLabel = $this->formatUnsafeUsageReason($blocked);
                if ($blockedLabel === '') {
                    $blockedLabel = $blocked;
                }
                if ($blockedLabel === '') {
                    $blockedLabel = $blocked;
                }
                $blockedLabel = $this->formatUnsafeUsageReason($blocked);
                if ($blockedLabel === '') {
                    $blockedLabel = $blocked;
                }
                throw new \InvalidArgumentException(sprintf(_('Disallowed keyword in template: %s'), $blockedLabel));
            }

            $saveResult = $this->saveTemplate($domain, $relative, $rawContent, $themeName);
            $this->syncTemplateSectionFiles($domain, $relative, $updatedDisplay);

            $sectionFile = $this->getTemplateSectionFilePath($domain, $relative, $sectionName);
            if ($sectionFile !== '') {
                @file_put_contents($sectionFile, $sectionDisplayContent, LOCK_EX);
            }

            return [
                'status' => 'success',
                'section' => $sectionName,
                'sectionFile' => $sectionFile,
                'template' => $relative,
                'result' => $saveResult
            ];
        }

        private function mirrorSyncStatePath($domain, $relativePath)
        {
            $domain = $this->sanitizeDomain($domain);
            $relativePath = $this->normalizeRelativePath($relativePath);
            if ($domain === '' || $relativePath === '') {
                return '';
            }
            $directory = rtrim((string)$this->templatesRoot, '/\\') . '/.sftp-state/' . $domain;
            return $directory . '/' . sha1(strtolower($relativePath)) . '.json';
        }

        private function mirrorContentHash($mirrorFile)
        {
            $mirrorFile = (string)$mirrorFile;
            if ($mirrorFile === '' || !is_file($mirrorFile)) {
                return '';
            }
            $hash = @hash_file('sha256', $mirrorFile);
            return is_string($hash) ? $hash : '';
        }

        private function mirrorStateMatches($domain, $relativePath, $mirrorFile)
        {
            $statePath = $this->mirrorSyncStatePath($domain, $relativePath);
            $mirrorHash = $this->mirrorContentHash($mirrorFile);
            if ($statePath === '' || $mirrorHash === '' || !is_file($statePath)) {
                return false;
            }
            $state = json_decode((string)@file_get_contents($statePath), true);
            if (!is_array($state) || !isset($state['mirrorHash']) || !hash_equals((string)$state['mirrorHash'], $mirrorHash)) {
                return false;
            }

            if (isset($state['origin']) && (string)$state['origin'] === 'browser-save'
                && !empty($state['overrideHash'])) {
                $domainSafe = $this->sanitizeDomain($domain);
                $relativeSafe = $this->normalizeRelativePath($relativePath);
                $override = rtrim((string)$this->templatesRoot, '/\\') . '/' . $domainSafe . '/' . ltrim($relativeSafe, '/');
                if (is_file($override)) {
                    $currentOverrideHash = @hash_file('sha256', $override);
                    if (is_string($currentOverrideHash) && $currentOverrideHash !== ''
                        && !hash_equals((string)$state['overrideHash'], $currentOverrideHash)) {
                        return false;
                    }
                }
            }
            return true;
        }

        private function rememberMirrorState($domain, $relativePath, $mirrorFile, $origin = 'runtime')
        {
            $statePath = $this->mirrorSyncStatePath($domain, $relativePath);
            $mirrorHash = $this->mirrorContentHash($mirrorFile);
            if ($statePath === '' || $mirrorHash === '') {
                return;
            }
            $directory = dirname($statePath);
            if (!is_dir($directory)) {
                @mkdir($directory, 0775, true);
            }
            if (!is_dir($directory)) {
                return;
            }
            @file_put_contents($statePath, json_encode([
                'domain' => $this->sanitizeDomain($domain),
                'path' => $this->normalizeRelativePath($relativePath),
                'mirrorHash' => $mirrorHash,
                'origin' => (string)$origin,
                'updatedAt' => date('c')
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
        }

        public function syncMirrorTemplate($domain, $relativePath, $themeName = null)
        { return ['status'=>'skipped','reason'=>'browser-only','synced'=>0]; }

        public function syncTemplateToMirror($domain, $relativePath, $themeName = null)
        { return ['status'=>'skipped','reason'=>'browser-only','synced'=>0]; }

        public function clearMirrorTemplate($domain, $relativePath, $themeName = null)
        { return ['status'=>'skipped','reason'=>'browser-only','synced'=>0]; }

        private function removeTemplateArtifactTree($targetPath, $allowedRoot, array &$stats)
        {
            $targetPath = rtrim(str_replace('\\', '/', (string)$targetPath), '/');
            $allowedRoot = rtrim(str_replace('\\', '/', (string)$allowedRoot), '/');
            if ($targetPath === '' || $allowedRoot === '') {
                return;
            }
            if (strpos($targetPath, $allowedRoot) !== 0) {
                $stats['errors'][] = 'path-outside-allowed-root:' . $targetPath;
                return;
            }
            $originalTargetPath = str_replace('/', DIRECTORY_SEPARATOR, $targetPath);
            if (!file_exists($originalTargetPath) && !is_link($originalTargetPath)) {
                return;
            }

            if (is_link($originalTargetPath) || is_file($originalTargetPath)) {
                @chmod($originalTargetPath, 0666);
                if (@unlink($originalTargetPath)) {
                    $stats['files']++;
                } else {
                    $stats['errors'][] = 'unlink-failed:' . $targetPath;
                }
                return;
            }

            if (!is_dir($originalTargetPath)) {
                return;
            }

            try {
                $iterator = new \RecursiveIteratorIterator(
                    new \RecursiveDirectoryIterator($originalTargetPath, \RecursiveDirectoryIterator::SKIP_DOTS),
                    \RecursiveIteratorIterator::CHILD_FIRST
                );
                foreach ($iterator as $item) {
                    $itemPath = $item->getPathname();
                    if ($item->isDir()) {
                        @chmod($itemPath, 0777);
                        if (@rmdir($itemPath)) {
                            $stats['dirs']++;
                        } else {
                            $stats['errors'][] = 'rmdir-failed:' . str_replace('\\', '/', (string)$itemPath);
                        }
                    } else {
                        @chmod($itemPath, 0666);
                        if (@unlink($itemPath)) {
                            $stats['files']++;
                        } else {
                            $stats['errors'][] = 'unlink-failed:' . str_replace('\\', '/', (string)$itemPath);
                        }
                    }
                }
            } catch (\Throwable $exception) {
                $stats['errors'][] = 'iterate-failed:' . $targetPath;
            }

            @chmod($originalTargetPath, 0777);
            if (@rmdir($originalTargetPath)) {
                $stats['dirs']++;
            } elseif (is_dir($originalTargetPath)) {
                $stats['errors'][] = 'rmdir-failed:' . $targetPath;
            }
        }

        public function clearSftpArtifactsForDomain($domain, $scope = 'all', $themeName = null)
        { return ['status'=>'skipped','reason'=>'browser-only','synced'=>0]; }

        public function listTemplates($domain, $search = '', $themeName = null)
        {
            $domain = $this->sanitizeDomain($domain);
            $search = trim((string) $search);
            $searchLower = $this->toLower($search);
            $themeFilter = $this->resolveThemeFilter($themeName);
            $templates = [];
            $changedCount = 0;

            foreach ($this->collectBaseFiles() as $file) {
                if ($themeFilter !== '' && !$this->isAllowedForTheme($file['relative'], $themeFilter)) {
                    continue;
                }
                if ($search !== '') {
                    $haystack = $this->toLower($file['relative'] . ' ' . $file['basename']);
                    if (strpos($haystack, $searchLower) === false) {
                        continue;
                    }
                }

                $hasChange = false;
                $changedAt = null;

                if ($domain !== '') {
                    $overridePath = $this->getOverridePath($domain, $file['relative']);
                    if ($overridePath && is_file($overridePath)) {
                        $hasChange = true;
                        $changedAt = date('d.m.Y H:i', filemtime($overridePath));
                        $changedCount++;
                    }
                }

                $templates[] = [
                    'path' => $file['relative'],
                    'displayPath' => $this->displayPath($file['relative']),
                    'name' => $this->displayName($file['relative']),
                    'basename' => $file['basename'],
                    'hasChange' => $hasChange,
                    'changedAt' => $changedAt
                ];
            }

            return [
                'templates' => $templates,
                'meta' => [
                    'domain' => $domain,
                    'total' => count($templates),
                    'changed' => $changedCount,
                    'theme' => $themeFilter
                ]
            ];
        }

        public function listChanges($domain, $search = '', $themeName = null)
        {
            $domain = $this->sanitizeDomain($domain);
            $search = trim((string) $search);
            $searchLower = $this->toLower($search);
            $themeFilter = $this->resolveThemeFilter($themeName);
            $changes = [];

            if ($domain === '') {
                return [
                    'changes' => [],
                    'meta' => [
                        'domain' => $domain,
                        'total' => 0,
                        'theme' => $themeFilter
                    ]
                ];
            }

            $domainRoot = $this->getDomainRoot($domain);
            if (!is_dir($domainRoot)) {
                return [
                    'changes' => [],
                    'meta' => [
                        'domain' => $domain,
                        'total' => 0,
                        'theme' => $themeFilter
                    ]
                ];
            }

            $normalizedRoot = str_replace('\\', '/', rtrim($domainRoot, DIRECTORY_SEPARATOR)) . '/';

            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($domainRoot, \RecursiveDirectoryIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::SELF_FIRST
            );

            foreach ($iterator as $item) {
                if (!$item->isFile()) {
                    continue;
                }
                $absolute = str_replace('\\', '/', $item->getPathname());
                $relative = ltrim(substr($absolute, strlen($normalizedRoot)), '/');
                $relative = $this->normalizeRelativePath($relative);
                if ($relative === '') {
                    continue;
                }
                $this->syncRecentMirrorOverride($domain, $relative, $themeFilter);
                clearstatcache(true, $absolute);
                if (!is_file($absolute)) {
                    continue;
                }
                $segments = explode('/', $relative);
                if (empty($segments) || !isset($this->sourceRoots[$segments[0]])) {
                    continue;
                }
                if ($themeFilter !== '' && !$this->isAllowedForTheme($relative, $themeFilter)) {
                    continue;
                }
                if ($search !== '') {
                    $haystack = $this->toLower($relative);
                    if (strpos($haystack, $searchLower) === false) {
                        continue;
                    }
                }
                $baseInfo = $this->resolveBase($relative);
                $changes[] = [
                    'path' => $relative,
                    'displayPath' => $this->displayPath($relative),
                    'name' => $this->displayName($relative),
                    'basename' => basename($relative),
                    'changedAt' => date('d.m.Y H:i', (int)@filemtime($absolute)),
                    'size' => (int)@filesize($absolute),
                    'existsInBase' => $baseInfo !== null
                ];
            }

            usort($changes, function ($a, $b) {
                return strcmp($a['path'], $b['path']);
            });

            return [
                'changes' => $changes,
                'meta' => [
                    'domain' => $domain,
                    'total' => count($changes),
                    'theme' => $themeFilter
                ]
            ];
        }

        public function listOutdatedTemplates($domain, $search = '', $themeName = null)
        {
            $list = $this->listTemplates($domain, $search, $themeName);
            $templates = [];
            $items = isset($list['templates']) && is_array($list['templates']) ? $list['templates'] : [];

            foreach ($items as $item) {
                if (!is_array($item)) {
                    continue;
                }
                if (!empty($item['hasChange'])) {
                    continue;
                }
                $templates[] = [
                    'path' => isset($item['path']) ? (string)$item['path'] : '',
                    'displayPath' => isset($item['displayPath']) ? (string)$item['displayPath'] : '',
                    'name' => isset($item['name']) ? (string)$item['name'] : '',
                    'basename' => isset($item['basename']) ? (string)$item['basename'] : '',
                    'hasChange' => false
                ];
            }

            $meta = isset($list['meta']) && is_array($list['meta']) ? $list['meta'] : [];
            $meta['total'] = count($templates);
            $meta['outdated'] = count($templates);
            $meta['changed'] = 0;

            return [
                'templates' => $templates,
                'meta' => $meta
            ];
        }

        public function syncOutdatedTemplates($domain, $themeName = null, $search = '', $limit = 0)
        {
            $domain = $this->sanitizeDomain($domain);
            if ($domain === '') {
                throw new \InvalidArgumentException(_('Domain is required.'));
            }

            $themeFilter = $this->resolveThemeFilter($themeName);
            $limit = (int)$limit;
            if ($limit < 0) {
                $limit = 0;
            }

            $outdatedResult = $this->listOutdatedTemplates($domain, $search, $themeFilter);
            $outdatedTemplates = isset($outdatedResult['templates']) && is_array($outdatedResult['templates'])
                ? $outdatedResult['templates']
                : [];
            $totalOutdated = count($outdatedTemplates);

            if ($limit > 0 && count($outdatedTemplates) > $limit) {
                $outdatedTemplates = array_slice($outdatedTemplates, 0, $limit);
            }

            $synced = [];
            $skipped = [];
            $errors = [];

            foreach ($outdatedTemplates as $templateItem) {
                $relativePath = isset($templateItem['path']) ? (string)$templateItem['path'] : '';
                if ($relativePath === '') {
                    continue;
                }
                $skipped[] = $relativePath;
            }

            $status = 'success';
            if (!empty($errors) && !empty($synced)) {
                $status = 'partial';
            } elseif (!empty($errors) && empty($synced)) {
                $status = 'error';
            }

            return [
                'status' => $status,
                'synced' => $synced,
                'skipped' => $skipped,
                'errors' => $errors,
                'meta' => [
                    'domain' => $domain,
                    'theme' => $themeFilter,
                    'totalOutdated' => $totalOutdated,
                    'selected' => count($outdatedTemplates),
                    'synced' => count($synced),
                    'skipped' => count($skipped),
                    'failed' => count($errors),
                    'remaining' => max(0, $totalOutdated - count($synced))
                ]
            ];
        }

        public function listStaleTemplates($domain, $search = '', $themeName = null)
        {
            $domain = $this->sanitizeDomain($domain);
            $search = trim((string)$search);
            $searchLower = $this->toLower($search);
            $themeFilter = $this->resolveThemeFilter($themeName);

            if ($domain === '') {
                return [
                    'templates' => [],
                    'meta' => [
                        'domain' => $domain,
                        'total' => 0,
                        'theme' => $themeFilter,
                        'stale' => 0
                    ]
                ];
            }

            $changesResult = $this->listChanges($domain, '', $themeFilter);
            $changes = isset($changesResult['changes']) && is_array($changesResult['changes']) ? $changesResult['changes'] : [];
            $stale = [];

            foreach ($changes as $change) {
                $relative = isset($change['path']) ? (string)$change['path'] : '';
                if ($relative === '') {
                    continue;
                }
                if ($themeFilter !== '' && !$this->isAllowedForTheme($relative, $themeFilter)) {
                    continue;
                }
                if ($search !== '') {
                    $haystack = $this->toLower($relative . ' ' . basename($relative));
                    if (strpos($haystack, $searchLower) === false) {
                        continue;
                    }
                }

                $baseInfo = $this->resolveBase($relative);
                if (!$baseInfo || empty($baseInfo['path']) || !is_file($baseInfo['path'])) {
                    continue;
                }

                $overridePath = $this->getOverridePath($domain, $relative);
                if (!$overridePath || !is_file($overridePath)) {
                    continue;
                }

                $baseMTime = (int)@filemtime($baseInfo['path']);
                $overrideMTime = (int)@filemtime($overridePath);
                if ($baseMTime <= 0 || $overrideMTime <= 0) {
                    continue;
                }
                if ($baseMTime <= $overrideMTime) {
                    continue;
                }

                $lagSeconds = $baseMTime - $overrideMTime;
                $stale[] = [
                    'path' => $relative,
                    'displayPath' => $this->displayPath($relative),
                    'name' => $this->displayName($relative),
                    'basename' => basename($relative),
                    'baseUpdatedAt' => date('d.m.Y H:i', $baseMTime),
                    'overrideUpdatedAt' => date('d.m.Y H:i', $overrideMTime),
                    'lagSeconds' => $lagSeconds
                ];
            }

            usort($stale, function ($a, $b) {
                return strcmp((string)$a['path'], (string)$b['path']);
            });

            return [
                'templates' => $stale,
                'meta' => [
                    'domain' => $domain,
                    'total' => count($stale),
                    'theme' => $themeFilter,
                    'stale' => count($stale)
                ]
            ];
        }

        public function refreshStaleTemplates($domain, $themeName = null, $search = '', $limit = 0, $path = '')
        {
            $domain = $this->sanitizeDomain($domain);
            if ($domain === '') {
                throw new \InvalidArgumentException(_('Domain is required.'));
            }

            $themeFilter = $this->resolveThemeFilter($themeName);
            $search = trim((string)$search);
            $path = trim((string)$path);
            $limit = (int)$limit;
            if ($limit < 0) {
                $limit = 0;
            }

            $staleResult = $this->listStaleTemplates($domain, $search, $themeFilter);
            $staleTemplates = isset($staleResult['templates']) && is_array($staleResult['templates'])
                ? $staleResult['templates']
                : [];
            $totalStale = count($staleTemplates);

            $requestedPath = '';
            if ($path !== '') {
                $baseInfo = $this->resolveBase($path);
                if ($baseInfo && !empty($baseInfo['relative'])) {
                    $requestedPath = (string)$baseInfo['relative'];
                } else {
                    $requestedPath = $this->normalizeRelativePath($path);
                }
                $staleTemplates = array_values(array_filter($staleTemplates, function ($item) use ($requestedPath) {
                    return isset($item['path']) && strcasecmp((string)$item['path'], (string)$requestedPath) === 0;
                }));
            }

            if ($limit > 0 && count($staleTemplates) > $limit) {
                $staleTemplates = array_slice($staleTemplates, 0, $limit);
            }

            $reloaded = [];
            $skipped = [];
            $errors = [];

            foreach ($staleTemplates as $templateItem) {
                $relativePath = isset($templateItem['path']) ? (string)$templateItem['path'] : '';
                if ($relativePath === '') {
                    continue;
                }
                try {
                    if ($this->revertTemplate($domain, $relativePath, $themeFilter)) {
                        $reloaded[] = $relativePath;
                    } else {
                        $skipped[] = $relativePath;
                    }
                } catch (\Throwable $exception) {
                    $errors[] = sprintf(_('Template could not be reloaded (%s): %s'), $relativePath, $exception->getMessage());
                }
            }

            $status = 'success';
            if (!empty($errors) && !empty($reloaded)) {
                $status = 'partial';
            } elseif (!empty($errors) && empty($reloaded)) {
                $status = 'error';
            }

            return [
                'status' => $status,
                'reloaded' => $reloaded,
                'skipped' => $skipped,
                'errors' => $errors,
                'meta' => [
                    'domain' => $domain,
                    'theme' => $themeFilter,
                    'totalStale' => $totalStale,
                    'selected' => count($staleTemplates),
                    'reloaded' => count($reloaded),
                    'skipped' => count($skipped),
                    'failed' => count($errors),
                    'remaining' => max(0, $totalStale - count($reloaded)),
                    'path' => $requestedPath
                ]
            ];
        }

        private function getDomainRoot($domain)
        {
            $domain = $this->sanitizeDomain($domain);
            return $this->templatesRoot . '/' . $domain;
        }

        public function syncChangedMirrorTemplates($domain, $themeName = null, $scope = 'all', $limit = 200)
        { return ['status'=>'skipped','reason'=>'browser-only','synced'=>0]; }

        private function workspaceMirrorRelative($relativePath)
        {
            $relativePath = str_replace('\\', '/', ltrim((string)$relativePath, '/'));
            return preg_replace('~^Views/Themes/~i', 'Themes/', $relativePath);
        }

        private function syncRecentMirrorOverride($domain, $relativePath, $themeName = null)
        { return; }

        public function getOverridePath($domain, $relativePath, $autoSync = true)
        {
            $domain = $this->sanitizeDomain($domain);
            if ($domain === '') {
                return null;
            }
            $relative = $this->normalizeRelativePath($relativePath);
            if ($relative === '') {
                return null;
            }
            if ($autoSync) {
                $this->syncRecentMirrorOverride($domain, $relative);
            }
            return $this->getDomainRoot($domain) . '/' . $relative;
        }

        public function ensureOverrideDirectory($domain, $relativePath)
        {
            $targetFile = $this->getOverridePath($domain, $relativePath, false);
            if (!$targetFile) {
                return null;
            }

            if (!is_dir($this->templatesRoot)) {
                @mkdir($this->templatesRoot, 0775, true);
            }

            $domainRoot = $this->getDomainRoot($domain);
            if ($domainRoot && !is_dir($domainRoot)) {
                if (!@mkdir($domainRoot, 0775, true) && !is_dir($domainRoot)) {
                    throw new \RuntimeException(_('Şablon dizini oluşturulamadı.'));
                }
            }

            $directory = dirname($targetFile);
            if (!is_dir($directory)) {
                if (!@mkdir($directory, 0775, true) && !is_dir($directory)) {
                    throw new \RuntimeException(_('Şablon dizini oluşturulamadı.'));
                }
            }
            return $targetFile;
        }

        public function revertTemplate($domain, $relativePath, $themeName = null)
        {
            $baseInfo = $this->resolveBase($relativePath);
            if (!$baseInfo) {
                return false;
            }
            $themeFilter = $this->resolveThemeFilter($themeName);
            if ($themeFilter !== '' && !$this->isAllowedForTheme($baseInfo['relative'], $themeFilter)) {
                return false;
            }
            $targetFile = $this->getOverridePath($domain, $baseInfo['relative'], false);
            if (!$targetFile) {
                return false;
            }

            $hadOverride = is_file($targetFile);
            if ($hadOverride) {
                if (!@unlink($targetFile)) {
                    return false;
                }
                $domainRoot = $this->getDomainRoot($domain);
                $this->cleanupEmptyDirectories(dirname($targetFile), $domainRoot);
            }

            $syncTheme = $this->extractThemeFromRelative($baseInfo['relative']);
            if ($syncTheme === null || $syncTheme === '') {
                $syncTheme = $themeFilter;
            }
            $mirrorClear = $this->clearMirrorTemplate($domain, $baseInfo['relative'], $syncTheme);
            $this->syncTemplateToMirror($domain, $baseInfo['relative'], $syncTheme);

            if ($hadOverride) {
                return true;
            }
            return isset($mirrorClear['status']) && $mirrorClear['status'] === 'cleared';
        }

        private function cleanupEmptyDirectories($directory, $stopAt)
        {
            $directory = rtrim($directory, DIRECTORY_SEPARATOR);
            $stopAt = rtrim($stopAt, DIRECTORY_SEPARATOR);

            while ($directory !== '' && $directory !== $stopAt && strpos($directory, $stopAt) === 0) {
                if (!is_dir($directory)) {
                    break;
                }
                $items = @scandir($directory);
                if ($items === false) {
                    break;
                }
                if (count($items) > 2) {
                    break;
                }
                @rmdir($directory);
                $directory = dirname($directory);
            }
        }

        private function invalidateTemplateCache($path)
        {
            $path = trim((string)$path);
            if ($path === '' || !function_exists('opcache_invalidate')) {
                return;
            }
            @opcache_invalidate($path, true);
        }

        private function templateSaveLogPath($pathHint = '')
        {
            $paths = $this->templateSaveLogPaths();
            return isset($paths[0]) ? (string)$paths[0] : (rtrim(str_replace('\\', '/', dirname(__FILE__)), '/\\') . '/templates.log');
        }

        private function templateSaveLogPaths()
        {
            if (function_exists('zonely_template_log_paths')) {
                $paths = zonely_template_log_paths('templates.log');
                if (is_array($paths) && !empty($paths)) {
                    return $paths;
                }
            }
            return [rtrim(str_replace('\\', '/', dirname(__FILE__)), '/\\') . '/templates.log'];
        }

        private function writeTemplateSaveLog($event, array $context = [], $pathHint = '')
        {
            $event = trim((string)$event);
            if ($event === '') {
                return;
            }

            $record = [
                'time' => date('c'),
                'event' => $event,
                'context' => $context
            ];
            $json = json_encode($record, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if (!is_string($json) || $json === '') {
                return;
            }
            $paths = $this->templateSaveLogPaths();
            foreach ($paths as $path) {
                $written = @file_put_contents((string)$path, $json . PHP_EOL, FILE_APPEND | LOCK_EX);
                if ($written === false) {
                    @error_log('zonely_template_save_log write failed: ' . (string)$path);
                }
            }
        }
        private function maskGlobalsForPublicDisplay($content)
        {
            return preg_replace('/\$GLOBALS\b/', '__ZN_GLOBALS__', (string)$content);
        }

        private function restoreGlobalsPlaceholders($content)
        {
            return str_replace('__ZN_GLOBALS__', '$GLOBALS', (string)$content);
        }
        private function maskSuperglobalsForPublicDisplay($content)
        {
            $content = (string)$content;
            $map = [
                '$_SESSION' => '__ZN_SG_SESSION__',
                '$_COOKIE'  => '__ZN_SG_COOKIE__',
                '$_REQUEST' => '__ZN_SG_REQUEST__',
                '$_POST'    => '__ZN_SG_POST__',
                '$_GET'     => '__ZN_SG_GET__',
            ];
            return strtr($content, $map);
        }

        private function restoreSuperglobalPlaceholders($content)
        {
            $content = (string)$content;
            $map = [
                '__ZN_SG_SESSION__' => '$_SESSION',
                '__ZN_SG_COOKIE__'  => '$_COOKIE',
                '__ZN_SG_REQUEST__' => '$_REQUEST',
                '__ZN_SG_POST__'    => '$_POST',
                '__ZN_SG_GET__'     => '$_GET',
            ];
            return strtr($content, $map);
        }
        private function stripGlobalsAssignmentsForValidation($content)
        {
            $content = (string)$content;
            if ($content === '') {
                return '';
            }

            $content = preg_replace('/^\s*\$GLOBALS\s*\[[^\]]+\]\s*=.*$/mi', '', $content);

            $content = preg_replace('/^\s*\$[a-zA-Z_][a-zA-Z0-9_]*\s*=\s*\$GLOBALS\s*\[[^\]]+\].*$/mi', '', $content);

            $content = preg_replace('/^\s*if\s*\(\s*!?\s*isset\s*\(\s*\$GLOBALS\s*\[[^\]]+\]\s*\)\s*\)\s*\{?\s*$/mi', '', $content);
            $content = preg_replace(
                '/^\s*if\s*\(\s*!?\s*empty\s*\(\s*\$GLOBALS\s*\[[^\]]+\](?:\s*\[[^\]]+\])*\s*\)\s*\)\s*\{?\s*$/mi',
                '',
                $content
            );

            $content = preg_replace(
                '/^\s*if\s*\(\s*!?\s*empty\s*\(\s*\$GLOBALS\s*\[[^\]]+\](?:\s*\[[^\]]+\])*\s*\)\s*\)\s*\{?\s*$/mi',
                '',
                $content
            );

            $content = preg_replace(
                '/^\s*if\s*\(\s*array_key_exists\s*\([^)]*\$GLOBALS\s*\[[^\]]+\][^)]*\)\s*\)\s*\{?\s*$/mi',
                '',
                $content
            );

            $content = preg_replace(
                '/^\s*\$[a-zA-Z_][a-zA-Z0-9_]*\s*=\s*\$GLOBALS\s*\[[^\]]+\](?:\s*\[[^\]]+\])*\s*;?\s*$/mi',
                '',
                $content
            );

            $content = preg_replace(
                '/^\s*\$[a-zA-Z_][a-zA-Z0-9_]*\s*=\s*\(?\s*!?\s*isset\s*\(\s*\$GLOBALS\s*\[[^\]]+\](?:\s*\[[^\]]+\])*\s*\)\s*\?\s*.*$/mi',
                '',
                $content
            );

            $content = preg_replace(
                '/\$GLOBALS\s*\[[^\]]+\](?:\s*\[[^\]]+\])*/i',
                '__ZN_GLOBALS_READ__',
                $content
            );
            return (string)$content;
        }
        public function sanitizeUnsafeTemplateValidationContent($content)
        {
            $content = $this->stripGlobalsAssignmentsForValidation((string)$content);

            $content = preg_replace('/\$GLOBALS\b/i', '__ZN_GLOBALS_READ__', (string)$content);

            $content = strtr((string)$content, [
                '$_SESSION' => '__ZN_SG_SESSION__',
                '$_COOKIE'  => '__ZN_SG_COOKIE__',
                '$_REQUEST' => '__ZN_SG_REQUEST__',
                '$_POST'    => '__ZN_SG_POST__',
                '$_GET'     => '__ZN_SG_GET__',
            ]);

            return (string)$content;
        }
        



        public function saveTemplate($domain, $relativePath, $content, $themeName = null)
        {
            $domain = $this->sanitizeDomain($domain);
            $compiledContent = $this->compileDslTemplate((string)$content);
            $invalidJump = $this->detectInvalidLoopJumpUsage($compiledContent);
            if ($invalidJump !== null) {
                $jumpKeyword = (string)($invalidJump['keyword'] ?? 'continue/break');
                $jumpLine = (int)($invalidJump['line'] ?? 0);
                $jumpLineOffset = (int)($invalidJump['lineOffset'] ?? 0);
                $hasMixedPhpTemplate = (strpos((string)$compiledContent, '<?') !== false && strpos((string)$compiledContent, '?>') !== false);

                $compiledLines = preg_split("/\r\n|\n|\r/", (string)$compiledContent);
                $excerpt = [];

                if (is_array($compiledLines) && $jumpLine > 0) {
                    $realLine = max(1, $jumpLine - $jumpLineOffset);
                    $start = max(1, $realLine - 8);
                    $end = min(count($compiledLines), $realLine + 8);

                    for ($ln = $start; $ln <= $end; $ln++) {
                        $excerpt[] = str_pad((string)$ln, 4, ' ', STR_PAD_LEFT) . ': ' . (string)$compiledLines[$ln - 1];
                    }

                    $this->writeTemplateSaveLog('save_template_invalid_jump', [
                        'domain' => $domain,
                        'path' => (string)$relativePath,
                        'jumpKeyword' => $jumpKeyword,
                        'jumpLineRaw' => $jumpLine,
                        'jumpLineOffset' => $jumpLineOffset,
                        'jumpLineReal' => $realLine,
                        'mixedTemplate' => $hasMixedPhpTemplate,
                        'excerpt' => $excerpt
                    ], (string)$relativePath);

                    if (!$hasMixedPhpTemplate) {
                        throw new \InvalidArgumentException(sprintf(
                            _("Invalid %s usage outside loop/switch (line %d). Check templates.log excerpt."),
                            $jumpKeyword,
                            $realLine
                        ));
                    }
                } else {
                    $this->writeTemplateSaveLog('save_template_invalid_jump', [
                        'domain' => $domain,
                        'path' => (string)$relativePath,
                        'jumpKeyword' => $jumpKeyword,
                        'jumpLineRaw' => $jumpLine,
                        'jumpLineOffset' => $jumpLineOffset,
                        'mixedTemplate' => $hasMixedPhpTemplate,
                        'excerpt' => $excerpt
                    ], (string)$relativePath);

                    if (!$hasMixedPhpTemplate) {
                        throw new \InvalidArgumentException(sprintf(
                            _('Invalid %s usage outside loop/switch.'),
                            $jumpKeyword
                        ));
                    }
                }
            }
            $validationContent = $this->sanitizeUnsafeTemplateValidationContent($compiledContent);
            $themeFilter = $this->resolveThemeFilter($themeName);

            $resolvedRelative = '';
            $targetFile = '';
            $contentHash = sha1((string)$compiledContent);
            $contentSize = strlen((string)$compiledContent);

            $this->writeTemplateSaveLog('save_template_request', [
                'domain' => $domain,
                'inputPath' => (string)$relativePath,
                'theme' => $themeFilter,
                'contentHash' => $contentHash,
                'contentSize' => $contentSize
            ], (string)$relativePath);

            try {
                if ($domain === '') {
                    throw new \InvalidArgumentException(_('Domain is required.'));
                }

                $baseInfo = $this->resolveBase($relativePath);
                if (!$baseInfo) {
                    throw new \InvalidArgumentException(_('Şablon yolu bulunamadı.'));
                }
                $resolvedRelative = isset($baseInfo['relative']) ? (string)$baseInfo['relative'] : '';

                if ($themeFilter !== '' && !$this->isAllowedForTheme($resolvedRelative, $themeFilter)) {
                    throw new \InvalidArgumentException(_('Template is outside the selected theme.'));
                }
                $blocked = $this->resolveUnsafeTemplateUsageForPath(
                    $validationContent,
                    $resolvedRelative
                );
                if ($blocked !== null) {
                    $blockedLabel = $this->formatUnsafeUsageReason($blocked);
                    if ($blockedLabel === '') {
                        $blockedLabel = $blocked;
                    }
                    if ($blockedLabel === '') {
                        $blockedLabel = $blocked;
                    }
                    $blockedLabel = $this->formatUnsafeUsageReason($blocked);
                    if ($blockedLabel === '') {
                        $blockedLabel = $blocked;
                    }
                    throw new \InvalidArgumentException(sprintf(_('Disallowed keyword in template: %s'), $blockedLabel));
                }
                $compiledContent = $this->restoreGlobalsPlaceholders($compiledContent);
                $compiledContent = $this->restoreSuperglobalPlaceholders($compiledContent);
                $baseContent = @file_get_contents($baseInfo['path']);
                if ($baseContent === false) {
                    throw new \RuntimeException(_('Base template could not be read.'));
                }

                if ((string)$compiledContent === (string)$baseContent) {
                    $overrideFile = $this->getOverridePath($domain, $resolvedRelative, false);
                    $reverted = false;
                    if ($overrideFile && is_file($overrideFile)) {
                        $this->invalidateTemplateCache($overrideFile);
                        if (!@unlink($overrideFile)) {
                            throw new \RuntimeException(_('Template override could not be cleared.'));
                        }
                        $domainRoot = $this->getDomainRoot($domain);
                        $this->cleanupEmptyDirectories(dirname($overrideFile), $domainRoot);
                        $reverted = true;
                    }
                    $syncTheme = $this->extractThemeFromRelative($resolvedRelative);
                    if ($syncTheme === null || $syncTheme === '') {
                        $syncTheme = $themeFilter;
                    }
                    if ($reverted) {
                        $this->syncTemplateToMirror($domain, $resolvedRelative, $syncTheme);
                    }
                    $this->syncTemplateSectionFiles($domain, $resolvedRelative, $this->convertForDisplay((string)$compiledContent, $resolvedRelative));
                    $result = [
                        'path' => $resolvedRelative,
                        'file' => $overrideFile,
                        'modified' => date('d.m.Y H:i'),
                        'saved' => false,
                        'reverted' => $reverted
                    ];
                    $this->writeTemplateSaveLog('save_template_result', [
                        'domain' => $domain,
                        'path' => $resolvedRelative,
                        'targetFile' => is_string($overrideFile) ? $overrideFile : '',
                        'saved' => false,
                        'reverted' => (bool)$reverted,
                        'contentHash' => $contentHash
                    ], $resolvedRelative !== '' ? $resolvedRelative : (string)$relativePath);
                    return $result;
                }

                $targetFile = $this->ensureOverrideDirectory($domain, $resolvedRelative);
                if (!$targetFile) {
                    throw new \InvalidArgumentException(_('Domain is required.'));
                }

                if (@file_put_contents($targetFile, $compiledContent, LOCK_EX) === false) {
                    throw new \RuntimeException(_('Template could not be saved.'));
                }
                $this->invalidateTemplateCache($targetFile);
                $syncTheme = $this->extractThemeFromRelative($resolvedRelative);
                if ($syncTheme === null || $syncTheme === '') {
                    $syncTheme = $themeFilter;
                }
                $this->syncTemplateToMirror($domain, $resolvedRelative, $syncTheme);
                $this->syncTemplateSectionFiles($domain, $resolvedRelative, $this->convertForDisplay((string)$compiledContent, $resolvedRelative));
                $result = [
                    'path' => $resolvedRelative,
                    'file' => $targetFile,
                    'modified' => date('d.m.Y H:i'),
                    'saved' => true,
                    'reverted' => false
                ];
                $this->writeTemplateSaveLog('save_template_result', [
                    'domain' => $domain,
                    'path' => $resolvedRelative,
                    'targetFile' => $targetFile,
                    'saved' => true,
                    'reverted' => false,
                    'contentHash' => $contentHash
                ], $resolvedRelative !== '' ? $resolvedRelative : (string)$relativePath);
                return $result;
            } catch (\Throwable $exception) {
                $this->writeTemplateSaveLog('save_template_error', [
                    'domain' => $domain,
                    'inputPath' => (string)$relativePath,
                    'resolvedPath' => $resolvedRelative,
                    'theme' => $themeFilter,
                    'targetFile' => $targetFile,
                    'contentHash' => $contentHash,
                    'error' => $exception->getMessage()
                ], $resolvedRelative !== '' ? $resolvedRelative : (string)$relativePath);
                throw $exception;
            }
        }

        




        private function isDisplayableControl($code)
        {
            return false;
        }

        private function escapeDslAttribute($value, $quote = "'")
        {
            $value = (string)$value;
            $value = str_replace('&', '&amp;', $value);
            $value = str_replace('<', '&lt;', $value);
            $value = str_replace('>', '&gt;', $value);
            if ($quote === '"') {
                $value = str_replace('"', '&quot;', $value);
            } else {
                $value = str_replace("'", '&#39;', $value);
            }
            return $value;
        }

        private function isSensitiveDisplayExpression($expression)
        {
            $expression = trim((string)$expression);
            if ($expression === '') {
                return false;
            }
            if (strlen($expression) > 280) {
                return true;
            }
            $sensitivePatterns = [
                '/\$(db|pdo)\b/i',
                '/->\s*(prepare|query|exec|execute|fetch|fetchall|rowcount)\s*\(/i',
                '/\b(select|insert|update|delete)\b/i',
                '/\bhtmlspecialchars\s*\(/i',
                '/\bhtmlentities\s*\(/i',
            ];
            foreach ($sensitivePatterns as $pattern) {
                if (preg_match($pattern, $expression)) {
                    return true;
                }
            }
            return false;
        }

        private function shouldExposeDslControlExpression($expression)
        {
            $expression = trim((string)$expression);
            if ($expression === '') {
                return false;
            }
            if (preg_match('/\bzonelyincludeoverrideforroute\s*\(/i', $expression)) {
                return false;
            }
            if (strlen($expression) > 600) {
                return false;
            }
            if ($this->isSensitiveDisplayExpression($expression)) {
                return false;
            }
            return true;
        }

        private function buildDisplayDslEcho($expression)
        {
            $expression = trim((string)$expression);
            if ($expression === '') {
                return null;
            }
            $singleQuoteCount = preg_match_all("/(?<!\\\\)'/", $expression, $singleQuoteMatches);
            if (is_int($singleQuoteCount) && ($singleQuoteCount % 2) !== 0) {
                return null;
            }
            $doubleQuoteCount = preg_match_all('/(?<!\\\\)"/', $expression, $doubleQuoteMatches);
            if (is_int($doubleQuoteCount) && ($doubleQuoteCount % 2) !== 0) {
                return null;
            }
            $expressionProbe = preg_replace('/\'(?:\\\\.|[^\'])*\'|"(?:\\\\.|[^"])*"/s', '', $expression);
            if (!is_string($expressionProbe)) {
                $expressionProbe = $expression;
            }
            if (substr_count($expressionProbe, '(') !== substr_count($expressionProbe, ')')) {
                return null;
            }
            if (substr_count($expressionProbe, '[') !== substr_count($expressionProbe, ']')) {
                return null;
            }
            if (substr_count($expressionProbe, '{') !== substr_count($expressionProbe, '}')) {
                return null;
            }
            if (preg_match('/[\(\[\{,\?:\+\-\*\/%&|\.=!]\s*$/', trim($expressionProbe))) {
                return null;
            }
            $isLiteralText = (bool)preg_match('/^([\'"])(?:\\\\.|(?!\1).)*\1$/s', $expression);
            $isTranslationLiteral = (bool)preg_match('/^_\s*\(\s*([\'"])(?:\\\\.|(?!\1).)*\1\s*\)$/s', $expression);
            $isSimpleDynamicEcho = false;
            if (!$isLiteralText && !$isTranslationLiteral) {
                $isSimpleDynamicEcho = true;
                if (strlen($expression) > 240) {
                    $isSimpleDynamicEcho = false;
                }
                if (preg_match('/[;{}]/', $expression)) {
                    $isSimpleDynamicEcho = false;
                }
                if (preg_match('/[`]/', $expression)) {
                    $isSimpleDynamicEcho = false;
                }
                if (preg_match('/->|::/', $expression)) {
                    $isSimpleDynamicEcho = false;
                }
                if (preg_match('/\b(?:include|require|eval|new|function|class|interface|trait|yield|return)\b/i', $expression)) {
                    $isSimpleDynamicEcho = false;
                }
                if ($isSimpleDynamicEcho) {
                    $forbiddenFunctions = array_change_key_case(array_flip($this->disallowedFunctions), CASE_LOWER);
                    $forbiddenFunctions['include'] = true;
                    $forbiddenFunctions['require'] = true;
                    $forbiddenFunctions['include_once'] = true;
                    $forbiddenFunctions['require_once'] = true;
                    $forbiddenFunctions['call_user_func'] = true;
                    $forbiddenFunctions['call_user_func_array'] = true;
                    $forbiddenFunctions['eval'] = true;
                    $forbiddenFunctions['assert'] = true;

                    if (preg_match_all('/\b([a-zA-Z_][a-zA-Z0-9_]*)\s*\(/', $expression, $functionMatches)) {
                        $calledFunctions = isset($functionMatches[1]) && is_array($functionMatches[1]) ? $functionMatches[1] : [];
                        foreach ($calledFunctions as $calledFunction) {
                            $calledFunction = strtolower(trim((string)$calledFunction));
                            if ($calledFunction === '' || $calledFunction === '_') {
                                continue;
                            }
                            if (isset($forbiddenFunctions[$calledFunction])) {
                                $isSimpleDynamicEcho = false;
                                break;
                            }
                        }
                    }
                }
                if (preg_match('/(?<![=!<>])=(?!=)/', $expression)) {
                    $isSimpleDynamicEcho = false;
                }
                if (!preg_match('/^[\$\[\]\'"0-9a-zA-Z_\-\+\*\/%\.\s<>=!&|?:(),]+$/', $expression)) {
                    $isSimpleDynamicEcho = false;
                }
            }
            if (!$isLiteralText && !$isTranslationLiteral && !$isSimpleDynamicEcho) {
                return null;
            }
            if ($this->isSensitiveDisplayExpression($expression)) {
                return null;
            }
            return "<z-echo value='" . $this->escapeDslAttribute($expression, "'") . "' />";
        }

        private function convertPhpControlLineToDsl($code)
        {
            $trim = trim((string)$code);
            if ($trim === '') {
                return null;
            }

            if (preg_match('/^if\s*\((.*)\)\s*(?::|\{)?\s*$/is', $trim, $match)) {
                $expression = trim((string)$match[1]);
                if (!$this->shouldExposeDslControlExpression($expression)) {
                    return null;
                }
                return "<z-if test='" . $this->escapeDslAttribute($expression, "'") . "'>";
            }
            if (preg_match('/^\}\s*(?:elseif|else\s+if)\s*\((.*)\)\s*(?::|\{)?\s*$/is', $trim, $match)) {
                $expression = trim((string)$match[1]);
                if (!$this->shouldExposeDslControlExpression($expression)) {
                    return null;
                }
                return "<z-elseif test='" . $this->escapeDslAttribute($expression, "'") . "' />";
            }
            if (preg_match('/^(?:elseif|else\s+if)\s*\((.*)\)\s*(?::|\{)?\s*$/is', $trim, $match)) {
                $expression = trim((string)$match[1]);
                if (!$this->shouldExposeDslControlExpression($expression)) {
                    return null;
                }
                return "<z-elseif test='" . $this->escapeDslAttribute($expression, "'") . "' />";
            }
            if (preg_match('/^\}\s*else\s*(?::|\{)?\s*$/i', $trim)) {
                return '<z-else />';
            }
            if (preg_match('/^else\s*(?::|\{)?\s*$/i', $trim)) {
                return '<z-else />';
            }
            if (preg_match('/^endif\s*;?\s*$/i', $trim)) {
                return '</z-if>';
            }

            if (preg_match('/^foreach\s*\((.*)\)\s*(?::|\{)?\s*$/is', $trim, $match)) {
                $expression = trim((string)$match[1]);
                if (!$this->shouldExposeDslControlExpression($expression)) {
                    return null;
                }
                return "<z-foreach each='" . $this->escapeDslAttribute($expression, "'") . "'>";
            }
            if (preg_match('/^endforeach\s*;?\s*$/i', $trim)) {
                return '</z-foreach>';
            }

            if (preg_match('/^for\s*\((.*)\)\s*(?::|\{)?\s*$/is', $trim, $match)) {
                $expression = trim((string)$match[1]);
                if (!$this->shouldExposeDslControlExpression($expression)) {
                    return null;
                }
                return "<z-for test='" . $this->escapeDslAttribute($expression, "'") . "'>";
            }
            if (preg_match('/^endfor\s*;?\s*$/i', $trim)) {
                return '</z-for>';
            }

            if (preg_match('/^while\s*\((.*)\)\s*(?::|\{)?\s*$/is', $trim, $match)) {
                $expression = trim((string)$match[1]);
                if (!$this->shouldExposeDslControlExpression($expression)) {
                    return null;
                }
                return "<z-while test='" . $this->escapeDslAttribute($expression, "'") . "'>";
            }
            if (preg_match('/^endwhile\s*;?\s*$/i', $trim)) {
                return '</z-while>';
            }

            if (preg_match('/^echo\s+(.+?)\s*;?\s*$/is', $trim, $match)) {
                return $this->buildDisplayDslEcho((string)$match[1]);
            }

            if (preg_match('/^(\$[a-zA-Z_][a-zA-Z0-9_]*)\s*=\s*(.+?)\s*;?\s*$/is', $trim)) {
                return null;
            }

            return null;
        }

        private function encodeHiddenSegment($code)
        {
            if ($code === '') {
                return 'P:';
            }
            $compressed = @gzdeflate($code, 9);
            if ($compressed !== false && strlen($compressed) < strlen($code)) {
                return 'Z:' . base64_encode($compressed);
            }
            return 'P:' . base64_encode($code);
        }

        private function decodeHiddenSegment($payload)
        {
            if (preg_match('/^(Z|P):(.*)$/s', $payload, $match)) {
                $data = $match[2] === '' ? '' : base64_decode($match[2], true);
                if ($data === false) {
                    return '';
                }
                if ($match[1] === 'Z') {
                    $inflated = @gzinflate($data);
                    return $inflated !== false ? $inflated : '';
                }
                return $data;
            }
            $decoded = base64_decode($payload, true);
            return $decoded !== false ? $decoded : '';
        }

        public function decodeHiddenRefPayload($payload)
        {
            $payload = trim((string)$payload);
            if ($payload === '') {
                return '';
            }
            if (preg_match('/<\!\s*--\s*-*\s*ZONELY:REF:\d+:((?:P|Z):[A-Za-z0-9+\/=\s]+)\s*--\s*>/i', $payload, $matches)) {
                $payload = (string)$matches[1];
            }
            $payload = $this->normalizeHiddenRefPayload($payload);
            if (stripos($payload, 'P:') === 0 || stripos($payload, 'Z:') === 0) {
                return $this->decodeHiddenSegment($payload);
            }
            return '';
        }

        public function decodeCentralHiddenRefsFile($domain, $limit = 0)
        {
            $domain = $this->sanitizeDomain($domain);
            if ($domain === '') {
                return [];
            }
            $path = $this->getCentralHiddenRefPath($domain);
            if ($path === '' || !is_file($path)) {
                return [];
            }
            $raw = @file_get_contents($path);
            if (!is_string($raw) || $raw === '') {
                return [];
            }
            $items = [];
            if (preg_match_all('/<\!\s*--\s*-*\s*ZONELY:REF:(\d+):((?:P|Z):[A-Za-z0-9+\/=\s]+)\s*--\s*>/i', $raw, $matches, PREG_SET_ORDER)) {
                foreach ($matches as $match) {
                    $id = (int)($match[1] ?? 0);
                    $payload = $this->normalizeHiddenRefPayload((string)($match[2] ?? ''));
                    if ($id <= 0 || $payload === '') {
                        continue;
                    }
                    $decoded = $this->decodeHiddenSegment($payload);
                    $items[] = [
                        'id' => $id,
                        'payload' => $payload,
                        'decoded' => $decoded
                    ];
                    if ($limit > 0 && count($items) >= $limit) {
                        break;
                    }
                }
            }
            return $items;
        }

        private function encodeHiddenCarrier($payload)
        {
            $payload = (string)$payload;
            if ($payload === '') {
                return '';
            }
            $bytes = @unpack('C*', $payload);
            if (!is_array($bytes) || empty($bytes)) {
                return '';
            }

            $bits = '';
            foreach ($bytes as $byte) {
                $bits .= str_pad(decbin((int)$byte), 8, '0', STR_PAD_LEFT);
            }

            $carrier = "\u{2063}\u{2063}";
            $bitLen = strlen($bits);
            for ($i = 0; $i < $bitLen; $i++) {
                $carrier .= ($bits[$i] === '1') ? "\u{200C}" : "\u{200B}";
            }
            $carrier .= "\u{2063}\u{200D}";
            return $carrier;
        }

        private function decodeHiddenCarrier($carrier)
        {
            $carrier = (string)$carrier;
            if ($carrier === '') {
                return '';
            }
            if (!preg_match('/^\x{2063}\x{2063}([\x{200B}\x{200C}]+)\x{2063}\x{200D}$/u', $carrier, $match)) {
                return '';
            }

            $symbols = preg_split('//u', (string)$match[1], -1, PREG_SPLIT_NO_EMPTY);
            if (!is_array($symbols) || empty($symbols)) {
                return '';
            }

            $bits = '';
            foreach ($symbols as $symbol) {
                if ($symbol === "\u{200B}") {
                    $bits .= '0';
                    continue;
                }
                if ($symbol === "\u{200C}") {
                    $bits .= '1';
                    continue;
                }
                return '';
            }

            $length = strlen($bits);
            if ($length === 0 || ($length % 8) !== 0) {
                return '';
            }

            $decoded = '';
            for ($i = 0; $i < $length; $i += 8) {
                $decoded .= chr((int)bindec(substr($bits, $i, 8)));
            }
            return $decoded;
        }

        private function tryDecodeDisplayHiddenPayload($payload, &$decoded)
        {
            $decoded = '';
            $payload = trim((string)$payload);
            if ($payload === '') {
                return false;
            }

            if (stripos($payload, 'ZONELY:HIDDEN:') === 0) {
                $decoded = $this->decodeHiddenSegment(substr($payload, strlen('ZONELY:HIDDEN:')));
                return true;
            }
            if (stripos($payload, 'ZONELY:SCRIPT:') === 0) {
                $decoded = $this->decodeHiddenSegment(substr($payload, strlen('ZONELY:SCRIPT:')));
                return true;
            }
            if (preg_match('/^[PZ]:[A-Za-z0-9+\/=]+$/', $payload)) {
                $decoded = $this->decodeHiddenSegment($payload);
                return true;
            }

            $carrierDecoded = $this->decodeHiddenCarrier($payload);
            if ($carrierDecoded !== '') {
                $decoded = $this->decodeHiddenSegment($carrierDecoded);
                return true;
            }

            return false;
        }

        private function normalizeDecodedHiddenPhpSegment($decoded)
        {
            $decoded = (string)$decoded;
            if ($decoded === '') {
                return '';
            }

            $trimmed = trim($decoded);
            if ($trimmed === '') {
                return $decoded;
            }

            if (
                preg_match('/^<\?(?:php|=)?/i', $trimmed)
                || preg_match('/^<\s*(?:zn|:z)\b/i', $trimmed)
                || preg_match('/^<!--/i', $trimmed)
            ) {
                return $decoded;
            }

            $leadingWhitespace = '';
            $trailingWhitespace = '';
            if (preg_match('/^\s+/', $decoded, $leadingMatch)) {
                $leadingWhitespace = (string)$leadingMatch[0];
            }
            if (preg_match('/\s+$/', $decoded, $trailingMatch)) {
                $trailingWhitespace = (string)$trailingMatch[0];
            }

            return $leadingWhitespace . '<?php ' . $trimmed . ' ?>' . $trailingWhitespace;
        }

        private function containsMaskedHiddenToken($content)
        {
            $content = (string)$content;
            if ($content === '') {
                return false;
            }
            if (preg_match('/__ZN_SEGMENT_\d+__/i', $content)) {
                return true;
            }
            if (preg_match('/<!--\s*ZONELY\s+HIDDEN\s+PHP\s+BLOCK\s+\d+\s*-->/i', $content)) {
                return true;
            }
            if (preg_match('/<!--\s*ZONELY\s+SCRIPT\s+BLOCK\s+\d+\s*-->/i', $content)) {
                return true;
            }
            if (preg_match('/<\s*(?:zonely:|z-)ref\b/i', $content)) {
                return true;
            }
            if (preg_match('/&lt;\s*(?:zonely:|z-)ref\b/i', $content)) {
                return true;
            }
            if (preg_match('/<\s*(?:zonely:|z-)important\b/i', $content)) {
                return true;
            }
            if (preg_match('/&lt;\s*(?:zonely:|z-)important\b/i', $content)) {
                return true;
            }
            if (preg_match('/<\s*(?:zonely:|z-)important:\d+\b/i', $content)) {
                return true;
            }
            if (preg_match('/&lt;\s*(?:zonely:|z-)important:\d+\b/i', $content)) {
                return true;
            }
            if (preg_match('/<!--\s*ZN:(?:php|script):\d+\s*-->/i', $content)) {
                return true;
            }
            if (preg_match('/&lt;\s*!--\s*ZN:(?:php|script):\d+\s*--\s*&gt;/i', $content)) {
                return true;
            }
            if (preg_match('/&lt;\s*!--\s*ZONELY:REF:\d+:(?:P|Z):/i', $content)) {
                return true;
            }
            if (preg_match('/\x{2063}\x{2063}[\x{200B}\x{200C}]+\x{2063}\x{200D}/u', $content)) {
                return true;
            }
            return false;
        }

        private function normalizeMainHiddenPayload($payload)
        {
            $payload = trim((string)$payload);
            if ($payload === '') {
                return '';
            }
            if (stripos($payload, 'ZONELY:HIDDEN:') === 0) {
                $payload = trim((string)substr($payload, strlen('ZONELY:HIDDEN:')));
            }
            if (!preg_match('/^[PZ]:[A-Za-z0-9+\/=]+$/', $payload)) {
                return '';
            }
            return $payload;
        }

        private function normalizeHiddenRefPayload($payload)
        {
            $payload = preg_replace('/\s+/', '', (string)$payload);
            $payload = trim((string)$payload);
            if ($payload === '' || !preg_match('/^(?:P|Z):[A-Za-z0-9+\/=]+$/', $payload)) {
                return '';
            }
            return $payload;
        }

        private function isInlineWrappedMainHiddenMarker($content, $offset)
        {
            $content = (string)$content;
            $offset = (int)$offset;
            if ($content === '' || $offset <= 0) {
                return false;
            }

            $windowStart = max(0, $offset - 120);
            $prefix = strtolower((string)substr($content, $windowStart, $offset - $windowStart));
            if ($prefix === '') {
                return false;
            }

            $lastTagOpen = false;
            $lastZn = strrpos($prefix, '<zn');
            $lastColonZ = strrpos($prefix, '<:z');
            if ($lastZn !== false || $lastColonZ !== false) {
                $lastTagOpen = max(($lastZn !== false ? $lastZn : -1), ($lastColonZ !== false ? $lastColonZ : -1));
            }
            if ($lastTagOpen === false || $lastTagOpen < 0) {
                return false;
            }

            $lastTagClose = strrpos($prefix, '>');
            return ($lastTagClose === false || $lastTagOpen > $lastTagClose);
        }

        private function collectMainHiddenPayloads($content)
        {
            $content = (string)$content;
            if ($content === '') {
                return [];
            }
            $payloads = [];
            if (preg_match_all('/\/\*\s*Main code hidden\s*\*\/\s*<!--\s*([^>]+)\s*-->/i', $content, $matches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE)) {
                foreach ($matches as $match) {
                    $fullMatch = isset($match[0][0]) ? (string)$match[0][0] : '';
                    $fullOffset = isset($match[0][1]) ? (int)$match[0][1] : -1;
                    if ($fullMatch === '' || $fullOffset < 0 || $this->isInlineWrappedMainHiddenMarker($content, $fullOffset)) {
                        continue;
                    }
                    $rawPayload = isset($match[1][0]) ? (string)$match[1][0] : '';
                    $payload = $this->normalizeMainHiddenPayload($rawPayload);
                    if ($payload === '') {
                        continue;
                    }
                    $payloads[$payload] = $payload;
                }
            }
            return array_values($payloads);
        }

        public function extractMainHiddenDisplayMarkers($content)
        {
            $content = (string)$content;
            if ($content === '') {
                return ['content' => '', 'payloads' => []];
            }

            $payloads = [];
            $cleaned = $content;
            if (preg_match_all('/\/\*\s*Main code hidden\s*\*\/\s*<!--\s*([^>]+)\s*-->\s*(?:\r\n|\r|\n)?/i', $content, $matches, PREG_SET_ORDER | PREG_OFFSET_CAPTURE)) {
                $pieces = [];
                $cursor = 0;
                foreach ($matches as $match) {
                    $fullMatch = isset($match[0][0]) ? (string)$match[0][0] : '';
                    $fullOffset = isset($match[0][1]) ? (int)$match[0][1] : -1;
                    if ($fullMatch === '' || $fullOffset < 0) {
                        continue;
                    }

                    if ($this->isInlineWrappedMainHiddenMarker($content, $fullOffset)) {
                        continue;
                    }

                    $pieces[] = substr($content, $cursor, max(0, $fullOffset - $cursor));
                    $cursor = $fullOffset + strlen($fullMatch);

                    $rawPayload = isset($match[1][0]) ? (string)$match[1][0] : '';
                    $payload = $this->normalizeMainHiddenPayload($rawPayload);
                    if ($payload !== '') {
                        $payloads[$payload] = $payload;
                    }
                }
                $pieces[] = substr($content, $cursor);
                $cleaned = implode('', $pieces);
            }

            return [
                'content' => rtrim((string)$cleaned, "\r\n"),
                'payloads' => array_values($payloads)
            ];
        }

        private function mergeMissingMainHiddenDisplayMarkers($content, $referenceDisplayContent = '')
        {
            $content = (string)$content;
            $referenceDisplayContent = (string)$referenceDisplayContent;
            if ($referenceDisplayContent === '') {
                return $content;
            }

            $referencePayloads = $this->collectMainHiddenPayloads($referenceDisplayContent);
            if (empty($referencePayloads)) {
                return $content;
            }

            $currentPayloads = $this->collectMainHiddenPayloads($content);
            $currentMap = [];
            foreach ($currentPayloads as $payload) {
                $currentMap[(string)$payload] = true;
            }

            $prefixLines = [];
            foreach ($referencePayloads as $payload) {
                $payload = (string)$payload;
                if ($payload === '' || isset($currentMap[$payload])) {
                    continue;
                }
                $prefixLines[] = '/' . '* Main code hidden *' . '/<!--' . $payload . '-->';
            }
            if (empty($prefixLines)) {
                return $content;
            }

            $prefix = implode("\n", $prefixLines);
            if ($content === '') {
                return $prefix;
            }
            return $prefix . "\n" . ltrim($content, "\r\n");
        }

        private function normalizeDisplayHiddenReferences($content)
        {
            $content = (string)$content;
            if ($content === '') {
                return '';
            }
            if (stripos($content, '&lt;') === false && stripos($content, '&amp;lt;') === false) {
                return $content;
            }

            $normalized = $content;
            for ($pass = 0; $pass < 2; $pass++) {
                $changed = false;

                if (stripos($normalized, '&amp;lt;') !== false || stripos($normalized, '&amp;gt;') !== false) {
                    $decodedEntities = html_entity_decode($normalized, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    if ($decodedEntities !== $normalized) {
                        $normalized = $decodedEntities;
                        $changed = true;
                    }
                }

                $decodedRefComments = preg_replace('/&lt;\s*!--\s*ZONELY:REF:(\d+):(P:[A-Za-z0-9+\/=]+|Z:[A-Za-z0-9+\/=]+)\s*--\s*&gt;/i', '<!--ZONELY:REF:$1:$2-->', $normalized);
                if (is_string($decodedRefComments) && $decodedRefComments !== $normalized) {
                    $normalized = $decodedRefComments;
                    $changed = true;
                }

                $decodedCompactComments = preg_replace('/&lt;\s*!--\s*ZN:(php|script):(\d+)\s*--\s*&gt;/i', '<!--ZN:$1:$2-->', $normalized);
                if (is_string($decodedCompactComments) && $decodedCompactComments !== $normalized) {
                    $normalized = $decodedCompactComments;
                    $changed = true;
                }

                $decodedRefTags = preg_replace_callback('/&lt;\s*(?:zonely:|z-)ref\b[\s\S]*?&gt;/i', function ($matches) {
                    $raw = isset($matches[0]) ? (string)$matches[0] : '';
                    if ($raw === '') {
                        return $raw;
                    }
                    return html_entity_decode($raw, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                }, $normalized);
                if (is_string($decodedRefTags) && $decodedRefTags !== $normalized) {
                    $normalized = $decodedRefTags;
                    $changed = true;
                }

                $decodedImportantTags = preg_replace_callback('/&lt;\s*(?:zonely:|z-)important\b[\s\S]*?&gt;/i', function ($matches) {
                    $raw = isset($matches[0]) ? (string)$matches[0] : '';
                    if ($raw === '') {
                        return $raw;
                    }
                    return html_entity_decode($raw, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                }, $normalized);
                if (is_string($decodedImportantTags) && $decodedImportantTags !== $normalized) {
                    $normalized = $decodedImportantTags;
                    $changed = true;
                }

                if (!$changed) {
                    break;
                }
            }

            return $normalized;
        }

        private function hiddenLossShortText($text, $limit = 140)
        {
            $text = trim((string)$text);
            if ($text === '') {
                return '';
            }
            $text = preg_replace('/\s+/u', ' ', $text);
            if (!is_string($text)) {
                $text = '';
            }
            if ($text === '') {
                return '';
            }
            $limit = (int)$limit;
            if ($limit < 20) {
                $limit = 20;
            }
            if (function_exists('mb_strlen') && function_exists('mb_substr')) {
                if (mb_strlen($text, 'UTF-8') <= $limit) {
                    return $text;
                }
                return mb_substr($text, 0, $limit, 'UTF-8') . '...';
            }
            if (strlen($text) <= $limit) {
                return $text;
            }
            return substr($text, 0, $limit) . '...';
        }

        private function countHiddenMarkerPatterns($content)
        {
            $content = (string)$content;
            $patterns = [
                'zRefTag' => '/<\s*(?:zonely:|z-)ref\b/i',
                'zRefTagEncoded' => '/&lt;\s*(?:zonely:|z-)ref\b/i',
                'refComment' => '/<!--\s*ZONELY:REF:\d+:(?:P|Z):/i',
                'refCommentEncoded' => '/&lt;\s*!--\s*ZONELY:REF:\d+:(?:P|Z):/i',
                'hiddenComment' => '/<!--\s*ZONELY:(?:HIDDEN|SCRIPT):/i',
                'hiddenBlockMarker' => '/<!--\s*ZONELY\s+(?:HIDDEN|SCRIPT)\s+(?:PHP\s+)?BLOCK\s+\d+\s*-->/i',
                'hiddenBlockCompact' => '/<!--\s*ZN:(?:php|script):\d+\s*-->/i',
                'hiddenCarrier' => '/\x{2063}\x{2063}[\x{200B}\x{200C}]+\x{2063}\x{200D}/u',
                'tokenPlaceholder' => '/__ZN_SEGMENT_\d+__/i',
            ];
            $counts = [];
            foreach ($patterns as $key => $pattern) {
                $value = preg_match_all($pattern, $content, $matches);
                $counts[$key] = is_int($value) && $value > 0 ? $value : 0;
            }
            return $counts;
        }

        private function buildHiddenSignatureBuckets(array $segments)
        {
            $buckets = [];
            foreach ($segments as $segment) {
                if (!is_array($segment)) {
                    continue;
                }
                $type = strtolower(trim((string)($segment['type'] ?? 'php')));
                if ($type === '') {
                    $type = 'php';
                }
                $original = (string)($segment['original'] ?? '');
                if ($original === '') {
                    continue;
                }
                $signature = substr(sha1($type . '|' . $original), 0, 16);
                if (!isset($buckets[$signature])) {
                    $buckets[$signature] = [
                        'signature' => $signature,
                        'type' => $type,
                        'count' => 0,
                        'preview' => $this->hiddenLossShortText($original, 140)
                    ];
                }
                $buckets[$signature]['count']++;
            }
            return $buckets;
        }

        public function buildHiddenSegmentLossDebug($content, $referenceDisplayContent = '', $detailLimit = 12)
        {
            $detailLimit = (int)$detailLimit;
            if ($detailLimit < 1) {
                $detailLimit = 1;
            }
            if ($detailLimit > 40) {
                $detailLimit = 40;
            }

            $incomingRaw = (string)$content;
            $referenceRaw = (string)$referenceDisplayContent;
            $incomingNormalized = $this->normalizeDisplayHiddenReferences(html_entity_decode($incomingRaw, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            $referenceNormalized = $this->normalizeDisplayHiddenReferences(html_entity_decode($referenceRaw, ENT_QUOTES | ENT_HTML5, 'UTF-8'));

            $restoredFromMasked = false;
            $incomingPrepared = $incomingNormalized;
            if ($referenceNormalized !== '' && $this->containsMaskedHiddenToken($incomingPrepared)) {
                $restored = $this->restoreMaskedHiddenSegments($incomingPrepared, $referenceNormalized);
                if ($restored !== $incomingPrepared) {
                    $restoredFromMasked = true;
                }
                $incomingPrepared = $restored;
            }

            $referenceMap = $this->buildMaskedHiddenSegmentsFromDisplay($referenceNormalized);
            $incomingMap = $this->buildMaskedHiddenSegmentsFromDisplay($incomingPrepared);
            $referenceSegments = isset($referenceMap['segments']) && is_array($referenceMap['segments']) ? $referenceMap['segments'] : [];
            $incomingSegments = isset($incomingMap['segments']) && is_array($incomingMap['segments']) ? $incomingMap['segments'] : [];

            $referenceBuckets = $this->buildHiddenSignatureBuckets($referenceSegments);
            $incomingBuckets = $this->buildHiddenSignatureBuckets($incomingSegments);

            $missing = [];
            foreach ($referenceBuckets as $signature => $referenceInfo) {
                $expectedCount = (int)($referenceInfo['count'] ?? 0);
                $incomingCount = isset($incomingBuckets[$signature]) ? (int)($incomingBuckets[$signature]['count'] ?? 0) : 0;
                if ($incomingCount >= $expectedCount) {
                    continue;
                }
                $missing[] = [
                    'signature' => (string)$signature,
                    'type' => (string)($referenceInfo['type'] ?? 'php'),
                    'expected' => $expectedCount,
                    'found' => $incomingCount,
                    'missing' => $expectedCount - $incomingCount,
                    'preview' => (string)($referenceInfo['preview'] ?? '')
                ];
            }

            $extra = [];
            foreach ($incomingBuckets as $signature => $incomingInfo) {
                $incomingCount = (int)($incomingInfo['count'] ?? 0);
                $expectedCount = isset($referenceBuckets[$signature]) ? (int)($referenceBuckets[$signature]['count'] ?? 0) : 0;
                if ($incomingCount <= $expectedCount) {
                    continue;
                }
                $extra[] = [
                    'signature' => (string)$signature,
                    'type' => (string)($incomingInfo['type'] ?? 'php'),
                    'expected' => $expectedCount,
                    'found' => $incomingCount,
                    'extra' => $incomingCount - $expectedCount,
                    'preview' => (string)($incomingInfo['preview'] ?? '')
                ];
            }

            usort($missing, function ($a, $b) {
                return (int)($b['missing'] ?? 0) <=> (int)($a['missing'] ?? 0);
            });
            usort($extra, function ($a, $b) {
                return (int)($b['extra'] ?? 0) <=> (int)($a['extra'] ?? 0);
            });

            return [
                'incoming' => [
                    'lengthRaw' => strlen($incomingRaw),
                    'lengthPrepared' => strlen($incomingPrepared),
                    'sha1Raw' => sha1($incomingRaw),
                    'sha1Prepared' => sha1($incomingPrepared),
                    'segmentCount' => count($incomingSegments),
                    'markerCountsRaw' => $this->countHiddenMarkerPatterns($incomingRaw),
                    'markerCountsPrepared' => $this->countHiddenMarkerPatterns($incomingPrepared),
                    'restoredFromMasked' => $restoredFromMasked
                ],
                'reference' => [
                    'lengthRaw' => strlen($referenceRaw),
                    'lengthPrepared' => strlen($referenceNormalized),
                    'sha1Raw' => sha1($referenceRaw),
                    'sha1Prepared' => sha1($referenceNormalized),
                    'segmentCount' => count($referenceSegments),
                    'markerCountsRaw' => $this->countHiddenMarkerPatterns($referenceRaw),
                    'markerCountsPrepared' => $this->countHiddenMarkerPatterns($referenceNormalized)
                ],
                'diff' => [
                    'missingTotal' => count($missing),
                    'extraTotal' => count($extra),
                    'missing' => array_slice($missing, 0, $detailLimit),
                    'extra' => array_slice($extra, 0, $detailLimit)
                ]
            ];
        }

        public function hasUnresolvedHiddenArtifacts($content)
        {
            $content = (string)$content;
            if ($content === '') {
                return false;
            }
            if ($this->containsMaskedHiddenToken($content)) {
                return true;
            }
            if (stripos($content, 'ZONELY:HIDDEN:') !== false || stripos($content, 'ZONELY:SCRIPT:') !== false) {
                return true;
            }
            if (stripos($content, '<z-ref') !== false || stripos($content, '<zonely:ref') !== false) {
                return true;
            }
            if (stripos($content, '<zn /' . '* Main code hidden *' . '/') !== false || stripos($content, '<:z /' . '* Main code hidden *' . '/') !== false) {
                return true;
            }
            if (preg_match('/\/\*\s*Main code hidden\s*\*\/\s*<!--/i', $content)) {
                return true;
            }
            return false;
        }

        private function countDisplayHiddenSegments($content)
        {
            $content = $this->normalizeDisplayHiddenReferences((string)$content);
            $map = $this->buildMaskedHiddenSegmentsFromDisplay((string)$content);
            $segments = isset($map['segments']) && is_array($map['segments']) ? $map['segments'] : [];
            return count($segments);
        }

        public function hasHiddenSegmentLoss($content, $referenceDisplayContent = '')
        {
            $content = $this->normalizeDisplayHiddenReferences(html_entity_decode((string)$content, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            $referenceDisplayContent = $this->normalizeDisplayHiddenReferences(html_entity_decode((string)$referenceDisplayContent, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($referenceDisplayContent !== '' && $this->containsMaskedHiddenToken($content)) {
                $content = $this->restoreMaskedHiddenSegments($content, (string)$referenceDisplayContent);
            }
            $referenceCount = $this->countDisplayHiddenSegments((string)$referenceDisplayContent);
            if ($referenceCount <= 0) {
                return false;
            }
            $incomingCount = $this->countDisplayHiddenSegments($content);
            return $incomingCount < $referenceCount;
        }

        public function detectBlockedTemplateInput($content, $referenceDisplayContent = '')
        {
            $content = (string)$content;
            if ($content === '') {
                return null;
            }

            $referenceDisplayContent = (string)$referenceDisplayContent;
            $countPattern = function ($pattern, $text) {
                $count = preg_match_all($pattern, (string)$text, $matches);
                return is_int($count) && $count > 0 ? $count : 0;
            };

            $phpTagCount = $countPattern('/<\?(?:php|=)?/i', $content);
            if ($phpTagCount > 0) {
                $referencePhpTagCount = $countPattern('/<\?(?:php|=)?/i', $referenceDisplayContent);
                if ($phpTagCount > $referencePhpTagCount) {
                    return 'php-open-tag';
                }
            }

            $dslPhpCount = $countPattern('/<\s*(?:zonely:php|z-php)\b/i', $content);
            if ($dslPhpCount > 0) {
                $referenceDslPhpCount = $countPattern('/<\s*(?:zonely:php|z-php)\b/i', $referenceDisplayContent);
                if ($dslPhpCount > $referenceDslPhpCount) {
                    return 'dsl-php-tag';
                }
            }

            $patternChecks = [
                ['pattern' => '/<\s*znc?\b/i', 'code' => 'zn-tag'],
                ['pattern' => '/<\s*:z\b/i', 'code' => 'colon-z-tag'],
            ];
            foreach ($patternChecks as $check) {
                $contentCount = $countPattern($check['pattern'], $content);
                if ($contentCount <= 0) {
                    continue;
                }
                $referenceCount = $countPattern($check['pattern'], $referenceDisplayContent);
                if ($contentCount > $referenceCount) {
                    return (string)$check['code'];
                }
            }

            return null;
        }

        private function buildMaskedHiddenSegmentsFromDisplay($content)
        {
            $content = (string)$content;
            if ($content === '') {
                return [
                    'masked' => '',
                    'segments' => []
                ];
            }

            $segments = [];
            $nextIndex = 0;
            $addSegment = function ($fullMatch, $type) use (&$segments, &$nextIndex) {
                $nextIndex++;
                $token = '__ZN_SEGMENT_' . $nextIndex . '__';
                $segments[$token] = [
                    'index' => $nextIndex,
                    'type' => (string)$type,
                    'original' => (string)$fullMatch
                ];
                return $token;
            };

            $masked = preg_replace_callback('/<zn\b[\s\S]*?<\/znc?>/i', function ($matches) use ($addSegment) {
                $fullMatch = isset($matches[0]) ? (string)$matches[0] : '';
                $segmentType = preg_match('/ZONELY:SCRIPT:/i', $fullMatch) ? 'script' : 'php';
                return $addSegment($fullMatch, $segmentType);
            }, $content);
            if (!is_string($masked)) {
                $masked = $content;
            }

            $maskedSecond = preg_replace_callback('/<:z\b[\s\S]*?(?:\/:z>|\/:znc>)/i', function ($matches) use ($addSegment) {
                $fullMatch = isset($matches[0]) ? (string)$matches[0] : '';
                $segmentType = preg_match('/ZONELY:SCRIPT:/i', $fullMatch) ? 'script' : 'php';
                return $addSegment($fullMatch, $segmentType);
            }, $masked);
            if (is_string($maskedSecond)) {
                $masked = $maskedSecond;
            }

            $maskedThird = preg_replace_callback('/\/\*\s*Script hidden\s*\*\/\s*<!--ZONELY:SCRIPT:[^>]+-->/i', function ($matches) use ($addSegment) {
                $fullMatch = isset($matches[0]) ? (string)$matches[0] : '';
                return $addSegment($fullMatch, 'script');
            }, $masked);
            if (is_string($maskedThird)) {
                $masked = $maskedThird;
            }

            $maskedFourth = preg_replace_callback('/<!--ZONELY:(HIDDEN|SCRIPT):[^>]+-->/i', function ($matches) use ($addSegment) {
                $fullMatch = isset($matches[0]) ? (string)$matches[0] : '';
                $type = isset($matches[1]) && strtoupper((string)$matches[1]) === 'SCRIPT' ? 'script' : 'php';
                return $addSegment($fullMatch, $type);
            }, $masked);
            if (is_string($maskedFourth)) {
                $masked = $maskedFourth;
            }

            $maskedCarrier = preg_replace_callback('/\x{2063}\x{2063}[\x{200B}\x{200C}]+\x{2063}\x{200D}/u', function ($matches) use ($addSegment) {
                $fullMatch = isset($matches[0]) ? (string)$matches[0] : '';
                return $addSegment($fullMatch, 'php');
            }, $masked);
            if (is_string($maskedCarrier)) {
                $masked = $maskedCarrier;
            }

            $self = $this;
            $maskedRefTags = preg_replace_callback('/<\s*(?:zonely:|z-)ref\b([^>]*)\/?\s*>/i', function ($matches) use ($addSegment, $self) {
                $fullMatch = isset($matches[0]) ? (string)$matches[0] : '';
                $attrsRaw = isset($matches[1]) ? (string)$matches[1] : '';
                $attrs = $self->parseDslAttributes($attrsRaw);
                $type = strtolower(trim((string)($attrs['type'] ?? $attrs['kind'] ?? 'php')));
                $segmentType = ($type === 'script') ? 'script' : 'php';
                return $addSegment($fullMatch, $segmentType);
            }, $masked);
            if (is_string($maskedRefTags)) {
                $masked = $maskedRefTags;
            }

            $maskedImportantTags = preg_replace_callback('/<\s*(?:zonely:|z-)important\b([^>]*)\/?\s*>/i', function ($matches) use ($addSegment, $self) {
                $fullMatch = isset($matches[0]) ? (string)$matches[0] : '';
                $attrsRaw = isset($matches[1]) ? (string)$matches[1] : '';
                $attrs = $self->parseDslAttributes($attrsRaw);
                $type = strtolower(trim((string)($attrs['type'] ?? $attrs['kind'] ?? 'php')));
                $segmentType = ($type === 'script') ? 'script' : 'php';
                return $addSegment($fullMatch, $segmentType);
            }, $masked);
            if (is_string($maskedImportantTags)) {
                $masked = $maskedImportantTags;
            }

            $maskedShortImportantTags = preg_replace_callback('/<\s*(?:zonely:|z-)important\s*:\s*(\d+)\b([^>]*)\/?\s*>/i', function ($matches) use ($addSegment, $self) {
                $fullMatch = isset($matches[0]) ? (string)$matches[0] : '';
                $attrsRaw = isset($matches[2]) ? (string)$matches[2] : '';
                $attrs = $self->parseDslAttributes($attrsRaw);
                $type = strtolower(trim((string)($attrs['type'] ?? $attrs['kind'] ?? 'php')));
                $segmentType = ($type === 'script') ? 'script' : 'php';
                return $addSegment($fullMatch, $segmentType);
            }, $masked);
            if (is_string($maskedShortImportantTags)) {
                $masked = $maskedShortImportantTags;
            }

            return [
                'masked' => $masked,
                'segments' => $segments
            ];
        }

        public function restoreMaskedHiddenSegments($content, $referenceDisplayContent = '')
        {
            $content = (string)$content;
            if (!$this->containsMaskedHiddenToken($content)) {
                return $content;
            }

            $referenceDisplayContent = (string)$referenceDisplayContent;
            if ($referenceDisplayContent === '') {
                return $content;
            }

            $map = $this->buildMaskedHiddenSegmentsFromDisplay($referenceDisplayContent);
            $segments = isset($map['segments']) && is_array($map['segments']) ? $map['segments'] : [];
            if (empty($segments)) {
                return $content;
            }

            $restored = $content;
            $self = $this;
            $restoredMainHidden = preg_replace_callback('/\/\*\s*Main code hidden\s*\*\/\s*<!--([\s\S]*?)-->(\r\n|\r|\n)?/i', function ($matches) use ($self) {
                $payload = isset($matches[1]) ? (string)$matches[1] : '';
                $decoded = '';
                if ($self->tryDecodeDisplayHiddenPayload($payload, $decoded)) {
                    $newline = isset($matches[2]) ? (string)$matches[2] : '';
                    return $decoded . $newline;
                }
                return isset($matches[0]) ? (string)$matches[0] : '';
            }, $restored);
            if (is_string($restoredMainHidden)) {
                $restored = $restoredMainHidden;
            }

            foreach ($segments as $token => $meta) {
                $original = isset($meta['original']) ? (string)$meta['original'] : '';
                if ($original === '') {
                    continue;
                }
                if (strpos($restored, (string)$token) !== false) {
                    $restored = str_replace((string)$token, $original, $restored);
                }
            }

            foreach ($segments as $meta) {
                $index = isset($meta['index']) ? (int)$meta['index'] : 0;
                $original = isset($meta['original']) ? (string)$meta['original'] : '';
                if ($index <= 0 || $original === '') {
                    continue;
                }
                $indexPattern = preg_quote((string)$index, '/');
                $hiddenPattern = '/<!--\s*ZONELY\s+HIDDEN\s+PHP\s+BLOCK\s+' . $indexPattern . '\s*-->/i';
                $scriptPattern = '/<!--\s*ZONELY\s+SCRIPT\s+BLOCK\s+' . $indexPattern . '\s*-->/i';
                $compactPhpPattern = '/<!--\s*ZN:php:' . $indexPattern . '\s*-->/i';
                $compactScriptPattern = '/<!--\s*ZN:script:' . $indexPattern . '\s*-->/i';
                $importantTagPattern = '/<\s*(?:zonely:|z-)important\b[^>]*\bref\s*=\s*["\']?' . $indexPattern . '["\']?[^>]*>/i';
                $importantShortPattern = '/<\s*(?:zonely:|z-)important\s*:\s*' . $indexPattern . '\b[^>]*>/i';
                $restored = preg_replace($hiddenPattern, $original, $restored);
                $restored = preg_replace($scriptPattern, $original, $restored);
                $restored = preg_replace($compactPhpPattern, $original, $restored);
                $restored = preg_replace($compactScriptPattern, $original, $restored);
                $restored = preg_replace($importantTagPattern, $original, $restored);
                $restored = preg_replace($importantShortPattern, $original, $restored);
            }

            return (string)$restored;
        }

        public function maskHiddenDisplaySegments($content)
        {
            $map = $this->buildMaskedHiddenSegmentsFromDisplay((string)$content);
            $masked = isset($map['masked']) ? (string)$map['masked'] : (string)$content;
            $segments = isset($map['segments']) && is_array($map['segments']) ? $map['segments'] : [];
            if (empty($segments)) {
                return $masked;
            }

            $markerModeRaw = strtolower(trim((string)zonely_runtime_config_value('ZONELY_TEMPLATE_HIDDEN_MARKER_MODE', 'compact')));
            $useCarrierMode = in_array($markerModeRaw, ['carrier', 'invisible', 'hidden'], true);
            $useLegacyVisible = in_array($markerModeRaw, ['comment', 'comments', 'visible', 'legacy'], true);
            $isTokenInline = function ($body, $token) {
                $body = (string)$body;
                $token = (string)$token;
                if ($token === '' || $body === '') {
                    return false;
                }
                $pos = strpos($body, $token);
                if ($pos === false) {
                    return false;
                }
                $lineStart = strrpos(substr($body, 0, $pos), "\n");
                $lineStart = $lineStart === false ? 0 : ($lineStart + 1);
                $lineEndPos = strpos($body, "\n", $pos);
                $lineEnd = $lineEndPos === false ? strlen($body) : $lineEndPos;
                $line = substr($body, $lineStart, $lineEnd - $lineStart);
                $offset = $pos - $lineStart;
                $before = substr($line, 0, $offset);
                $single = substr_count($before, "'");
                $double = substr_count($before, '"');
                return (($single % 2) === 1) || (($double % 2) === 1);
            };
            $definitions = [];
            foreach ($segments as $token => $meta) {
                $index = isset($meta['index']) ? (int)$meta['index'] : 0;
                if ($index <= 0) {
                    continue;
                }
                $type = strtolower(trim((string)($meta['type'] ?? 'php')));
                $original = isset($meta['original']) ? (string)$meta['original'] : '';
                if ($original === '') {
                    continue;
                }

                $encoded = $this->encodeHiddenSegment($original);
                if (!$useCarrierMode) {
                    $definitions[] = '<!--ZONELY:REF:' . $index . ':' . $encoded . '-->';
                    $placeholder = '';
                    if ($useLegacyVisible) {
                        $placeholder = ($type === 'script')
                            ? '<!-- ZONELY SCRIPT BLOCK ' . $index . ' -->'
                            : '<!-- ZONELY HIDDEN PHP BLOCK ' . $index . ' -->';
                    } else {
                        if ($isTokenInline($masked, (string)$token)) {
                            $placeholder = '<!--ZN:' . ($type === 'script' ? 'script' : 'php') . ':' . $index . '-->';
                        } else {
                            $placeholder = $type === 'script'
                                ? '<z-important:' . $index . ' kind="script" />'
                                : '<z-important:' . $index . ' />';
                        }
                    }
                    $masked = str_replace((string)$token, $placeholder, (string)$masked);
                    continue;
                }

                $carrier = $this->encodeHiddenCarrier($encoded);
                if ($carrier === '') {
                    $definitions[] = '<!--ZONELY:REF:' . $index . ':' . $encoded . '-->';
                    $placeholder = '<!--ZN:' . ($type === 'script' ? 'script' : 'php') . ':' . $index . '-->';
                    $masked = str_replace((string)$token, $placeholder, (string)$masked);
                    continue;
                }
                $masked = str_replace((string)$token, $carrier, (string)$masked);
            }

            if (!empty($definitions)) {
                $bom = '';
                if (strncmp($masked, "\xEF\xBB\xBF", 3) === 0) {
                    $bom = "\xEF\xBB\xBF";
                    $masked = (string)substr($masked, 3);
                }
                $body = rtrim((string)$masked, "\r\n");
                if ($body !== '') {
                    $body .= "\n";
                }
                $body .= implode("\n", $definitions);
                $masked = $bom . $body;
            }

            return (string)$masked;
        }

        private function shouldLiftPublicDslCondition($expression)
        {
            $expression = html_entity_decode(trim((string)$expression), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if ($expression === '') {
                return false;
            }
            if (strpos($expression, ';') !== false) {
                return false;
            }

            if (preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*(?:\.[a-zA-Z_][a-zA-Z0-9_]*)*$/', $expression)) {
                return false;
            }

            if (preg_match('/\$/', $expression)) {
                return true;
            }
            if (preg_match('/->|::/', $expression)) {
                return true;
            }
            if (preg_match('/\b[a-zA-Z_][a-zA-Z0-9_]*\s*\(/', $expression)) {
                return true;
            }
            if (strlen($expression) > 96) {
                return true;
            }
            return false;
        }

        private function buildDslAttributeString(array $attrs)
        {
            $parts = [];
            foreach ($attrs as $key => $value) {
                $key = strtolower(trim((string)$key));
                if ($key === '') {
                    continue;
                }
                $value = (string)$value;
                $singleCount = substr_count($value, "'");
                $doubleCount = substr_count($value, '"');
                $quote = ($singleCount > $doubleCount) ? '"' : "'";
                $parts[] = $key . '=' . $quote . $this->escapeDslAttribute($value, $quote) . $quote;
            }
            if (empty($parts)) {
                return '';
            }
            return ' ' . implode(' ', $parts);
        }

        private function liftPublicDslControlExpressions($content)
        {
            $content = (string)$content;
            if ($content === '') {
                return '';
            }
            if (
                stripos($content, '<z-if') === false
                && stripos($content, '<z-elseif') === false
                && stripos($content, '<z-for') === false
                && stripos($content, '<z-while') === false
                && stripos($content, '<zn') === false
                && stripos($content, '<:z') === false
            ) {
                return $content;
            }

            $aliasRoot = 'zn_tpl_ctx';
            $aliasMap = [];
            $aliasExpressions = [];
            $aliasCounter = 0;
            $resolveAlias = function ($expression, $prefix = 'cond') use (&$aliasMap, &$aliasExpressions, &$aliasCounter) {
                $expression = trim((string)$expression);
                $prefix = trim((string)$prefix);
                if ($prefix === '') {
                    $prefix = 'cond';
                }
                $exprKey = strtolower(trim((string)preg_replace('/\s+/', ' ', $expression)));
                if ($exprKey === '') {
                    $exprKey = sha1($expression);
                }
                $aliasKey = $prefix . ':' . $exprKey;
                if (!isset($aliasMap[$aliasKey])) {
                    $aliasCounter++;
                    $aliasName = $prefix . '_' . str_pad((string)$aliasCounter, 3, '0', STR_PAD_LEFT);
                    $aliasMap[$aliasKey] = $aliasName;
                    $aliasExpressions[$aliasName] = $expression;
                }
                return (string)$aliasMap[$aliasKey];
            };

            $legacyEchoToDsl = function ($expression) use ($aliasRoot, $resolveAlias) {
                $expression = html_entity_decode(trim((string)$expression), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                if ($expression === '') {
                    return '';
                }
                $dslEcho = $this->buildDisplayDslEcho((string)$expression);
                if ($dslEcho !== null) {
                    return $dslEcho;
                }
                $aliasName = $resolveAlias($expression, 'echo');
                return "<z-echo value='" . $this->escapeDslAttribute($aliasRoot . '.' . $aliasName, "'") . "' />";
            };

            $rewriteTag = function ($matches) use ($resolveAlias, $aliasRoot) {
                $fullTag = isset($matches[0]) ? (string)$matches[0] : '';
                $tag = strtolower((string)($matches[1] ?? ''));
                $attrsRaw = isset($matches[2]) ? (string)$matches[2] : '';
                $isSelfClosing = preg_match('/\/\s*>$/', $fullTag) === 1;

                $attrs = $this->parseDslAttributes($attrsRaw);
                if (empty($attrs)) {
                    return $fullTag;
                }

                $targetAttr = '';
                if (isset($attrs['test'])) {
                    $targetAttr = \mvc_i18n_label('ui_dbebd10e61bc8c28');
                } elseif (isset($attrs['expr'])) {
                    $targetAttr = 'expr';
                } elseif ($tag === 'for' && isset($attrs['for'])) {
                    $targetAttr = 'for';
                }
                if ($targetAttr === '') {
                    return $fullTag;
                }

                $expression = html_entity_decode(trim((string)$attrs[$targetAttr]), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                if (!$this->shouldLiftPublicDslCondition($expression)) {
                    return $fullTag;
                }

                $aliasName = $resolveAlias($expression, 'cond');
                $attrs[$targetAttr] = $aliasRoot . '.' . $aliasName;

                $attrString = $this->buildDslAttributeString($attrs);
                return '<z-' . $tag . $attrString . ($isSelfClosing ? ' />' : '>');
            };

            $rewritten = preg_replace_callback('/<zn\b\s*echo\s+([\s\S]*?)\s*;?\s*<\/znc?>/i', function ($matches) use ($legacyEchoToDsl) {
                $expression = isset($matches[1]) ? (string)$matches[1] : '';
                $dslEcho = $legacyEchoToDsl($expression);
                return $dslEcho !== '' ? $dslEcho : (isset($matches[0]) ? (string)$matches[0] : '');
            }, $content);
            if (!is_string($rewritten)) {
                $rewritten = $content;
            }

            $rewrittenLegacySecond = preg_replace_callback('/<:z\b\s*echo\s+([\s\S]*?)\s*;?\s*(?:\/:z>|\/:znc>)/i', function ($matches) use ($legacyEchoToDsl) {
                $expression = isset($matches[1]) ? (string)$matches[1] : '';
                $dslEcho = $legacyEchoToDsl($expression);
                return $dslEcho !== '' ? $dslEcho : (isset($matches[0]) ? (string)$matches[0] : '');
            }, $rewritten);
            if (is_string($rewrittenLegacySecond)) {
                $rewritten = $rewrittenLegacySecond;
            }

            $rewritten = preg_replace_callback('/<z-(if|elseif|for|while)\b([^>]*)>/i', $rewriteTag, $rewritten);
            if (!is_string($rewritten) || empty($aliasExpressions)) {
                return is_string($rewritten) ? $rewritten : $content;
            }

            $bootstrapLines = [];
            $bootstrapLines[] = '$' . $aliasRoot . ' = (isset($' . $aliasRoot . ') && is_array($' . $aliasRoot . ')) ? $' . $aliasRoot . ' : [];';
            foreach ($aliasExpressions as $aliasName => $expression) {
                $bootstrapLines[] = '$' . $aliasRoot . "['" . addslashes((string)$aliasName) . "'] = (" . $expression . ');';
            }

            $bootstrapCode = "<?php\n" . implode("\n", $bootstrapLines) . "\n?>";
            $bootstrapMarker = '<!--ZONELY:HIDDEN:' . $this->encodeHiddenSegment($bootstrapCode) . '-->';

            $bom = '';
            if (strncmp($rewritten, "\xEF\xBB\xBF", 3) === 0) {
                $bom = "\xEF\xBB\xBF";
                $rewritten = (string)substr($rewritten, 3);
            }

            return $bom . $bootstrapMarker . "\n" . $rewritten;
        }

        private function formatPublicDisplayTemplate($content)
        {
            $content = (string)$content;
            if ($content === '') {
                return '';
            }
            $content = preg_replace_callback(
                '/(<[^>]*\b(?:src|href)\s*=\s*["\'])\s*\r?\n\s*([^"\r\n]+)\s*\r?\n\s*(")/i',
                function ($matches) {
                    $prefix = isset($matches[1]) ? (string)$matches[1] : '';
                    $value = isset($matches[2]) ? trim((string)$matches[2]) : '';
                    $suffix = isset($matches[3]) ? (string)$matches[3] : '"';
                    if ($value === '') {
                        return $matches[0] ?? '';
                    }
                    return $prefix . $value . $suffix;
                },
                $content
            );

            $lines = preg_split('/\r\n|\r|\n/', $content);
            if (!is_array($lines)) {
                return $content;
            }

            $dslIndent = 0;
            $htmlIndent = 0;
            $jsIndent = 0;
            $cssIndent = 0;
            $formatted = [];
            $voidTags = [
                'area',
                'base',
                'br',
                'col',
                'embed',
                'hr',
                'img',
                'input',
                'link',
                'meta',
                'param',
                'source',
                'track',
                'wbr'
            ];
            $inScript = false;
            $inStyle = false;
            $scriptBaseIndent = 0;
            $styleBaseIndent = 0;
            $inAttrBlock = false;
            $attrBaseIndent = 0;
            foreach ($lines as $line) {
                $line = (string)$line;
                $trim = trim($line);
                if ($trim === '') {
                    continue;
                }

                $scriptEnds = false;
                $styleEnds = false;
                $scriptStarts = false;
                $styleStarts = false;

                $isDslTag = preg_match('/^<\/?z-[a-z0-9_\-:]+\b[^>]*\/?>$/i', $trim) === 1;
                $isHiddenMarker = preg_match('/^<!--\s*ZONELY\s+(?:HIDDEN|SCRIPT)\s+(?:PHP\s+)?BLOCK\s+\d+\s*-->$/i', $trim) === 1
                    || preg_match('/^<!--\s*ZN:(?:php|script):\d+\s*-->$/i', $trim) === 1
                    || preg_match('/^<\s*z-important\b[^>]*\/?>$/i', $trim) === 1
                    || preg_match('/^<\s*z-important:\d+\b[^>]*\/?>$/i', $trim) === 1;

                $isCloseTag = preg_match('/^<\/z-(if|foreach|for|while)>$/i', $trim) === 1;
                $isElseTag = preg_match('/^<z-(elseif|else)\b[^>]*\/?>$/i', $trim) === 1;
                $isOpenTag = preg_match('/^<z-(if|foreach|for|while)\b[^>]*>$/i', $trim) === 1;
                if (preg_match('/^<!--\s*ZN:(php|script):(\d+)\s*-->$/i', $trim, $markerMatch)) {
                    $kind = strtolower((string)$markerMatch[1]);
                    $trim = $kind === 'script'
                        ? '<z-important:' . $markerMatch[2] . ' kind="script" />'
                        : '<z-important:' . $markerMatch[2] . ' />';
                    $isHiddenMarker = false;
                    $isDslTag = true;
                }
                if (preg_match('/^<!--\s*ZONELY\s+(HIDDEN\s+PHP|SCRIPT)\s+BLOCK\s+(\d+)\s*-->$/i', $trim, $legacyMatch)) {
                    $kind = stripos((string)$legacyMatch[1], 'script') !== false ? 'script' : 'php';
                    $trim = $kind === 'script'
                        ? '<z-important:' . $legacyMatch[2] . ' kind="script" />'
                        : '<z-important:' . $legacyMatch[2] . ' />';
                    $isHiddenMarker = false;
                    $isDslTag = true;
                }

                $htmlDelta = 0;
                $htmlBeforeIndent = $htmlIndent;
                $jsBeforeIndent = $jsIndent;
                $cssBeforeIndent = $cssIndent;
                if (!$isDslTag && !$isHiddenMarker) {
                    if ($inScript || $inStyle) {
                        if ($inScript) {
                            if (preg_match('/<\/\s*script\s*>/i', $trim)) {
                                $htmlBeforeIndent = $htmlIndent;
                                $htmlDelta = 0;
                                $scriptEnds = true;
                            } else {
                                $jsBeforeIndent = $jsIndent;
                                $jsLine = preg_replace('/"(?:\\\\.|[^"\\\\])*"/', '""', $trim);
                                $jsLine = preg_replace("/'(?:\\\\.|[^'\\\\])*'/", "''", $jsLine);
                                $jsLine = preg_replace('/`(?:\\\\.|[^`\\\\])*`/', '``', $jsLine);
                                $closeBraces = preg_match_all('/}/', (string)$jsLine, $jsCloseMatches);
                                $openBraces = preg_match_all('/{/', (string)$jsLine, $jsOpenMatches);
                                if ($closeBraces > 0) {
                                    $jsBeforeIndent = max(0, $jsIndent - $closeBraces);
                                }
                                $jsIndent = max(0, $jsIndent + ($openBraces - $closeBraces));
                            }
                        } elseif ($inStyle) {
                            if (preg_match('/<\/\s*style\s*>/i', $trim)) {
                                $htmlBeforeIndent = $htmlIndent;
                                $htmlDelta = 0;
                                $styleEnds = true;
                            } else {
                                $cssBeforeIndent = $cssIndent;
                                $cssLine = preg_replace('/"(?:\\\\.|[^"\\\\])*"/', '""', $trim);
                                $cssLine = preg_replace("/'(?:\\\\.|[^'\\\\])*'/", "''", $cssLine);
                                $closeBraces = preg_match_all('/}/', (string)$cssLine, $cssCloseMatches);
                                $openBraces = preg_match_all('/{/', (string)$cssLine, $cssOpenMatches);
                                if ($closeBraces > 0) {
                                    $cssBeforeIndent = max(0, $cssIndent - $closeBraces);
                                }
                                $cssIndent = max(0, $cssIndent + ($openBraces - $closeBraces));
                            }
                        }
                    } else {
                        if (preg_match('/^<\/\s*([a-zA-Z][a-zA-Z0-9:_-]*)\b/i', $trim, $closingMatch)) {
                            $closingTag = strtolower((string)$closingMatch[1]);
                            if (
                                !in_array($closingTag, $voidTags, true)
                                && stripos($closingTag, 'z-') !== 0
                                && stripos($closingTag, 'zonely:') !== 0
                                && !in_array($closingTag, ['script', 'style'], true)
                            ) {
                                $htmlBeforeIndent = max(0, $htmlIndent - 1);
                            }
                        }

                        if (preg_match_all('/<\s*\/?\s*([a-zA-Z][a-zA-Z0-9:_-]*)\b[^>]*>/i', $line, $tagMatches, PREG_SET_ORDER)) {
                            $openCount = 0;
                            $closeCount = 0;
                            foreach ($tagMatches as $tagMatch) {
                                $fullTag = isset($tagMatch[0]) ? (string)$tagMatch[0] : '';
                                $tagName = isset($tagMatch[1]) ? strtolower((string)$tagMatch[1]) : '';
                                if ($fullTag === '' || $tagName === '') {
                                    continue;
                                }
                                if ($tagName[0] === '!' || $tagName[0] === '?') {
                                    continue;
                                }
                                if (stripos($tagName, 'z-') === 0 || stripos($tagName, 'zonely:') === 0) {
                                    continue;
                                }
                                $isClosingTag = preg_match('/^<\s*\//', $fullTag) === 1;
                                $isSelfClosing = preg_match('/\/\s*>$/', $fullTag) === 1;
                                if ($isClosingTag) {
                                    if ($tagName === 'script') {
                                        $inScript = false;
                                        continue;
                                    }
                                    if ($tagName === 'style') {
                                        $inStyle = false;
                                        continue;
                                    }
                                    $closeCount++;
                                    continue;
                                }
                                if ($isSelfClosing || in_array($tagName, $voidTags, true)) {
                                    continue;
                                }
                                if ($tagName === 'script') {
                                    $inScript = true;
                                    $jsIndent = 0;
                                    $scriptStarts = true;
                                    continue;
                                } elseif ($tagName === 'style') {
                                    $inStyle = true;
                                    $cssIndent = 0;
                                    $styleStarts = true;
                                    continue;
                                }
                                $openCount++;
                            }
                            $htmlDelta = $openCount - $closeCount;
                        }
                    }
                }

                if ($isCloseTag) {
                    $dslIndent = max(0, $dslIndent - 1);
                }

                $lineDslIndent = $isElseTag ? max(0, $dslIndent - 1) : $dslIndent;
                $lineIndent = $lineDslIndent + $htmlBeforeIndent;
                $isScriptCloseLine = (!$isDslTag && !$isHiddenMarker && preg_match('/<\/\s*script\s*>/i', $trim));
                $isStyleCloseLine = (!$isDslTag && !$isHiddenMarker && preg_match('/<\/\s*style\s*>/i', $trim));
                $attrEnds = false;
                if ($inAttrBlock && !$isDslTag && !$isHiddenMarker) {
                    if (preg_match('/["\']\s*>/i', $trim)) {
                        $attrEnds = true;
                        $lineIndent = $attrBaseIndent;
                    } else {
                        $lineIndent = $attrBaseIndent + 1;
                    }
                }
                if ($inScript && !$isDslTag && !$isHiddenMarker && !$isScriptCloseLine && !$scriptStarts) {
                    $lineIndent = $scriptBaseIndent + 1 + $jsBeforeIndent;
                }
                if ($inStyle && !$isDslTag && !$isHiddenMarker && !$isStyleCloseLine && !$styleStarts) {
                    $lineIndent = $styleBaseIndent + 1 + $cssBeforeIndent;
                }
                if ($inScript && $isScriptCloseLine) {
                    $lineIndent = $scriptBaseIndent;
                }
                if ($inStyle && $isStyleCloseLine) {
                    $lineIndent = $styleBaseIndent;
                }
                if ($isDslTag || $isHiddenMarker) {
                    $formatted[] = str_repeat('    ', max(0, $lineIndent)) . $trim;
                } else {
                    $normalizedLine = ltrim($line);
                    $formatted[] = str_repeat('    ', max(0, $lineIndent)) . $normalizedLine;
                }

                if (!$isDslTag && !$isHiddenMarker) {
                    if (preg_match('/<\s*script\b/i', $trim) && !preg_match('/<\/\s*script\s*>/i', $trim)) {
                        $scriptBaseIndent = $lineIndent;
                        $inScript = true;
                        $jsIndent = 0;
                    }
                    if (preg_match('/<\s*style\b/i', $trim) && !preg_match('/<\/\s*style\s*>/i', $trim)) {
                        $styleBaseIndent = $lineIndent;
                        $inStyle = true;
                        $cssIndent = 0;
                    }
                    if (!$inAttrBlock && preg_match('/\b(?:src|href)\s*=\s*["\']\s*$/i', (string)rtrim($trim))) {
                        $inAttrBlock = true;
                        $attrBaseIndent = $lineIndent;
                    } elseif ($inAttrBlock && $attrEnds) {
                        $inAttrBlock = false;
                        $attrBaseIndent = 0;
                    }
                }

                if ($isOpenTag) {
                    $dslIndent++;
                }
                if (!$isDslTag && !$isHiddenMarker) {
                    $htmlIndent = max(0, $htmlIndent + $htmlDelta);
                }

                if ($scriptEnds) {
                    $inScript = false;
                    $jsIndent = 0;
                }
                if ($styleEnds) {
                    $inStyle = false;
                    $cssIndent = 0;
                }
            }

            return implode("\n", $formatted);
        }

        private function normalizeDisplayDslTags($content)
        {
            $content = (string)$content;
            if ($content === '' || stripos($content, '<z-') === false) {
                return $content;
            }

            $normalized = preg_replace_callback('/<z-([a-z0-9_\-]+)\b([^>]*)>/i', function ($matches) {
                $tag = strtolower((string)($matches[1] ?? ''));
                $attrsRaw = isset($matches[2]) ? (string)$matches[2] : '';
                $fullTag = isset($matches[0]) ? (string)$matches[0] : '';
                if ($tag === '') {
                    return $fullTag;
                }

                $isSelfClosing = preg_match('/\/\s*>$/', $fullTag) === 1;
                $attrs = $this->parseDslAttributes($attrsRaw);
                if (empty($attrs)) {
                    return '<z-' . $tag . ($isSelfClosing ? ' />' : '>');
                }

                $attrString = $this->buildDslAttributeString($attrs);
                return '<z-' . $tag . $attrString . ($isSelfClosing ? ' />' : '>');
            }, $content);

            return is_string($normalized) ? $normalized : $content;
        }

        private function compactLegacyDisplayBlockMarkers($content)
        {
            $content = (string)$content;
            if ($content === '') {
                return '';
            }
            $markerModeRaw = strtolower(trim((string)zonely_runtime_config_value('ZONELY_TEMPLATE_HIDDEN_MARKER_MODE', 'compact')));
            $useLegacyVisible = in_array($markerModeRaw, ['comment', 'comments', 'visible', 'legacy'], true);
            if ($useLegacyVisible) {
                return $content;
            }

            $compact = preg_replace('/<!--\s*ZONELY\s+HIDDEN\s+PHP\s+BLOCK\s+(\d+)\s*-->/i', '<!--ZN:php:$1-->', $content);
            if (!is_string($compact)) {
                $compact = $content;
            }
            $compactSecond = preg_replace('/<!--\s*ZONELY\s+SCRIPT\s+BLOCK\s+(\d+)\s*-->/i', '<!--ZN:script:$1-->', $compact);
            return is_string($compactSecond) ? $compactSecond : $compact;
        }

        private function buildHiddenPhpMarker($phpCode)
        {
            $phpCode = trim((string)$phpCode);
            if ($phpCode === '') {
                return '';
            }
            return '<!--ZONELY:HIDDEN:' . $this->encodeHiddenSegment($phpCode) . '-->';
        }

        private function hideRouteOverrideDslControlTags($content)
        {
            $content = (string)$content;
            if (
                $content === ''
                || stripos($content, 'zonelyIncludeOverrideForRoute') === false
                || (stripos($content, '<z-if') === false && stripos($content, '<zonely:if') === false)
            ) {
                return $content;
            }

            if (!preg_match_all('/<\s*(\/?)\s*(?:zonely:|z-)(if|elseif|else)\b([^>]*)>/i', $content, $matches, PREG_OFFSET_CAPTURE | PREG_SET_ORDER)) {
                return $content;
            }

            $ifStack = [];
            $replacements = [];

            foreach ($matches as $match) {
                $fullTag = isset($match[0][0]) ? (string)$match[0][0] : '';
                $offset = isset($match[0][1]) ? (int)$match[0][1] : -1;
                $tag = isset($match[2][0]) ? strtolower(trim((string)$match[2][0])) : '';
                $attrsRaw = isset($match[3][0]) ? (string)$match[3][0] : '';
                $isClose = isset($match[1][0]) && trim((string)$match[1][0]) === '/';
                $isSelfClosing = preg_match('/\/\s*>$/', $fullTag) === 1;

                if ($fullTag === '' || $offset < 0 || $tag === '') {
                    continue;
                }

                if ($isClose && $tag === 'if') {
                    $context = !empty($ifStack) ? array_pop($ifStack) : ['sensitive' => false];
                    if (!empty($context['sensitive'])) {
                        $marker = $this->buildHiddenPhpMarker('<?php endif; ?>');
                        if ($marker !== '') {
                            $replacements[] = [$offset, strlen($fullTag), $marker];
                        }
                    }
                    continue;
                }

                if ($tag === 'if') {
                    $attrs = $this->parseDslAttributes($attrsRaw);
                    $expressionRaw = isset($attrs['test']) ? (string)$attrs['test'] : (isset($attrs['expr']) ? (string)$attrs['expr'] : '');
                    $expression = html_entity_decode(trim($expressionRaw), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $isSensitive = $expression !== '' && preg_match('/\bzonelyincludeoverrideforroute\s*\(/i', $expression) === 1;

                    if ($isSelfClosing) {
                        if ($isSensitive) {
                            $compiledExpression = $this->compileDslExpression($expression);
                            if ($compiledExpression !== '') {
                                $marker = $this->buildHiddenPhpMarker('<?php if (' . $compiledExpression . '): ?><?php endif; ?>');
                                if ($marker !== '') {
                                    $replacements[] = [$offset, strlen($fullTag), $marker];
                                }
                            }
                        }
                        continue;
                    }

                    $ifStack[] = ['sensitive' => $isSensitive];
                    if ($isSensitive) {
                        $compiledExpression = $this->compileDslExpression($expression);
                        if ($compiledExpression !== '') {
                            $marker = $this->buildHiddenPhpMarker('<?php if (' . $compiledExpression . '): ?>');
                            if ($marker !== '') {
                                $replacements[] = [$offset, strlen($fullTag), $marker];
                            }
                        }
                    }
                    continue;
                }

                if (($tag === 'elseif' || $tag === 'else') && !empty($ifStack)) {
                    $top = end($ifStack);
                    if (empty($top['sensitive'])) {
                        continue;
                    }

                    $branchCode = '';
                    if ($tag === 'else') {
                        $branchCode = '<?php else: ?>';
                    } else {
                        $attrs = $this->parseDslAttributes($attrsRaw);
                        $expressionRaw = isset($attrs['test']) ? (string)$attrs['test'] : (isset($attrs['expr']) ? (string)$attrs['expr'] : '');
                        $expression = html_entity_decode(trim($expressionRaw), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                        $compiledExpression = $this->compileDslExpression($expression);
                        if ($compiledExpression !== '') {
                            $branchCode = '<?php elseif (' . $compiledExpression . '): ?>';
                        }
                    }

                    if ($branchCode !== '') {
                        $marker = $this->buildHiddenPhpMarker($branchCode);
                        if ($marker !== '') {
                            $replacements[] = [$offset, strlen($fullTag), $marker];
                        }
                    }
                }
            }

            if (empty($replacements)) {
                return $content;
            }

            usort($replacements, function ($left, $right) {
                return (int)$right[0] <=> (int)$left[0];
            });
            foreach ($replacements as $replacement) {
                $start = (int)($replacement[0] ?? -1);
                $length = (int)($replacement[1] ?? 0);
                $value = isset($replacement[2]) ? (string)$replacement[2] : '';
                if ($start < 0 || $length <= 0 || $value === '') {
                    continue;
                }
                $content = substr($content, 0, $start) . $value . substr($content, $start + $length);
            }

            return $content;
        }

        public function toPublicDisplayTemplate($content)
        {
            $stripped = $this->stripTemplateDisplayContent((string)$content);
            $stripped = $this->compactLegacyDisplayBlockMarkers((string)$stripped);
            $liftControlRaw = strtolower(trim((string)zonely_runtime_config_value('ZONELY_TEMPLATE_PUBLIC_LIFT_CONTROL', '0')));
            $shouldLiftControl = in_array($liftControlRaw, ['1', 'true', 'yes', 'on'], true);
            $prepared = $shouldLiftControl
                ? $this->liftPublicDslControlExpressions((string)$stripped)
                : (string)$stripped;
            $normalizedDsl = $this->normalizeDisplayDslTags((string)$prepared);
            $normalizedDsl = $this->hideRouteOverrideDslControlTags((string)$normalizedDsl);
            $collapsedPrelude = $this->collapseLeadingDisplayControlPrelude((string)$normalizedDsl);
            $formatted = $this->formatPublicDisplayTemplate((string)$collapsedPrelude);
            return $this->maskHiddenDisplaySegments((string)$formatted);
        }

        public function buildPublicDisplayTemplateFromReference($domain, $content, $relativePath = '')
        {
            $content = (string)$content;
            if ($content === '') {
                return '';
            }

            $this->storeCentralHiddenRefsFromDisplay($domain, $content, $relativePath);

            return $this->toPublicDisplayTemplate($content);
        }

        private function isLeadingDisplayControlLine($line)
        {
            $trim = trim((string)$line);
            if ($trim === '') {
                return true;
            }
            if (preg_match('/^<!--\s*ZONELY:SECTION\s+(?:BEGIN|END)\s+MAIN_TEMPLATE\s*-->$/i', $trim)) {
                return true;
            }
            if (preg_match('/^<!--\s*ZONELY:(?:HIDDEN|SCRIPT):[^>]+-->$/i', $trim)) {
                return true;
            }
            if (preg_match('/^<\s*(?:z-|zonely:)(?:if|elseif|else|foreach|for|while)\b[^>]*\/?>$/i', $trim)) {
                return true;
            }
            if (preg_match('/^<\s*\/\s*(?:z-|zonely:)(?:if|foreach|for|while)\s*>$/i', $trim)) {
                return true;
            }
            if (preg_match('/^<\s*(?:z-|zonely:)(?:ref|important)\b[^>]*\/?>$/i', $trim)) {
                return true;
            }
            if (preg_match('/^<\s*(?:z-|zonely:)(?:ref|important)\s*:\s*\d+\b[^>]*\/?>$/i', $trim)) {
                return true;
            }
            if (preg_match('/^<!--\s*ZN:(?:php|script):\d+\s*-->$/i', $trim)) {
                return true;
            }
            return false;
        }

        private function collapseLeadingDisplayControlPrelude($content)
        {
            $content = (string)$content;
            if ($content === '') {
                return '';
            }

            $collapseRaw = strtolower(trim((string)zonely_runtime_config_value('ZONELY_TEMPLATE_COLLAPSE_LEADING_CONTROL', '1')));
            $collapseEnabled = !in_array($collapseRaw, ['0', 'false', 'off', 'no', 'disabled'], true);
            if (!$collapseEnabled) {
                return $content;
            }

            $minimumLines = (int)zonely_runtime_config_value('ZONELY_TEMPLATE_COLLAPSE_LEADING_MIN_LINES', '40');
            if ($minimumLines < 6) {
                $minimumLines = 6;
            }
            if ($minimumLines > 240) {
                $minimumLines = 240;
            }

            $lines = preg_split('/\r\n|\r|\n/', $content);
            if (!is_array($lines) || empty($lines)) {
                return $content;
            }

            $candidateEnd = 0;
            $nonEmptyCandidateCount = 0;
            $controlLikeCount = 0;
            $maxScan = min(count($lines), 600);

            for ($i = 0; $i < $maxScan; $i++) {
                $line = isset($lines[$i]) ? (string)$lines[$i] : '';
                if (!$this->isLeadingDisplayControlLine($line)) {
                    break;
                }
                $candidateEnd = $i + 1;
                $trim = trim($line);
                if ($trim !== '') {
                    $nonEmptyCandidateCount++;
                }
                if (
                    preg_match('/^<\s*(?:z-|zonely:)(?:if|elseif|else|foreach|for|while)\b/i', $trim)
                    || preg_match('/^<\s*\/\s*(?:z-|zonely:)(?:if|foreach|for|while)\s*>/i', $trim)
                    || preg_match('/^<!--\s*ZONELY:(?:HIDDEN|SCRIPT):/i', $trim)
                    || preg_match('/^<\s*(?:z-|zonely:)(?:ref|important)\b/i', $trim)
                    || preg_match('/^<\s*(?:z-|zonely:)(?:ref|important)\s*:/i', $trim)
                ) {
                    $controlLikeCount++;
                }
            }

            if ($candidateEnd <= 0 || $nonEmptyCandidateCount < $minimumLines || $controlLikeCount < 6) {
                return $content;
            }

            $collapsedLines = array_slice($lines, 0, $candidateEnd);
            $remainingLines = array_slice($lines, $candidateEnd);
            if (empty($remainingLines)) {
                return $content;
            }

            $collapsedBlock = implode("\n", $collapsedLines);
            $remainingBlock = implode("\n", $remainingLines);
            $remainingBlock = ltrim((string)$remainingBlock, "\r\n");
            if ($collapsedBlock === '' || $remainingBlock === '') {
                return $content;
            }

            $encoded = $this->encodeHiddenSegment((string)$collapsedBlock);
            if ($encoded === '') {
                return $content;
            }

            $payload = $encoded;
            $marker = '/' . '* Main code hidden *' . '/<!--' . $payload . '-->';
            $body = rtrim((string)$remainingBlock, "\r\n");
            if ($body === '') {
                return $content;
            }
            return $body . "\n" . $marker;
        }

        private function parseDslAttributes($attrsRaw)
        {
            $attrsRaw = (string)$attrsRaw;
            if ($attrsRaw === '') {
                return [];
            }
            $attrs = [];
            if (preg_match_all('/([a-zA-Z_][a-zA-Z0-9_\-]*)\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s"\'=<>`]+))/u', $attrsRaw, $matches, PREG_SET_ORDER)) {
                foreach ($matches as $match) {
                    $key = strtolower(trim((string)($match[1] ?? '')));
                    if ($key === '') {
                        continue;
                    }
                    $value = '';
                    if (isset($match[2]) && $match[2] !== '') {
                        $value = (string)$match[2];
                    } elseif (isset($match[3]) && $match[3] !== '') {
                        $value = (string)$match[3];
                    } elseif (isset($match[4])) {
                        $value = (string)$match[4];
                    }
                    $attrs[$key] = html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                }
            }
            return $attrs;
        }

        private function ensureDslVariableToken($token)
        {
            $token = trim((string)$token);
            if ($token === '') {
                return '';
            }
            if ($token[0] === '$') {
                return $token;
            }
            if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $token)) {
                return $token;
            }
            return '$' . $token;
        }

        private function compileDslExpression($expression)
        {
            $expression = html_entity_decode(trim((string)$expression), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if ($expression === '') {
                return '';
            }

            $expression = preg_replace('/\band\b/i', '&&', $expression);
            $expression = preg_replace('/\bor\b/i', '||', $expression);
            $expression = preg_replace('/\bnot\b/i', '!', $expression);

            $expression = preg_replace_callback('/\b([a-zA-Z_][a-zA-Z0-9_]*(?:\.[a-zA-Z_][a-zA-Z0-9_]*)+)\b/', function ($matches) {
                $path = isset($matches[1]) ? (string)$matches[1] : '';
                if ($path === '') {
                    return '';
                }
                $parts = explode('.', $path);
                if (empty($parts)) {
                    return $path;
                }
                $root = array_shift($parts);
                if ($root === '') {
                    return $path;
                }
                $compiled = '$' . $root;
                foreach ($parts as $part) {
                    if ($part === '') {
                        continue;
                    }
                    $compiled .= "['" . addslashes($part) . "']";
                }
                return $compiled;
            }, $expression);

            return trim((string)$expression);
        }

        private function compileDslForeachExpression($eachRaw)
        {
            $eachRaw = trim((string)$eachRaw);
            if ($eachRaw === '') {
                return '';
            }

            if (preg_match('/^\s*([a-zA-Z_\$][a-zA-Z0-9_\$]*)(?:\s*,\s*([a-zA-Z_\$][a-zA-Z0-9_\$]*))?\s+in\s+(.+)$/i', $eachRaw, $match)) {
                $leftA = $this->ensureDslVariableToken((string)($match[1] ?? ''));
                $leftB = isset($match[2]) && $match[2] !== '' ? $this->ensureDslVariableToken((string)$match[2]) : '';
                $source = $this->compileDslExpression((string)($match[3] ?? ''));
                if ($source === '') {
                    return '';
                }
                if (preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $source)) {
                    $source = '$' . $source;
                }
                if ($leftB !== '') {
                    return $source . ' as ' . $leftA . ' => ' . $leftB;
                }
                return $source . ' as ' . $leftA;
            }

            return $this->compileDslExpression($eachRaw);
        }

        private function normalizeAlternativePhpControlFlow($content)
        {
            $content = (string)$content;
            if ($content === '' || stripos($content, '<?php') === false) {
                return $content;
            }

            $pattern = '/<\?php\s*(if\s*\(.*?\)\s*:|elseif\s*\(.*?\)\s*:|else\s*:|foreach\s*\(.*?\)\s*:|for\s*\(.*?\)\s*:|while\s*\(.*?\)\s*:|switch\s*\(.*?\)\s*:|endif\s*;|endforeach\s*;|endfor\s*;|endwhile\s*;|endswitch\s*;)\s*\?>/is';
            if (!preg_match_all($pattern, $content, $matches, PREG_OFFSET_CAPTURE)) {
                return $content;
            }

            $stack = [];
            $result = '';
            $cursor = 0;
            $entries = count($matches[0]);
            for ($i = 0; $i < $entries; $i++) {
                $full = isset($matches[0][$i][0]) ? (string)$matches[0][$i][0] : '';
                $offset = isset($matches[0][$i][1]) ? (int)$matches[0][$i][1] : -1;
                $innerRaw = isset($matches[1][$i][0]) ? (string)$matches[1][$i][0] : '';
                if ($full === '' || $offset < 0) {
                    continue;
                }

                $inner = strtolower(trim($innerRaw));
                $appendToken = true;
                $pushType = '';
                $popType = '';

                if (preg_match('/^if\s*\(/', $inner)) {
                    $pushType = 'if';
                } elseif (preg_match('/^foreach\s*\(/', $inner)) {
                    $pushType = 'foreach';
                } elseif (preg_match('/^for\s*\(/', $inner)) {
                    $pushType = 'for';
                } elseif (preg_match('/^while\s*\(/', $inner)) {
                    $pushType = 'while';
                } elseif (preg_match('/^switch\s*\(/', $inner)) {
                    $pushType = 'switch';
                } elseif (preg_match('/^elseif\s*\(/', $inner) || preg_match('/^else\s*:/', $inner)) {
                    if (empty($stack) || end($stack) !== 'if') {
                        $appendToken = false;
                    }
                } elseif (preg_match('/^endif\b/', $inner)) {
                    $popType = 'if';
                } elseif (preg_match('/^endforeach\b/', $inner)) {
                    $popType = 'foreach';
                } elseif (preg_match('/^endfor\b/', $inner)) {
                    $popType = 'for';
                } elseif (preg_match('/^endwhile\b/', $inner)) {
                    $popType = 'while';
                } elseif (preg_match('/^endswitch\b/', $inner)) {
                    $popType = 'switch';
                }

                if ($popType !== '') {
                    if (empty($stack)) {
                    } elseif (end($stack) === $popType) {
                        array_pop($stack);
                    } else {
                        $matchIndex = -1;
                        for ($scan = count($stack) - 1; $scan >= 0; $scan--) {
                            if ((string)$stack[$scan] === $popType) {
                                $matchIndex = $scan;
                                break;
                            }
                        }
                        if ($matchIndex >= 0) {
                            while (count($stack) > $matchIndex) {
                                array_pop($stack);
                            }
                        }
                    }
                }

                $result .= substr($content, $cursor, max(0, $offset - $cursor));
                if ($appendToken) {
                    $result .= $full;
                }
                $cursor = $offset + strlen($full);

                if ($appendToken && $pushType !== '') {
                    $stack[] = $pushType;
                }
            }

            $result .= substr($content, $cursor);

            return (string)$result;
        }

        public function hasUnbalancedAlternativePhpControlFlow($content)
        {
            $analysis = $this->analyzeAlternativePhpControlFlow($content, 0);
            return !empty($analysis['unbalanced']);
        }

        public function buildAlternativePhpControlFlowDebug($content, $detailLimit = 20)
        {
            return $this->analyzeAlternativePhpControlFlow($content, $detailLimit);
        }

        private function mapAlternativeOpenTokenType($tokenId)
        {
            $tokenId = (int)$tokenId;
            if ($tokenId === T_IF) {
                return 'if';
            }
            if ($tokenId === T_FOREACH) {
                return 'foreach';
            }
            if ($tokenId === T_FOR) {
                return 'for';
            }
            if ($tokenId === T_WHILE) {
                return 'while';
            }
            if ($tokenId === T_SWITCH) {
                return 'switch';
            }
            return '';
        }

        private function mapAlternativeEndTokenType($tokenId)
        {
            $tokenId = (int)$tokenId;
            if ($tokenId === T_ENDIF) {
                return 'if';
            }
            if ($tokenId === T_ENDFOREACH) {
                return 'foreach';
            }
            if ($tokenId === T_ENDFOR) {
                return 'for';
            }
            if ($tokenId === T_ENDWHILE) {
                return 'while';
            }
            if ($tokenId === T_ENDSWITCH) {
                return 'switch';
            }
            return '';
        }

        private function nextMeaningfulPhpToken(array $tokens, $startIndex)
        {
            $count = count($tokens);
            $index = (int)$startIndex;
            if ($index < -1) {
                $index = -1;
            }
            for ($i = $index + 1; $i < $count; $i++) {
                $token = $tokens[$i];
                if (is_array($token)) {
                    $tokenId = isset($token[0]) ? (int)$token[0] : 0;
                    if (
                        $tokenId === T_WHITESPACE
                        || $tokenId === T_COMMENT
                        || $tokenId === T_DOC_COMMENT
                    ) {
                        continue;
                    }
                    return ['index' => $i, 'token' => $token];
                }
                if (trim((string)$token) === '') {
                    continue;
                }
                return ['index' => $i, 'token' => $token];
            }
            return null;
        }

        private function findAlternativeConditionCloseIndex(array $tokens, $openTokenIndex)
        {
            $openTokenIndex = (int)$openTokenIndex;
            $parenStartInfo = $this->nextMeaningfulPhpToken($tokens, $openTokenIndex);
            if (!is_array($parenStartInfo)) {
                return null;
            }
            $parenStartToken = $parenStartInfo['token'];
            if (!is_string($parenStartToken) || $parenStartToken !== '(') {
                return null;
            }

            $depth = 1;
            $count = count($tokens);
            for ($i = ((int)$parenStartInfo['index']) + 1; $i < $count; $i++) {
                $token = $tokens[$i];
                if (!is_string($token)) {
                    continue;
                }
                if ($token === '(') {
                    $depth++;
                    continue;
                }
                if ($token === ')') {
                    $depth--;
                    if ($depth === 0) {
                        return $i;
                    }
                }
            }
            return null;
        }

        private function detectAlternativeOpenTypeFromToken(array $tokens, $index, $tokenId)
        {
            $type = $this->mapAlternativeOpenTokenType($tokenId);
            if ($type === '') {
                return '';
            }

            $closeParenIndex = $this->findAlternativeConditionCloseIndex($tokens, $index);
            if ($closeParenIndex === null) {
                return '';
            }

            $nextInfo = $this->nextMeaningfulPhpToken($tokens, $closeParenIndex);
            if (!is_array($nextInfo)) {
                return '';
            }
            $nextToken = $nextInfo['token'];
            if (is_string($nextToken) && $nextToken === ':') {
                return $type;
            }
            return '';
        }

        private function detectAlternativeIfBranchFromToken(array $tokens, $index, $tokenId)
        {
            $tokenId = (int)$tokenId;
            if ($tokenId !== T_ELSE && $tokenId !== T_ELSEIF) {
                return '';
            }

            if ($tokenId === T_ELSE) {
                $nextInfo = $this->nextMeaningfulPhpToken($tokens, $index);
                if (is_array($nextInfo) && isset($nextInfo['token']) && $nextInfo['token'] === ':') {
                    return 'else';
                }
                return '';
            }

            $closeParenIndex = $this->findAlternativeConditionCloseIndex($tokens, $index);
            if ($closeParenIndex === null) {
                return '';
            }
            $nextInfo = $this->nextMeaningfulPhpToken($tokens, $closeParenIndex);
            if (is_array($nextInfo) && isset($nextInfo['token']) && $nextInfo['token'] === ':') {
                return 'elseif';
            }
            return '';
        }

        private function analyzeAlternativePhpControlFlow($content, $detailLimit = 20)
        {
            $content = (string)$content;
            $detailLimit = (int)$detailLimit;
            if ($detailLimit < 0) {
                $detailLimit = 0;
            }
            if ($detailLimit > 200) {
                $detailLimit = 200;
            }

            $result = [
                'unbalanced' => false,
                'tokenized' => false,
                'contentLength' => strlen($content),
                'issueTotal' => 0,
                'issues' => [],
                'openCounts' => [
                    'if' => 0,
                    'foreach' => 0,
                    'for' => 0,
                    'while' => 0,
                    'switch' => 0
                ],
                'closeCounts' => [
                    'if' => 0,
                    'foreach' => 0,
                    'for' => 0,
                    'while' => 0,
                    'switch' => 0
                ],
                'remainingStack' => []
            ];

            if ($content === '' || stripos($content, '<?php') === false) {
                return $result;
            }

            $tokens = @token_get_all($content);
            if (!is_array($tokens)) {
                $result['unbalanced'] = true;
                $result['issueTotal'] = 1;
                if ($detailLimit > 0) {
                    $result['issues'][] = [
                        'kind' => 'tokenize_failed',
                        'message' => 'token_get_all returned non-array'
                    ];
                }
                return $result;
            }
            $result['tokenized'] = true;

            $issues = [];
            $issueTotal = 0;
            $appendIssue = function (array $issue) use (&$issues, &$issueTotal, $detailLimit) {
                $issueTotal++;
                if ($detailLimit > 0 && count($issues) < $detailLimit) {
                    $issues[] = $issue;
                }
            };

            $stack = [];
            $tokenCount = count($tokens);
            for ($i = 0; $i < $tokenCount; $i++) {
                $token = $tokens[$i];
                if (!is_array($token)) {
                    continue;
                }
                $tokenId = isset($token[0]) ? (int)$token[0] : 0;
                $tokenLine = isset($token[2]) ? (int)$token[2] : 0;

                $openType = $this->detectAlternativeOpenTypeFromToken($tokens, $i, $tokenId);
                if ($openType !== '') {
                    if (isset($result['openCounts'][$openType])) {
                        $result['openCounts'][$openType]++;
                    }
                    $stack[] = ['type' => $openType, 'line' => $tokenLine];
                    continue;
                }

                $branchType = $this->detectAlternativeIfBranchFromToken($tokens, $i, $tokenId);
                if ($branchType !== '') {
                    $topType = '';
                    if (!empty($stack)) {
                        $top = end($stack);
                        if (is_array($top) && isset($top['type'])) {
                            $topType = (string)$top['type'];
                        }
                    }
                    if ($topType !== 'if') {
                        $appendIssue([
                            'kind' => 'unexpected_branch',
                            'branch' => $branchType,
                            'line' => $tokenLine,
                            'expected' => 'if',
                            'stackTop' => $topType
                        ]);
                    }
                    continue;
                }

                $closeType = $this->mapAlternativeEndTokenType($tokenId);
                if ($closeType === '') {
                    continue;
                }
                if (isset($result['closeCounts'][$closeType])) {
                    $result['closeCounts'][$closeType]++;
                }

                if (empty($stack)) {
                    $appendIssue([
                        'kind' => 'unexpected_close',
                        'close' => $closeType,
                        'line' => $tokenLine,
                        'expected' => ''
                    ]);
                    continue;
                }

                $top = end($stack);
                $topType = isset($top['type']) ? (string)$top['type'] : '';
                $topLine = isset($top['line']) ? (int)$top['line'] : 0;
                if ($topType !== $closeType) {
                    $appendIssue([
                        'kind' => 'mismatched_close',
                        'close' => $closeType,
                        'line' => $tokenLine,
                        'expected' => $topType,
                        'openLine' => $topLine
                    ]);
                    continue;
                }

                array_pop($stack);
            }

            if (!empty($stack)) {
                foreach ($stack as $item) {
                    $appendIssue([
                        'kind' => 'unclosed_open',
                        'open' => isset($item['type']) ? (string)$item['type'] : '',
                        'line' => isset($item['line']) ? (int)$item['line'] : 0
                    ]);
                }
            }

            $result['issueTotal'] = $issueTotal;
            $result['issues'] = $issues;
            $result['unbalanced'] = $issueTotal > 0;

            if (!empty($stack)) {
                $tail = array_slice($stack, -12);
                foreach ($tail as $item) {
                    if (!is_array($item)) {
                        continue;
                    }
                    $result['remainingStack'][] = [
                        'type' => isset($item['type']) ? (string)$item['type'] : '',
                        'line' => isset($item['line']) ? (int)$item['line'] : 0
                    ];
                }
            }

            return $result;
        }
        private function detectInvalidLoopJumpUsage($code)
        {
            $code = (string)$code;
            if (trim($code) === '') {
                return null;
            }

            $tokenSource = $code;
            $lineOffset = 0;
            if (strpos($code, '<?') === false) {
                $tokenSource = "<?php\n" . $code;
                $lineOffset = 1;
            }

            $tokens = @token_get_all($tokenSource);
            if (!is_array($tokens)) {
                return null;
            }

            $contexts = [];
            $pendingContext = null;
            $pendingParenDepth = null;
            $braceLevel = 0;

            $popTopContextOfType = function ($type) use (&$contexts) {
                if (empty($contexts)) {
                    return false;
                }
                $lastIndex = count($contexts) - 1;
                $topType = (string)($contexts[$lastIndex]['type'] ?? '');
                if ($topType !== (string)$type) {
                    return false;
                }
                array_pop($contexts);
                return true;
            };

            $hasJumpContext = function () use (&$contexts) {
                for ($i = count($contexts) - 1; $i >= 0; $i--) {
                    $type = (string)($contexts[$i]['type'] ?? '');
                    if ($type === 'loop' || $type === 'switch') {
                        return true;
                    }
                }
                return false;
            };

            foreach ($tokens as $token) {
                if (is_string($token)) {
                    if ($pendingContext !== null) {
                        if ($token === '(') {
                            if ($pendingParenDepth === null) {
                                $pendingParenDepth = 1;
                            } else {
                                $pendingParenDepth++;
                            }
                            continue;
                        }
                        if ($token === ')' && $pendingParenDepth !== null && $pendingParenDepth > 0) {
                            $pendingParenDepth--;
                            continue;
                        }
                    }

                    if ($token === '{') {
                        $braceLevel++;
                        if ($pendingContext !== null) {
                            $contexts[] = [
                                'type' => $pendingContext,
                                'braceLevel' => $braceLevel,
                                'altSyntax' => false
                            ];
                            $pendingContext = null;
                            $pendingParenDepth = null;
                        }
                        continue;
                    }

                    if ($token === '}') {
                        for ($i = count($contexts) - 1; $i >= 0; $i--) {
                            $ctxBrace = $contexts[$i]['braceLevel'] ?? null;
                            if ($ctxBrace === $braceLevel) {
                                array_splice($contexts, $i, 1);
                            }
                        }
                        if ($braceLevel > 0) {
                            $braceLevel--;
                        }
                        continue;
                    }

                    if ($token === ':') {
                        if ($pendingContext !== null && ($pendingParenDepth === null || $pendingParenDepth === 0)) {
                            $contexts[] = [
                                'type' => $pendingContext,
                                'braceLevel' => null,
                                'altSyntax' => true
                            ];
                            $pendingContext = null;
                            $pendingParenDepth = null;
                        }
                        continue;
                    }

                    if ($token === ';') {
                        if ($pendingContext !== null) {
                            if ($pendingParenDepth !== null && $pendingParenDepth > 0) {
                                continue;
                            }
                            $pendingContext = null;
                            $pendingParenDepth = null;
                        }
                        continue;
                    }

                    continue;
                }

                $id = (int)$token[0];
                $line = isset($token[2]) ? (int)$token[2] : 0;

                if ($id === T_FOREACH || $id === T_FOR || $id === T_WHILE) {
                    $pendingContext = 'loop';
                    $pendingParenDepth = 0;
                    continue;
                }

                if ($id === T_SWITCH) {
                    $pendingContext = 'switch';
                    $pendingParenDepth = 0;
                    continue;
                }

                if ($id === T_ENDFOREACH || $id === T_ENDFOR || $id === T_ENDWHILE) {
                    $popTopContextOfType('loop');
                    continue;
                }

                if (defined('T_ENDSWITCH') && $id === T_ENDSWITCH) {
                    $popTopContextOfType('switch');
                    continue;
                }

                if ($id === T_CONTINUE) {
                    if (!$hasJumpContext()) {
                        return [
                            'keyword' => 'continue',
                            'line' => $line,
                            'lineOffset' => $lineOffset
                        ];
                    }
                    continue;
                }

                if ($id === T_BREAK) {
                    if (!$hasJumpContext()) {
                        return [
                            'keyword' => 'break',
                            'line' => $line,
                            'lineOffset' => $lineOffset
                        ];
                    }
                    continue;
                }
            }

            return null;
        }
        private function compileDslTemplate($content)
        {
            $content = (string)$content;
            if ($content === '') {
                return $content;
            }
            if (stripos($content, 'zonely:') === false && stripos($content, '<z-') === false) {
                return $content;
            }

            $self = $this;
            $dslControlStack = [];
            $dslOpenTokenMap = [];
            $dslBranchTokenMap = [];
            $dslTokenSeq = 0;
            $nextDslToken = function ($prefix) use (&$dslTokenSeq) {
                $dslTokenSeq++;
                return '__ZN_DSL_' . strtoupper((string)$prefix) . '_' . $dslTokenSeq . '__';
            };
            $renderCloseTag = function ($tag) {
                $tag = strtolower(trim((string)$tag));
                if ($tag === 'foreach') {
                    return '<?php endforeach; ?>';
                }
                if ($tag === 'for') {
                    return '<?php endfor; ?>';
                }
                if ($tag === 'while') {
                    return '<?php endwhile; ?>';
                }
                return '<?php endif; ?>';
            };
            $renderOpenTag = function ($tag, array $attrs, $selfClosing = false) use ($self) {
                $tag = strtolower(trim((string)$tag));
                $testExpr = isset($attrs['test']) ? (string)$attrs['test'] : (isset($attrs['expr']) ? (string)$attrs['expr'] : '');
                $testExpr = $self->compileDslExpression($testExpr);
                switch ($tag) {
                    case 'if':
                        if ($testExpr === '') {
                            return '';
                        }
                        if ($selfClosing) {
                            return '<?php if (' . $testExpr . '): ?><?php endif; ?>';
                        }
                        return '<?php if (' . $testExpr . '): ?>';

                    case 'elseif':
                        if ($testExpr === '') {
                            return '';
                        }
                        return '<?php elseif (' . $testExpr . '): ?>';

                    case 'else':
                        return '<?php else: ?>';

                    case 'foreach':
                        $each = isset($attrs['each']) ? (string)$attrs['each'] : (isset($attrs['expr']) ? (string)$attrs['expr'] : '');
                        $compiledEach = $self->compileDslForeachExpression($each);
                        if ($compiledEach === '') {
                            return '';
                        }
                        if ($selfClosing) {
                            return '<?php foreach (' . $compiledEach . '): ?><?php endforeach; ?>';
                        }
                        return '<?php foreach (' . $compiledEach . '): ?>';

                    case 'for':
                        $forExpr = $testExpr !== '' ? $testExpr : (isset($attrs['for']) ? $self->compileDslExpression((string)$attrs['for']) : '');
                        if ($forExpr === '') {
                            return '';
                        }
                        if ($selfClosing) {
                            return '<?php for (' . $forExpr . '): ?><?php endfor; ?>';
                        }
                        return '<?php for (' . $forExpr . '): ?>';

                    case 'while':
                        if ($testExpr === '') {
                            return '';
                        }
                        if ($selfClosing) {
                            return '<?php while (' . $testExpr . '): ?><?php endwhile; ?>';
                        }
                        return '<?php while (' . $testExpr . '): ?>';

                    case 'echo':
                        $echoExpr = $testExpr !== '' ? $testExpr : (isset($attrs['value']) ? $self->compileDslExpression((string)$attrs['value']) : '');
                        if ($echoExpr === '') {
                            return '';
                        }
                        return '<?=' . ' ' . $echoExpr . ' ?>';

                    case 'set':
                        $var = $self->ensureDslVariableToken((string)($attrs['var'] ?? ''));
                        if ($var === '') {
                            return '';
                        }
                        $valueExpr = isset($attrs['value']) ? $self->compileDslExpression((string)$attrs['value']) : '';
                        if ($valueExpr === '') {
                            $valueExpr = 'null';
                        }
                        return '<?php ' . $var . ' = ' . $valueExpr . '; ?>';

                    case 'php':
                        $code = trim((string)($attrs['code'] ?? $attrs['expr'] ?? ''));
                        if ($code === '') {
                            return '';
                        }
                        return '<?php ' . $code . ' ?>';

                    case 'include':
                        $expr = isset($attrs['expr']) ? $self->compileDslExpression((string)$attrs['expr']) : '';
                        if ($expr !== '') {
                            return '<?php require_once(' . $expr . '); ?>';
                        }
                        $file = trim((string)($attrs['file'] ?? ''));
                        if ($file === '') {
                            return '';
                        }
                        $file = str_replace('\\', '/', ltrim($file, '/'));
                        return '<?php require_once(__ROOT__ . \'/' . addslashes($file) . '\'); ?>';

                    case 'widget':
                        $widgetName = trim((string)($attrs['name'] ?? $attrs['type'] ?? ''));
                        if ($widgetName === '') {
                            return '';
                        }
                        $widgetArg = var_export($widgetName, true);
                        if ($selfClosing) {
                            return '<?php if (function_exists(\'isWidgetActive\') && isWidgetActive(' . $widgetArg . ')): ?><?php endif; ?>';
                        }
                        return '<?php if (function_exists(\'isWidgetActive\') && isWidgetActive(' . $widgetArg . ')): ?>';
                }
                return '';
            };

            $content = preg_replace_callback('/<\s*(?:zonely:|z-)(if|elseif|else|foreach|for|while|echo|set|php|include|widget)\b([^>]*)\/\s*>/i', function ($matches) use ($self, $renderOpenTag, &$dslControlStack, &$dslBranchTokenMap, $nextDslToken) {
                $tag = isset($matches[1]) ? (string)$matches[1] : '';
                $tag = strtolower(trim($tag));
                if ($tag === 'elseif' || $tag === 'else') {
                    $attrs = $self->parseDslAttributes(isset($matches[2]) ? (string)$matches[2] : '');
                    $branchCode = $renderOpenTag($tag, $attrs, false);
                    if ($branchCode === '') {
                        return '';
                    }
                    $normalizedTag = isset($matches[0]) ? (string)$matches[0] : '';
                    $normalizedTag = preg_replace('/\/\s*>$/', '>', $normalizedTag);
                    return is_string($normalizedTag) ? $normalizedTag : $branchCode;
                }
                $attrs = $self->parseDslAttributes(isset($matches[2]) ? (string)$matches[2] : '');
                return $renderOpenTag($tag, $attrs, true);
            }, $content);

            $content = preg_replace_callback('/<\s*(?:zonely:|z-)(if|elseif|else|foreach|for|while|widget)\b([^>]*)>/i', function ($matches) use ($self, $renderOpenTag, &$dslControlStack, &$dslOpenTokenMap, &$dslBranchTokenMap, $nextDslToken) {
                $tag = isset($matches[1]) ? (string)$matches[1] : '';
                $tag = strtolower(trim($tag));
                if ($tag === 'elseif' || $tag === 'else') {
                    $attrs = $self->parseDslAttributes(isset($matches[2]) ? (string)$matches[2] : '');
                    $branchCode = $renderOpenTag($tag, $attrs, false);
                    if ($branchCode === '') {
                        return '';
                    }
                    $token = $nextDslToken('branch');
                    $linkedOpenToken = '';
                    $fallback = false;
                    if (empty($dslControlStack)) {
                        $fallback = true;
                    } else {
                        $stackTop = end($dslControlStack);
                        $stackType = is_array($stackTop) ? (string)($stackTop['type'] ?? '') : (string)$stackTop;
                        if ($stackType !== 'if') {
                            $fallback = true;
                        } elseif (is_array($stackTop) && isset($stackTop['token'])) {
                            $linkedOpenToken = (string)$stackTop['token'];
                        }
                    }
                    $dslBranchTokenMap[$token] = [
                        'code' => $branchCode,
                        'openToken' => $linkedOpenToken,
                        'fallback' => $fallback
                    ];
                    return $token;
                }
                $attrs = $self->parseDslAttributes(isset($matches[2]) ? (string)$matches[2] : '');
                $rendered = $renderOpenTag($tag, $attrs, false);
                if ($rendered !== '' && in_array($tag, ['if', 'foreach', 'for', 'while', 'widget'], true)) {
                    $token = $nextDslToken('open');
                    $dslOpenTokenMap[$token] = [
                        'code' => $rendered,
                        'matched' => false
                    ];
                    $dslControlStack[] = [
                        'type' => $tag,
                        'token' => $token
                    ];
                    return $token;
                }
                return $rendered;
            }, $content);

            $content = preg_replace_callback('/<\s*\/\s*(?:zonely:|z-)(if|foreach|for|while|widget)\s*>/i', function ($matches) use (&$dslControlStack, &$dslOpenTokenMap, $renderCloseTag) {
                $tag = strtolower(trim((string)($matches[1] ?? '')));
                $closeCode = $renderCloseTag($tag);
                if ($closeCode === '') {
                    return '';
                }

                if (empty($dslControlStack)) {
                    return $closeCode;
                }

                $top = end($dslControlStack);
                $topType = is_array($top) ? (string)($top['type'] ?? '') : (string)$top;

                if ($topType !== $tag) {
                    return $closeCode;
                }

                array_pop($dslControlStack);

                if (is_array($top) && isset($top['token'])) {
                    $openToken = (string)$top['token'];
                    if ($openToken !== '' && isset($dslOpenTokenMap[$openToken])) {
                        $dslOpenTokenMap[$openToken]['matched'] = true;
                    }
                }

                return $closeCode;
            }, $content);

            if (!empty($dslBranchTokenMap)) {
                foreach ($dslBranchTokenMap as $token => $meta) {
                    $openToken = isset($meta['openToken']) ? (string)$meta['openToken'] : '';
                    $branchCode = isset($meta['code']) ? (string)$meta['code'] : '';
                    $isFallback = !empty($meta['fallback']);
                    $isOpenKnown = ($openToken !== '') && isset($dslOpenTokenMap[$openToken]);
                    $content = str_replace((string)$token, ($isOpenKnown || $isFallback) ? $branchCode : '', (string)$content);
                }
            }

            if (!empty($dslOpenTokenMap)) {
                foreach ($dslOpenTokenMap as $token => $meta) {
                    $openCode = isset($meta['code']) ? (string)$meta['code'] : '';
                    $content = str_replace((string)$token, $openCode, (string)$content);
                }
            }

            return $this->normalizeAlternativePhpControlFlow((string)$content);
        }

        private function sanitizeSectionIdPart($value)
        {
            $value = strtolower(trim((string)$value));
            $value = preg_replace('/[^a-z0-9_\-]+/', '_', $value);
            $value = trim((string)$value, '_');
            if ($value === '') {
                return '';
            }
            if (strlen($value) > 64) {
                $value = substr($value, 0, 64);
            }
            return $value;
        }

        private function makeDisplaySectionId($prefix, $suffix, $seed, array &$usedSectionNames)
        {
            $prefixPart = $this->sanitizeSectionIdPart($prefix);
            if ($prefixPart === '') {
                $prefixPart = 'section';
            }

            $suffixPart = $this->sanitizeSectionIdPart($suffix);
            if ($suffixPart === '') {
                $seedText = trim((string)$seed);
                if ($seedText === '') {
                    $seedText = $prefixPart;
                }
                $suffixPart = 'id_' . strtolower(substr(sha1($seedText), 0, 10));
            }

            $name = strtoupper($prefixPart . '_' . $suffixPart);
            if (!isset($usedSectionNames[$name])) {
                $usedSectionNames[$name] = 1;
                return $name;
            }

            $usedSectionNames[$name]++;
            $variantIndex = (int)$usedSectionNames[$name] - 2;
            $variantLabels = [
                'ALT',
                'EXTRA',
                'DETAIL',
                'SECONDARY',
                'SUPPORT',
                'INLINE',
                'AUX',
                'EXT'
            ];

            if (isset($variantLabels[$variantIndex])) {
                return $name . '_' . $variantLabels[$variantIndex];
            }

            $alphabetIndex = $variantIndex - count($variantLabels);
            if ($alphabetIndex >= 0 && $alphabetIndex < 26) {
                return $name . '_VARIANT_' . chr(65 + $alphabetIndex);
            }

            $variant = strtoupper(substr(sha1((string)$seed . '|' . (string)$usedSectionNames[$name]), 0, 6));
            return $name . '_VARIANT_' . $variant;
        }

        private function buildDisplayTemplateSectionPrefix($relativePath)
        {
            $relativePath = $this->normalizeRelativePath($relativePath);
            if ($relativePath === '') {
                return '';
            }

            $baseName = pathinfo($relativePath, PATHINFO_FILENAME);
            $baseName = is_string($baseName) ? $baseName : '';
            if ($baseName === '') {
                return '';
            }

            return $this->sanitizeSectionIdPart(str_replace('.', '_', $baseName));
        }

        private function makeTemplateDisplaySectionId($templatePrefix, $prefix, $suffix, $seed, array &$usedSectionNames)
        {
            $templatePrefix = $this->sanitizeSectionIdPart($templatePrefix);
            $normalizedPrefix = $this->sanitizeSectionIdPart($prefix);
            $skipTemplatePrefixes = [
                'head' => true,
                'script' => true,
                'style' => true
            ];

            if ($templatePrefix !== '' && !isset($skipTemplatePrefixes[$normalizedPrefix])) {
                $prefix = $templatePrefix . '_' . $prefix;
            }

            return $this->makeDisplaySectionId($prefix, $suffix, $seed, $usedSectionNames);
        }

        private function extractSectionAttributeValue($attrs, $name)
        {
            $attrs = (string)$attrs;
            $name = preg_quote((string)$name, '/');
            if (preg_match('/\b' . $name . '\s*=\s*(["\'])(.*?)\1/i', $attrs, $match)) {
                return trim((string)($match[2] ?? ''));
            }
            if (preg_match('/\b' . $name . '\s*=\s*([^\s>]+)/i', $attrs, $match)) {
                return trim((string)($match[1] ?? ''));
            }
            return '';
        }

        private function buildSectionPathSuffix($value)
        {
            $value = trim((string)$value);
            if ($value === '') {
                return '';
            }
            $parsed = @parse_url($value);
            if (is_array($parsed) && isset($parsed['path']) && $parsed['path'] !== '') {
                $value = (string)$parsed['path'];
            }
            $value = str_replace('\\', '/', $value);
            $value = trim($value, '/');
            if ($value === '') {
                return '';
            }
            $parts = explode('/', $value);
            $partCount = count($parts);
            if ($partCount > 3) {
                $parts = array_slice($parts, $partCount - 3, 3);
            }
            $suffix = implode('_', $parts);
            $suffix = strtolower($suffix);
            $suffix = preg_replace('/[^a-z0-9_\-]+/', '_', $suffix);
            $suffix = trim((string)$suffix, '_');
            if ($suffix === '') {
                return '';
            }
            if (strlen($suffix) > 64) {
                $suffix = substr($suffix, -64);
            }
            return $suffix;
        }

        private function sanitizeDisplaySectionToken($value)
        {
            $value = strtolower(trim((string)$value));
            $value = str_replace('-', '_', $value);
            $value = preg_replace('/[^a-z0-9_]+/', '_', $value);
            $value = trim((string)$value, '_');
            if ($value === '') {
                return '';
            }
            $value = preg_replace('/_+/', '_', $value);
            if (strlen($value) > 64) {
                $value = substr($value, 0, 64);
            }
            return (string)$value;
        }

        private function isDisplaySectionSelfClosingTag($tagMarkup)
        {
            $tagMarkup = trim((string)$tagMarkup);
            if ($tagMarkup === '') {
                return true;
            }
            return (bool)preg_match('/\/\s*>$/', $tagMarkup);
        }

        private function findDisplaySectionElementEnd($content, $tag, $openTagStart, $openTagMarkup)
        {
            $content = (string)$content;
            $tag = strtolower(trim((string)$tag));
            $openTagMarkup = (string)$openTagMarkup;
            $openTagStart = (int)$openTagStart;

            if ($content === '' || $tag === '' || $openTagMarkup === '' || $this->isDisplaySectionSelfClosingTag($openTagMarkup)) {
                return null;
            }

            $searchOffset = $openTagStart + strlen($openTagMarkup);
            $pattern = '/<\/?' . preg_quote($tag, '/') . '\b[^>]*>/i';
            if (!preg_match_all($pattern, $content, $matches, PREG_OFFSET_CAPTURE, $searchOffset)) {
                return null;
            }

            $depth = 1;
            foreach ($matches[0] as $match) {
                $token = isset($match[0]) ? (string)$match[0] : '';
                $offset = isset($match[1]) ? (int)$match[1] : 0;
                if ($token === '') {
                    continue;
                }
                if (stripos($token, '</') === 0) {
                    $depth--;
                    if ($depth === 0) {
                        return $offset + strlen($token);
                    }
                    continue;
                }
                if ($this->isDisplaySectionSelfClosingTag($token)) {
                    continue;
                }
                $depth++;
            }

            return null;
        }

        private function buildDisplayElementSectionMeta($tag, $attrs)
        {
            $tag = strtolower(trim((string)$tag));
            $attrs = (string)$attrs;
            if ($tag === '') {
                return null;
            }

            $classAttr = '';
            if (preg_match('/\bclass\s*=\s*(["\'])(.*?)\1/i', $attrs, $classMatch)) {
                $classAttr = isset($classMatch[2]) ? trim((string)$classMatch[2]) : '';
            }

            $componentMatchers = [
                ['prefix' => 'modal', 'pattern' => '/\bmodal\b/i', 'priority' => 260],
                ['prefix' => 'offcanvas', 'pattern' => '/\boffcanvas\b/i', 'priority' => 250],
                ['prefix' => 'navbar', 'pattern' => '/\bnavbar\b/i', 'priority' => 240],
                ['prefix' => 'card', 'pattern' => '/\bcard(?:-[a-z0-9\-]+)?\b/i', 'priority' => 230],
                ['prefix' => 'accordion', 'pattern' => '/\baccordion\b/i', 'priority' => 220],
                ['prefix' => 'tabs', 'pattern' => '/\b(?:tab-pane|nav-tabs|nav-pills)\b/i', 'priority' => 210],
                ['prefix' => 'list_group', 'pattern' => '/\blist-group\b/i', 'priority' => 200],
                ['prefix' => 'widget', 'pattern' => '/\bwidget(?:-[a-z0-9\-]+)?\b/i', 'priority' => 190]
            ];
            if ($classAttr !== '') {
                foreach ($componentMatchers as $matcher) {
                    if (preg_match($matcher['pattern'], $classAttr)) {
                        return [
                            'prefix' => (string)$matcher['prefix'],
                            'priority' => (int)$matcher['priority'],
                            'class' => $classAttr
                        ];
                    }
                }
            }

            $tagPriorities = [
                'header' => 150,
                'footer' => 150,
                'nav' => 145,
                'article' => 130,
                'aside' => 130,
                'form' => 125,
                'table' => 125
            ];
            if (isset($tagPriorities[$tag])) {
                return [
                    'prefix' => $tag,
                    'priority' => (int)$tagPriorities[$tag],
                    'class' => $classAttr
                ];
            }

            $idAttr = $this->extractSectionAttributeValue($attrs, 'id');
            if ($idAttr !== '' && in_array($tag, ['main', 'section', 'div'], true)) {
                return [
                    'prefix' => $tag,
                    'priority' => 110,
                    'class' => $classAttr
                ];
            }

            return null;
        }

        private function buildDisplayElementSectionSuffix($tag, $attrs, $classAttr = '', $prefix = '')
        {
            $tag = strtolower(trim((string)$tag));
            $attrs = (string)$attrs;
            $classAttr = trim((string)$classAttr);
            $prefix = $this->sanitizeDisplaySectionToken($prefix);

            $cleanupToken = function ($token) use ($tag, $prefix) {
                $token = $this->sanitizeDisplaySectionToken($token);
                if ($token === '') {
                    return '';
                }

                $removals = array_filter([
                    $tag,
                    $prefix,
                    $tag . '_' . $prefix,
                    $prefix . '_' . $tag
                ]);

                foreach ($removals as $removal) {
                    $quoted = preg_quote((string)$removal, '/');
                    $updated = preg_replace('/^' . $quoted . '_/i', '', $token);
                    if (is_string($updated)) {
                        $token = $updated;
                    }
                    $updated = preg_replace('/_' . $quoted . '$/i', '', $token);
                    if (is_string($updated)) {
                        $token = $updated;
                    }
                }

                $token = trim((string)$token, '_');
                return $token !== '' ? $token : 'main';
            };

            $idAttr = $this->extractSectionAttributeValue($attrs, 'id');
            if ($idAttr !== '') {
                return $cleanupToken($idAttr);
            }

            if ($classAttr !== '') {
                $ignoredClasses = [
                    'container',
                    'container_fluid',
                    'row',
                    'show',
                    'hide',
                    'active',
                    'fade',
                    'collapse',
                    'collapsed',
                    'open',
                    'closed',
                    'd_block',
                    'd_flex',
                    'd_none',
                    'shadow',
                    'shadow_sm',
                    'shadow_lg',
                    'text_center',
                    'text_start',
                    'text_end',
                    'justify_content_center',
                    'justify_content_between',
                    'align_items_center',
                    'w_100',
                    'h_100'
                ];
                $classParts = preg_split('/\s+/', $classAttr);
                if (is_array($classParts)) {
                    foreach ($classParts as $classPart) {
                        $clean = $this->sanitizeDisplaySectionToken($classPart);
                        if (
                            $clean === ''
                            || in_array($clean, $ignoredClasses, true)
                            || preg_match('/^(container(?:_fluid)?|row|col(?:_[a-z0-9_]+)?)$/i', $clean)
                        ) {
                            continue;
                        }
                        return $cleanupToken($clean);
                    }
                }
            }

            return 'main';
        }

        private function displaySectionRangesOverlap($start, $end, array $ranges)
        {
            $start = (int)$start;
            $end = (int)$end;
            foreach ($ranges as $range) {
                $rangeStart = isset($range['start']) ? (int)$range['start'] : 0;
                $rangeEnd = isset($range['end']) ? (int)$range['end'] : 0;
                if ($start < $rangeEnd && $end > $rangeStart) {
                    return true;
                }
            }
            return false;
        }

        private function annotateDisplayElementSections($content, array &$usedSectionNames, $templatePrefix = '')
        {
            $content = (string)$content;
            if ($content === '') {
                return $content;
            }

            if (!preg_match_all('/<([a-z0-9]+)\b([^>]*)>/i', $content, $matches, PREG_OFFSET_CAPTURE | PREG_SET_ORDER)) {
                return $content;
            }

            $candidates = [];
            foreach ($matches as $match) {
                $fullTag = isset($match[0][0]) ? (string)$match[0][0] : '';
                $start = isset($match[0][1]) ? (int)$match[0][1] : -1;
                $tag = isset($match[1][0]) ? strtolower((string)$match[1][0]) : '';
                $attrs = isset($match[2][0]) ? (string)$match[2][0] : '';

                if ($fullTag === '' || $start < 0 || $tag === '') {
                    continue;
                }
                if (in_array($tag, ['html', 'head', 'body', 'style', 'script', 'meta', 'title', 'link'], true)) {
                    continue;
                }

                $meta = $this->buildDisplayElementSectionMeta($tag, $attrs);
                if ($meta === null) {
                    continue;
                }

                $end = $this->findDisplaySectionElementEnd($content, $tag, $start, $fullTag);
                if ($end === null || $end <= $start) {
                    continue;
                }

                $length = $end - $start;
                if ($length < 24) {
                    continue;
                }

                $suffix = $this->buildDisplayElementSectionSuffix(
                    $tag,
                    $attrs,
                    isset($meta['class']) ? (string)$meta['class'] : '',
                    isset($meta['prefix']) ? (string)$meta['prefix'] : ''
                );
                $sectionName = $this->makeTemplateDisplaySectionId(
                    $templatePrefix,
                    (string)$meta['prefix'],
                    $suffix,
                    $fullTag . '|' . $start . '|' . $end,
                    $usedSectionNames
                );

                $candidates[] = [
                    'name' => $sectionName,
                    'start' => $start,
                    'end' => $end,
                    'length' => $length,
                    'priority' => isset($meta['priority']) ? (int)$meta['priority'] : 0
                ];
            }

            if (empty($candidates)) {
                return $content;
            }

            usort($candidates, function ($left, $right) {
                $leftPriority = isset($left['priority']) ? (int)$left['priority'] : 0;
                $rightPriority = isset($right['priority']) ? (int)$right['priority'] : 0;
                if ($leftPriority !== $rightPriority) {
                    return $rightPriority <=> $leftPriority;
                }

                $leftLength = isset($left['length']) ? (int)$left['length'] : 0;
                $rightLength = isset($right['length']) ? (int)$right['length'] : 0;
                if ($leftLength !== $rightLength) {
                    return $leftLength <=> $rightLength;
                }

                $leftStart = isset($left['start']) ? (int)$left['start'] : 0;
                $rightStart = isset($right['start']) ? (int)$right['start'] : 0;
                return $leftStart <=> $rightStart;
            });

            $selected = [];
            foreach ($candidates as $candidate) {
                $start = isset($candidate['start']) ? (int)$candidate['start'] : 0;
                $end = isset($candidate['end']) ? (int)$candidate['end'] : 0;
                if ($this->displaySectionRangesOverlap($start, $end, $selected)) {
                    continue;
                }
                $selected[] = $candidate;
            }

            if (empty($selected)) {
                return $content;
            }

            usort($selected, function ($left, $right) {
                $leftStart = isset($left['start']) ? (int)$left['start'] : 0;
                $rightStart = isset($right['start']) ? (int)$right['start'] : 0;
                return $rightStart <=> $leftStart;
            });

            foreach ($selected as $section) {
                $start = isset($section['start']) ? (int)$section['start'] : 0;
                $end = isset($section['end']) ? (int)$section['end'] : 0;
                $name = isset($section['name']) ? (string)$section['name'] : '';
                if ($name === '' || $end <= $start) {
                    continue;
                }

                $block = substr($content, $start, $end - $start);
                if ($block === false || $block === '') {
                    continue;
                }

                $wrapped = '<!-- ZONELY:SECTION BEGIN ' . $name . ' -->'
                    . $block
                    . '<!-- ZONELY:SECTION END ' . $name . ' -->';

                $content = substr($content, 0, $start) . $wrapped . substr($content, $end);
            }

            return $content;
        }

        private function annotateDisplaySections($content, $relativePath = '')
        {
            $content = (string)$content;
            if ($content === '') {
                return $content;
            }
            if (stripos($content, 'ZONELY:SECTION BEGIN') !== false || stripos($content, 'ZONELY:SECTION BLOCK') !== false) {
                return $content;
            }
            $looksLikeTemplate = (bool)preg_match('/<(html|head|body|div|section|article|aside|main|header|footer|nav|style|script|form|table)\b/i', $content);
            if (!$looksLikeTemplate) {
                return $content;
            }

            $usedSectionNames = [];
            $templatePrefix = $this->buildDisplayTemplateSectionPrefix($relativePath);

            $withStyleSections = preg_replace_callback('/<style\b[^>]*>[\s\S]*?<\/style>/i', function ($matches) use (&$usedSectionNames, $templatePrefix) {
                $block = isset($matches[0]) ? (string)$matches[0] : '';
                $openAttrs = '';
                if (preg_match('/^<style\b([^>]*)>/i', $block, $styleOpen)) {
                    $openAttrs = isset($styleOpen[1]) ? (string)$styleOpen[1] : '';
                }
                $idAttr = $this->extractSectionAttributeValue($openAttrs, 'id');
                $mediaAttr = $this->extractSectionAttributeValue($openAttrs, 'media');
                $suffix = $this->sanitizeDisplaySectionToken($idAttr !== '' ? $idAttr : $mediaAttr);
                if ($suffix === '') {
                    $suffix = 'main';
                }
                $sectionName = $this->makeTemplateDisplaySectionId($templatePrefix, 'style', $suffix, $block, $usedSectionNames);
                return '<!-- ZONELY:SECTION BEGIN ' . $sectionName . ' -->'
                    . $block
                    . '<!-- ZONELY:SECTION END ' . $sectionName . ' -->';
            }, $content);
            if (is_string($withStyleSections)) {
                $content = $withStyleSections;
            }

            $withScriptSections = preg_replace_callback('/<script\b[^>]*>[\s\S]*?<\/script>/i', function ($matches) {
                return isset($matches[0]) ? (string)$matches[0] : '';
            }, $content);
            if (is_string($withScriptSections)) {
                $content = $withScriptSections;
            }

            $withHeadSections = preg_replace_callback('/<head\b[^>]*>[\s\S]*?<\/head>/i', function ($matches) use (&$usedSectionNames, $templatePrefix) {
                $block = isset($matches[0]) ? (string)$matches[0] : '';
                $sectionName = $this->makeTemplateDisplaySectionId($templatePrefix, 'head', 'main', $block, $usedSectionNames);
                return '<!-- ZONELY:SECTION BEGIN ' . $sectionName . ' -->'
                    . $block
                    . '<!-- ZONELY:SECTION END ' . $sectionName . ' -->';
            }, $content);
            if (is_string($withHeadSections)) {
                $content = $withHeadSections;
            }

            $assetIndex = 0;
            $withAssetMarkers = preg_replace_callback('/<link\b[^>]*\brel\s*=\s*(["\'])stylesheet\1[^>]*>/i', function ($matches) use (&$assetIndex, &$usedSectionNames) {
                $assetIndex++;
                $block = isset($matches[0]) ? (string)$matches[0] : '';
                $hrefAttr = $this->extractSectionAttributeValue($block, 'href');
                $suffix = $this->buildSectionPathSuffix($hrefAttr);
                $sectionName = $this->makeDisplaySectionId('style_file', $suffix, $block . '|' . $assetIndex, $usedSectionNames);
                return '<!-- ZONELY:SECTION BLOCK ' . $sectionName . ' -->' . $block;
            }, $content);
            if (is_string($withAssetMarkers)) {
                $content = $withAssetMarkers;
            }
            $content = $this->annotateDisplayElementSections($content, $usedSectionNames, $templatePrefix);

            return '<!-- ZONELY:SECTION BEGIN MAIN_TEMPLATE -->'
                . $content
                . '<!-- ZONELY:SECTION END MAIN_TEMPLATE -->';
        }

        private function stripDisplaySectionMarkers($content)
        {
            $content = (string)$content;
            if ($content === '' || stripos($content, 'ZONELY:SECTION') === false) {
                return $content;
            }

            $patterns = [
                '/<!--\s*ZONELY:SECTION\s+BEGIN\s+[a-z0-9_\-\.]+\s*-->/i',
                '/<!--\s*ZONELY:SECTION\s+END\s+[a-z0-9_\-\.]+\s*-->/i',
                '/<!--\s*ZONELY:SECTION\s+BLOCK\s+[a-z0-9_\-\.]+\s*-->/i'
            ];
            foreach ($patterns as $pattern) {
                $cleaned = preg_replace($pattern, '', $content);
                if (is_string($cleaned)) {
                    $content = $cleaned;
                }
            }
            return (string)$content;
        }

        public function stripTemplateDisplayContent($content)
        {
            return $this->stripDisplaySectionMarkers($content);
        }

        public function convertForDisplay($content, $relativePath = '')
        {
            $self = $this;
            $controlStack = [];
            $content = preg_replace_callback('/<\?(php|=)?(.*?)(\?>|$)/si', function ($matches) use ($self, &$controlStack) {
                $fullBlock   = $matches[0];
                $tagType     = strtolower($matches[1] ?? '');
                $inner       = $matches[2] ?? '';

                if ($tagType === '=') {
                    $dslEcho = $self->buildDisplayDslEcho((string)$inner);
                    if ($dslEcho !== null) {
                        return $dslEcho;
                    }
                    $encoded = $self->encodeHiddenSegment($fullBlock);
                    return '<!--ZONELY:HIDDEN:' . $encoded . '-->';
                }

                $parts = preg_split('/(\r\n|\r|\n)/', $inner, -1, PREG_SPLIT_DELIM_CAPTURE);
                if ($parts === false) {
                    $encoded = $self->encodeHiddenSegment($fullBlock);
                    return '<!--ZONELY:HIDDEN:' . $encoded . '-->';
                }

                $output = '';
                $hiddenBuffer = '';
                $hasDisplayable = false;
                $braceContextStack = [];

                $scanBraceEvents = function ($line) {
                    $line = (string)$line;
                    if ($line === '') {
                        return [];
                    }

                    $state = '';
                    $escaped = false;
                    $events = [];
                    $length = strlen($line);
                    for ($idx = 0; $idx < $length; $idx++) {
                        $char = $line[$idx];
                        if ($escaped) {
                            $escaped = false;
                            continue;
                        }
                        if ($char === '\\') {
                            $escaped = true;
                            continue;
                        }
                        if ($state === '') {
                            if ($char === "'" || $char === '"') {
                                $state = $char;
                                continue;
                            }
                            if ($char === '{') {
                                $events[] = '{';
                                continue;
                            }
                            if ($char === '}') {
                                $events[] = '}';
                            }
                            continue;
                        }
                        if ($char === $state) {
                            $state = '';
                        }
                    }

                    return $events;
                };
                $appendHiddenLine = function ($line, $lineEnding = '') use (&$hiddenBuffer, &$braceContextStack, $scanBraceEvents) {
                    $line = (string)$line;
                    $lineEnding = (string)$lineEnding;
                    $hiddenBuffer .= $line . $lineEnding;
                    $braceEvents = $scanBraceEvents($line);
                    foreach ($braceEvents as $braceEvent) {
                        if ($braceEvent === '{') {
                            $braceContextStack[] = ['kind' => 'hidden', 'type' => ''];
                            continue;
                        }
                        if (!empty($braceContextStack)) {
                            array_pop($braceContextStack);
                        }
                    }
                };

                $flushHidden = function () use (&$output, &$hiddenBuffer, $self) {
                    if ($hiddenBuffer === '') {
                        return;
                    }
                    $trailingNewline = '';
                    if (preg_match('/(\r\n|\r|\n)$/', $hiddenBuffer, $newlineMatch)) {
                        $trailingNewline = $newlineMatch[1];
                    }
                    $encoded = $self->encodeHiddenSegment($hiddenBuffer);
                    $output .= '<!--ZONELY:HIDDEN:' . $encoded . '-->' . $trailingNewline;
                    $hiddenBuffer = '';
                };

                $renderDslCloseTag = function ($type) {
                    $type = strtolower(trim((string)$type));
                    if ($type === 'foreach') {
                        return '</z-foreach>';
                    }
                    if ($type === 'for') {
                        return '</z-for>';
                    }
                    if ($type === 'while') {
                        return '</z-while>';
                    }
                    return '</z-if>';
                };
                $detectControlMeta = function ($trimmedLine) {
                    $trimmedLine = trim((string)$trimmedLine);
                    if ($trimmedLine === '') {
                        return null;
                    }
                    if (preg_match('/^\}\s*(?:elseif|else\s+if)\s*\(/i', $trimmedLine)) {
                        return ['kind' => 'branch', 'type' => 'if'];
                    }
                    if (preg_match('/^\}\s*else\b/i', $trimmedLine)) {
                        return ['kind' => 'branch', 'type' => 'if'];
                    }
                    if (preg_match('/^\}\s*(?:\/\/.*|#.*)?$/', $trimmedLine)) {
                        return ['kind' => 'close_brace', 'type' => ''];
                    }
                    if (preg_match('/^if\s*\(.*\)\s*(?::|\{)\s*(?:(?:\/\/|#).*)?$/is', $trimmedLine)) {
                        return ['kind' => 'open', 'type' => 'if'];
                    }
                    if (preg_match('/^foreach\s*\(.*\)\s*(?::|\{)\s*(?:(?:\/\/|#).*)?$/is', $trimmedLine)) {
                        return ['kind' => 'open', 'type' => 'foreach'];
                    }
                    if (preg_match('/^for\s*\(.*\)\s*(?::|\{)\s*(?:(?:\/\/|#).*)?$/is', $trimmedLine)) {
                        return ['kind' => 'open', 'type' => 'for'];
                    }
                    if (preg_match('/^while\s*\(.*\)\s*(?::|\{)\s*(?:(?:\/\/|#).*)?$/is', $trimmedLine)) {
                        return ['kind' => 'open', 'type' => 'while'];
                    }
                    if (preg_match('/^(?:elseif|else\s+if)\s*\(.*\)\s*(?::|\{)\s*(?:(?:\/\/|#).*)?$/is', $trimmedLine)) {
                        return ['kind' => 'branch', 'type' => 'if'];
                    }
                    if (preg_match('/^else\s*(?::|\{)\s*(?:(?:\/\/|#).*)?$/i', $trimmedLine)) {
                        return ['kind' => 'branch', 'type' => 'if'];
                    }
                    if (preg_match('/^endif\s*;?\s*$/i', $trimmedLine)) {
                        return ['kind' => 'close', 'type' => 'if'];
                    }
                    if (preg_match('/^endforeach\s*;?\s*$/i', $trimmedLine)) {
                        return ['kind' => 'close', 'type' => 'foreach'];
                    }
                    if (preg_match('/^endfor\s*;?\s*$/i', $trimmedLine)) {
                        return ['kind' => 'close', 'type' => 'for'];
                    }
                    if (preg_match('/^endwhile\s*;?\s*$/i', $trimmedLine)) {
                        return ['kind' => 'close', 'type' => 'while'];
                    }
                    return null;
                };
                $advanceQuoteState = function ($line, $state = '') {
                    $state = (string)$state;
                    $line = (string)$line;
                    $len = strlen($line);
                    $escaped = false;
                    for ($idx = 0; $idx < $len; $idx++) {
                        $ch = $line[$idx];
                        if ($escaped) {
                            $escaped = false;
                            continue;
                        }
                        if ($ch === '\\') {
                            $escaped = true;
                            continue;
                        }
                        if ($state === '') {
                            if ($ch === "'" || $ch === '"') {
                                $state = $ch;
                            }
                            continue;
                        }
                        if ($ch === $state) {
                            $state = '';
                        }
                    }
                    return $state;
                };

                $probeStack = [];
                $probeHasControl = false;
                $probeHasExecutable = false;
                $probeCrossBoundary = false;
                $probeTotal = count($parts);
                for ($probeIndex = 0; $probeIndex < $probeTotal; $probeIndex += 2) {
                    $probeLine = isset($parts[$probeIndex]) ? (string)$parts[$probeIndex] : '';
                    $trimmedProbeLine = trim($probeLine);
                    if ($trimmedProbeLine === '') {
                        continue;
                    }
                    if (preg_match('/^(?:\/\/|#)/', $trimmedProbeLine)) {
                        continue;
                    }
                    if (preg_match('/^(?:\/\*|\*\/|\*)/', $trimmedProbeLine)) {
                        continue;
                    }

                    $probeMeta = $detectControlMeta($trimmedProbeLine);
                    if (is_array($probeMeta)) {
                        $probeHasControl = true;
                        $probeKind = isset($probeMeta['kind']) ? (string)$probeMeta['kind'] : '';
                        $probeType = isset($probeMeta['type']) ? (string)$probeMeta['type'] : '';

                        if ($probeKind === 'open') {
                            $probeStack[] = $probeType;
                            continue;
                        }

                        if ($probeKind === 'branch') {
                            $probeTop = !empty($probeStack) ? (string)end($probeStack) : '';
                            if ($probeTop !== 'if') {
                                $probeCrossBoundary = true;
                            }
                            continue;
                        }

                        if ($probeKind === 'close' || $probeKind === 'close_brace') {
                            if (empty($probeStack)) {
                                $probeCrossBoundary = true;
                                continue;
                            }
                            $probeTop = (string)array_pop($probeStack);
                            if ($probeKind === 'close' && $probeType !== '' && $probeTop !== $probeType) {
                                $probeCrossBoundary = true;
                            }
                            continue;
                        }
                    }

                    $probeDslLine = $self->convertPhpControlLineToDsl($trimmedProbeLine);
                    if ($probeDslLine !== null) {
                        if (preg_match('/^\s*<z-echo\b/i', (string)$probeDslLine)) {
                            continue;
                        }
                        $probeHasExecutable = true;
                        continue;
                    }

                    if ($self->isDisplayableControl($trimmedProbeLine)) {
                        continue;
                    }

                    $probeHasExecutable = true;
                }
                if (!empty($probeStack)) {
                    $probeCrossBoundary = true;
                }
                if ($probeHasControl && $probeHasExecutable && !$probeCrossBoundary) {
                    $fullBlock = implode('', $parts);
                    $encodedBlock = $self->encodeHiddenSegment((string)$fullBlock);
                    return '<zn /' . '* Main code hidden *' . '/<!--' . $encodedBlock . '--></znc>';
                }
                $total = count($parts);
                $quoteState = '';
                for ($i = 0; $i < $total; $i += 2) {
                    $line = $parts[$i];
                    $lineEnding = $parts[$i + 1] ?? '';
                    $nextQuoteState = $advanceQuoteState($line, $quoteState);

                    if ($quoteState !== '') {
                        $appendHiddenLine($line, $lineEnding);
                        $quoteState = $nextQuoteState;
                        continue;
                    }

                    $trimmedLine = trim($line);
                    if ($trimmedLine === '') {
                        $flushHidden();
                        $output .= $line . $lineEnding;
                        $quoteState = $nextQuoteState;
                        continue;
                    }

                    $leadingWhitespace = '';
                    if (preg_match('/^\s*/', $line, $leadMatch)) {
                        $leadingWhitespace = $leadMatch[0];
                    }

                    $controlMeta = $detectControlMeta($trimmedLine);
                    if (is_array($controlMeta)) {
                        $kind = isset($controlMeta['kind']) ? (string)$controlMeta['kind'] : '';
                        $type = isset($controlMeta['type']) ? (string)$controlMeta['type'] : '';
                        $dslControlLine = $self->convertPhpControlLineToDsl($trimmedLine);

                        if ($kind === 'open') {
                            $isVisible = ($dslControlLine !== null);
                            $controlStack[] = ['type' => $type, 'visible' => $isVisible];
                            if ($isVisible) {
                                $flushHidden();
                                $hasDisplayable = true;
                                if (preg_match('/\{\s*(?:(?:\/\/|#).*)?$/', $trimmedLine)) {
                                    $braceContextStack[] = ['kind' => 'visible', 'type' => $type];
                                }
                                $output .= $leadingWhitespace . $dslControlLine . $lineEnding;
                            } else {
                                $appendHiddenLine($line, $lineEnding);
                            }
                            $quoteState = $nextQuoteState;
                            continue;
                        }

                        if ($kind === 'branch') {
                            $stackCount = count($controlStack);
                            $top = $stackCount > 0 ? $controlStack[$stackCount - 1] : null;
                            $canDisplayBranch = is_array($top)
                                && isset($top['type'], $top['visible'])
                                && (string)$top['type'] === 'if'
                                && !empty($top['visible']);
                            if ($canDisplayBranch && $dslControlLine !== null) {
                                $flushHidden();
                                $hasDisplayable = true;
                                $output .= $leadingWhitespace . $dslControlLine . $lineEnding;
                            } else {
                                $appendHiddenLine($line, $lineEnding);
                            }
                            $quoteState = $nextQuoteState;
                            continue;
                        }

                        if ($kind === 'close') {
                            $isVisibleClose = false;

                            if (!empty($controlStack)) {
                                $stackCount = count($controlStack);
                                $top = $stackCount > 0 ? $controlStack[$stackCount - 1] : null;
                                $topType = is_array($top) && isset($top['type']) ? (string)$top['type'] : '';

                                if ($topType === $type) {
                                    $top = array_pop($controlStack);
                                    $isVisibleClose = is_array($top) ? !empty($top['visible']) : true;
                                } else {
                                    $isVisibleClose = false;
                                }
                            }

                            if ($isVisibleClose && $dslControlLine !== null) {
                                $flushHidden();
                                $hasDisplayable = true;
                                $output .= $leadingWhitespace . $dslControlLine . $lineEnding;
                            } else {
                                $appendHiddenLine($line, $lineEnding);
                            }

                            $quoteState = $nextQuoteState;
                            continue;
                        }

                        if ($kind === 'close_brace') {
                            $topBraceContext = !empty($braceContextStack) ? end($braceContextStack) : null;
                            $topBraceKind = is_array($topBraceContext) ? (string)($topBraceContext['kind'] ?? '') : '';
                            if ($topBraceKind === 'hidden') {
                                $appendHiddenLine($line, $lineEnding);
                                $quoteState = $nextQuoteState;
                                continue;
                            }
                            $isVisibleClose = false;
                            $closeDslLine = '';
                            if (!empty($controlStack)) {
                                $top = array_pop($controlStack);
                                $topType = is_array($top) && isset($top['type']) ? (string)$top['type'] : '';
                                $isVisibleClose = is_array($top) ? !empty($top['visible']) : true;
                                if ($isVisibleClose && $topType !== '') {
                                    $closeDslLine = $renderDslCloseTag($topType);
                                }
                            }
                            if ($isVisibleClose && $closeDslLine !== '') {
                                $flushHidden();
                                $hasDisplayable = true;
                                if ($topBraceKind === 'visible' && !empty($braceContextStack)) {
                                    array_pop($braceContextStack);
                                }
                                $output .= $leadingWhitespace . $closeDslLine . $lineEnding;
                            } else {
                                $appendHiddenLine($line, $lineEnding);
                            }
                            $quoteState = $nextQuoteState;
                            continue;
                        }
                    }

                    $dslControlLine = $self->convertPhpControlLineToDsl($trimmedLine);
                    if ($dslControlLine !== null) {
                        $flushHidden();
                        $hasDisplayable = true;
                        $output .= $leadingWhitespace . $dslControlLine . $lineEnding;
                        $quoteState = $nextQuoteState;
                        continue;
                    }

                    if ($self->isDisplayableControl($trimmedLine)) {
                        $flushHidden();
                        $hasDisplayable = true;
                        $output .= $leadingWhitespace . '<zn ' . $trimmedLine . ' </zn>' . $lineEnding;
                        $quoteState = $nextQuoteState;
                        continue;
                    }

                    $appendHiddenLine($line, $lineEnding);
                    $quoteState = $nextQuoteState;
                }

                $flushHidden();

                if (!$hasDisplayable) {
                    $encoded = $self->encodeHiddenSegment($fullBlock);
                    return '<!--ZONELY:HIDDEN:' . $encoded . '-->';
                }

                return $output;
            }, $content);

            if (!is_string($content)) {
                return '';
            }

            return $this->stripDisplaySectionMarkers($content);
        }
        public function prepareDisplayContentForSave($content, $referenceDisplayContent = '')
        {
            $content = $this->normalizeDisplayHiddenReferences((string)$content);
            $referenceDisplayContent = $this->normalizeDisplayHiddenReferences((string)$referenceDisplayContent);
            $referenceLooksLikeMaskedPublicDisplay = false;
            if ($referenceDisplayContent !== '') {
                $referenceLooksLikeMaskedPublicDisplay = preg_match('/ZONELY:REF:|<\s*(?:zonely:|z-)important\b|<\s*(?:zonely:|z-)important\s*:\s*\d+\b|<!--\s*ZN:(?:php|script):\d+\s*-->/i', $referenceDisplayContent) === 1;
            }

            if ($referenceDisplayContent !== '') {
                $content = $this->mergeMissingMainHiddenDisplayMarkers($content, $referenceDisplayContent);

                if (!$referenceLooksLikeMaskedPublicDisplay && $this->containsMaskedHiddenToken($content)) {
                    $content = $this->restoreMaskedHiddenSegments($content, $referenceDisplayContent);
                }
            }

            return (string)$content;
        }
        public function convertFromDisplay($content, $referenceDisplayContent = '')
        {
            $self = $this;
            $content = $this->normalizeDisplayHiddenReferences((string)$content);
            $referenceDisplayContent = (string)$referenceDisplayContent;

            $stripHiddenStoreMarker = function ($text) {
                $cleaned = preg_replace('/<\!\s*--\s*-*\s*ZONELY:HIDDEN-STORE:[^>]*--\s*>\s*(?:\r\n|\r|\n)?/i', '', (string)$text);
                return is_string($cleaned) ? $cleaned : (string)$text;
            };
            $extractHiddenRefQueues = function ($text) use ($self) {
                $map = [];
                $text = (string)$text;
                if ($text === '') {
                    return $map;
                }
                if (preg_match_all('/<\!\s*--\s*-*\s*ZONELY:REF:(\d+):((?:P|Z):[A-Za-z0-9+\/=\s]+)\s*--\s*>/i', $text, $matches, PREG_SET_ORDER)) {
                    foreach ($matches as $match) {
                        $index = isset($match[1]) ? (int)$match[1] : 0;
                        $encoded = $self->normalizeHiddenRefPayload((string)($match[2] ?? ''));
                        if ($index <= 0 || $encoded === '') {
                            continue;
                        }
                        if (!isset($map[$index]) || !is_array($map[$index])) {
                            $map[$index] = [];
                        }
                        $map[$index][] = $self->decodeHiddenSegment($encoded);
                    }
                }
                return $map;
            };

            $content = $stripHiddenStoreMarker($content);
            $referenceDisplayContent = $stripHiddenStoreMarker($referenceDisplayContent);

            $referenceResolutionContent = $referenceDisplayContent;
            $referenceHiddenRefMap = [];
            if ($referenceResolutionContent !== '') {
                $referenceHiddenRefMap = $extractHiddenRefQueues($referenceResolutionContent);
            }
            if (
                empty($referenceHiddenRefMap)
                && $referenceDisplayContent !== ''
                && stripos($referenceDisplayContent, 'ZONELY:REF:') === false
                && preg_match('/<\s*zn\b|<\s*:z\b|<!--\s*ZONELY:(?:HIDDEN|SCRIPT):|\/\*\s*Main code hidden\s*\*\/\s*<!--/i', $referenceDisplayContent)
            ) {
                $numberedReferenceContent = $this->toPublicDisplayTemplate($referenceDisplayContent);
                $numberedReferenceContent = $stripHiddenStoreMarker($numberedReferenceContent);
                $numberedReferenceHiddenRefMap = $extractHiddenRefQueues($numberedReferenceContent);
                if (!empty($numberedReferenceHiddenRefMap)) {
                    $referenceResolutionContent = $numberedReferenceContent;
                    $referenceHiddenRefMap = $numberedReferenceHiddenRefMap;
                }
            }
            $referenceSegmentOriginalMap = [];
            if ($referenceResolutionContent !== '') {
                $referenceMaskMap = $this->buildMaskedHiddenSegmentsFromDisplay($referenceResolutionContent);
                $referenceSegments = isset($referenceMaskMap['segments']) && is_array($referenceMaskMap['segments'])
                    ? $referenceMaskMap['segments']
                    : [];
                foreach ($referenceSegments as $segmentMeta) {
                    if (!is_array($segmentMeta)) {
                        continue;
                    }
                    $segmentIndex = isset($segmentMeta['index']) ? (int)$segmentMeta['index'] : 0;
                    $segmentOriginal = isset($segmentMeta['original']) ? (string)$segmentMeta['original'] : '';
                    if ($segmentIndex <= 0 || $segmentOriginal === '') {
                        continue;
                    }
                    if (!isset($referenceSegmentOriginalMap[$segmentIndex])) {
                        $referenceSegmentOriginalMap[$segmentIndex] = $segmentOriginal;
                    }
                }
            }
            if ($referenceDisplayContent !== '') {
                $content = $this->mergeMissingMainHiddenDisplayMarkers($content, $referenceDisplayContent);
            }

            $contentHiddenRefMap = [];
            $content = preg_replace_callback('/<\!\s*--\s*-*\s*ZONELY:REF:(\d+):((?:P|Z):[A-Za-z0-9+\/=\s]+)\s*--\s*>\s*/i', function ($matches) use (&$contentHiddenRefMap, $self) {
                $index = isset($matches[1]) ? (int)$matches[1] : 0;
                $encoded = $self->normalizeHiddenRefPayload((string)($matches[2] ?? ''));
                if ($index > 0 && $encoded !== '') {
                    if (!isset($contentHiddenRefMap[$index]) || !is_array($contentHiddenRefMap[$index])) {
                        $contentHiddenRefMap[$index] = [];
                    }
                    $contentHiddenRefMap[$index][] = $self->decodeHiddenSegment($encoded);
                }
                return '';
            }, $content);
            $hiddenRefMap = $referenceHiddenRefMap;
            foreach ($contentHiddenRefMap as $index => $decodedQueue) {
                $index = (int)$index;
                if ($index <= 0 || !is_array($decodedQueue) || empty($decodedQueue)) {
                    continue;
                }
                $existingQueue = (isset($hiddenRefMap[$index]) && is_array($hiddenRefMap[$index])) ? $hiddenRefMap[$index] : [];
                $hiddenRefMap[$index] = array_merge($decodedQueue, $existingQueue);
            }
            $hiddenRefCursor = [];
            $resolveHiddenRef = function ($ref) use (&$hiddenRefMap, &$hiddenRefCursor, &$referenceSegmentOriginalMap) {
                $ref = (int)$ref;
                if ($ref > 0 && isset($hiddenRefMap[$ref]) && is_array($hiddenRefMap[$ref]) && !empty($hiddenRefMap[$ref])) {
                    $queue = array_values($hiddenRefMap[$ref]);
                    $count = count($queue);
                    if ($count > 0) {
                        $cursor = isset($hiddenRefCursor[$ref]) ? (int)$hiddenRefCursor[$ref] : 0;
                        if ($cursor < 0) {
                            $cursor = 0;
                        }
                        if ($cursor >= $count) {
                            $cursor = $count - 1;
                        }
                        for ($i = $cursor; $i < $count; $i++) {
                            $candidate = trim((string)$queue[$i]);
                            if ($candidate === '') {
                                continue;
                            }
                            $hiddenRefCursor[$ref] = ($i < ($count - 1)) ? ($i + 1) : $i;
                            return $candidate;
                        }
                        for ($i = 0; $i < $count; $i++) {
                            $candidate = trim((string)$queue[$i]);
                            if ($candidate === '') {
                                continue;
                            }
                            $hiddenRefCursor[$ref] = ($i < ($count - 1)) ? ($i + 1) : $i;
                            return $candidate;
                        }
                    }
                }

                if ($ref > 0 && isset($referenceSegmentOriginalMap[$ref])) {
                    $segmentOriginal = (string)$referenceSegmentOriginalMap[$ref];
                    if ($segmentOriginal !== '') {
                        return $segmentOriginal;
                    }
                }

                return '';
            };

            $resolveDslRefTag = function ($matches) use (&$hiddenRefMap, $self, $resolveHiddenRef) {
                $tagName = strtolower(trim((string)($matches[1] ?? 'ref')));
                $attrsRaw = isset($matches[1]) ? (string)$matches[1] : '';
                if (isset($matches[2])) {
                    $attrsRaw = (string)$matches[2];
                }
                $attrs = $self->parseDslAttributes($attrsRaw);
                $ref = isset($attrs['ref']) ? (int)$attrs['ref'] : 0;
                if ($ref <= 0 && preg_match('/^\s*:\s*(\d+)\b/', $attrsRaw, $shortRefMatch)) {
                    $ref = (int)($shortRefMatch[1] ?? 0);
                }
                $type = strtolower(trim((string)($attrs['type'] ?? $attrs['kind'] ?? 'php')));
                if ($ref > 0) {
                    $resolved = $resolveHiddenRef($ref);
                    if ($resolved !== '') {
                        return $resolved;
                    }
                }
                if ($ref > 0) {
                    return ($type === 'script')
                        ? '<!-- ZONELY SCRIPT BLOCK ' . $ref . ' -->'
                        : '<!-- ZONELY HIDDEN PHP BLOCK ' . $ref . ' -->';
                }
                if ($tagName === 'important') {
                    return isset($matches[0]) ? (string)$matches[0] : '';
                }
                return isset($matches[0]) ? (string)$matches[0] : '';
            };

            $resolveInlineRefPlaceholder = function ($matches) use ($resolveHiddenRef) {
                $ref = 0;
                if (isset($matches[2]) && (int)$matches[2] > 0) {
                    $ref = (int)$matches[2];
                } elseif (isset($matches[4]) && (int)$matches[4] > 0) {
                    $ref = (int)$matches[4];
                }
                if ($ref > 0) {
                    $resolved = $resolveHiddenRef($ref);
                    if ($resolved !== '') {
                        return $resolved;
                    }
                }
                return isset($matches[0]) ? (string)$matches[0] : '';
            };

            $resolvePassLimit = 6;
            for ($resolvePass = 0; $resolvePass < $resolvePassLimit; $resolvePass++) {
                $beforeResolvePass = (string)$content;
                $nextContent = preg_replace_callback('/<\s*(?:zonely:|z-)(ref|important)\b([^>]*)\/?\s*>/i', $resolveDslRefTag, (string)$content);
                if (!is_string($nextContent)) {
                    $nextContent = (string)$content;
                }
                $nextContent = preg_replace_callback('/<!--\s*(?:ZONELY\s+(HIDDEN\s+PHP|SCRIPT)\s+BLOCK\s+(\d+)|ZN:(php|script):(\d+))\s*-->/i', $resolveInlineRefPlaceholder, $nextContent);
                if (!is_string($nextContent)) {
                    $nextContent = (string)$content;
                }
                $content = $nextContent;
                if ($content === $beforeResolvePass) {
                    break;
                }
            }

            if ($referenceDisplayContent !== '' && $this->containsMaskedHiddenToken($content)) {
                $content = $this->restoreMaskedHiddenSegments($content, $referenceDisplayContent);
            }

            $content = $this->stripDisplaySectionMarkers($content);

            $content = preg_replace_callback('/\x{2063}\x{2063}[\x{200B}\x{200C}]+\x{2063}\x{200D}/u', function ($matches) use ($self) {
                $decoded = $self->decodeHiddenCarrier(isset($matches[0]) ? (string)$matches[0] : '');
                if ($decoded === '') {
                    return isset($matches[0]) ? (string)$matches[0] : '';
                }
                return $self->decodeHiddenSegment($decoded);
            }, $content);

            $content = preg_replace_callback('/\/\* Script hidden \*\/\s*<!--ZONELY:SCRIPT:([^>]+)-->(\r\n|\r|\n)?/i', function ($matches) use ($self) {
                return $self->decodeHiddenSegment($matches[1]);
            }, $content);

            $content = preg_replace_callback('/<zn\s*\/\* Main code hidden \*\/<!--([\s\S]*?)-->\s*<\/znc?>/i', function ($matches) use ($self) {
                $decoded = '';
                if ($self->tryDecodeDisplayHiddenPayload($matches[1] ?? '', $decoded)) {
                    return $self->normalizeDecodedHiddenPhpSegment($decoded);
                }
                return isset($matches[0]) ? (string)$matches[0] : '';
            }, $content);

            $content = preg_replace_callback('/<:z\s*\/\* Main code hidden \*\/<!--([\s\S]*?)-->(\s*\/:z>|\s*\/:znc>)/i', function ($matches) use ($self) {
                $decoded = '';
                if ($self->tryDecodeDisplayHiddenPayload($matches[1] ?? '', $decoded)) {
                    return $self->normalizeDecodedHiddenPhpSegment($decoded);
                }
                return isset($matches[0]) ? (string)$matches[0] : '';
            }, $content);

            $content = preg_replace_callback('/\/\* Main code hidden \*\/\s*<!--([\s\S]*?)-->(\r\n|\r|\n)?/i', function ($matches) use ($self) {
                $decoded = '';
                if ($self->tryDecodeDisplayHiddenPayload($matches[1] ?? '', $decoded)) {
                    return $decoded;
                }
                return isset($matches[0]) ? (string)$matches[0] : '';
            }, $content);

            $content = preg_replace_callback('/<!--([\s\S]*?)-->(\r\n|\r|\n)?/i', function ($matches) use ($self) {
                $decoded = '';
                if ($self->tryDecodeDisplayHiddenPayload($matches[1] ?? '', $decoded)) {
                    return $self->normalizeDecodedHiddenPhpSegment($decoded);
                }
                return isset($matches[0]) ? (string)$matches[0] : '';
            }, $content);

            $shortEcho = '<?' . '=';
            $content = str_replace(['<:z=', '<:z', '<zn=', '<zn'], [$shortEcho, '<?php', $shortEcho, '<?php'], $content);

            $content = str_replace([' </znc>', '</znc>', ' /:znc>', '/:znc>', ' /znc>', '/znc>'], ['', '', '', '', '', ''], $content);
            $content = str_replace([' </zn>', '</zn>', ' /:z>', '/:z>', ' /zn>', '/zn>'], [' ?>', '?>', ' ?>', '?>', ' ?>', '?>'], $content);
            $content = $this->compileDslTemplate((string)$content);

            if (method_exists($this, 'restoreSuperglobalPlaceholders')) {
                $content = $this->restoreSuperglobalPlaceholders((string)$content);
            }

            return $content;
        }

        private function normalizeLineEndings($content)
        {
            return str_replace(["\r\n", "\r"], "\n", (string) $content);
        }

        private function splitLinesForDiff($content)
        {
            return explode("\n", $this->normalizeLineEndings($content));
        }

        private function buildTrivialLineDiff(array $baseLines, array $targetLines)
        {
            $ops = [];
            $max = max(count($baseLines), count($targetLines));
            for ($i = 0; $i < $max; $i++) {
                $baseExists = array_key_exists($i, $baseLines);
                $targetExists = array_key_exists($i, $targetLines);
                $baseLineNo = $baseExists ? ($i + 1) : null;
                $targetLineNo = $targetExists ? ($i + 1) : null;
                $baseText = $baseExists ? $baseLines[$i] : '';
                $targetText = $targetExists ? $targetLines[$i] : '';

                if ($baseExists && $targetExists && $baseText === $targetText) {
                    $ops[] = [
                        'type' => 'context',
                        'baseLine' => $baseLineNo,
                        'targetLine' => $targetLineNo,
                        'baseText' => $baseText,
                        'targetText' => $targetText
                    ];
                    continue;
                }

                if ($baseExists && $targetExists) {
                    $ops[] = [
                        'type' => 'change',
                        'baseLine' => $baseLineNo,
                        'targetLine' => $targetLineNo,
                        'baseText' => $baseText,
                        'targetText' => $targetText
                    ];
                    continue;
                }

                if ($baseExists) {
                    $ops[] = [
                        'type' => 'remove',
                        'baseLine' => $baseLineNo,
                        'targetLine' => null,
                        'baseText' => $baseText,
                        'targetText' => ''
                    ];
                    continue;
                }

                $ops[] = [
                    'type' => 'add',
                    'baseLine' => null,
                    'targetLine' => $targetLineNo,
                    'baseText' => '',
                    'targetText' => $targetText
                ];
            }

            return $ops;
        }

        public function buildLineDiff($baseContent, $targetContent, $maxLines = 5000)
        {
            $baseLines = $this->splitLinesForDiff($baseContent);
            $targetLines = $this->splitLinesForDiff($targetContent);

            $n = count($baseLines);
            $m = count($targetLines);

            $useTrivial = (($n + 1) * ($m + 1)) > 4000000;
            if ($useTrivial) {
                $operations = $this->buildTrivialLineDiff($baseLines, $targetLines);
            } else {
                $lcs = array_fill(0, $n + 1, array_fill(0, $m + 1, 0));
                for ($i = 1; $i <= $n; $i++) {
                    for ($j = 1; $j <= $m; $j++) {
                        if ($baseLines[$i - 1] === $targetLines[$j - 1]) {
                            $lcs[$i][$j] = $lcs[$i - 1][$j - 1] + 1;
                        } else {
                            $lcs[$i][$j] = max($lcs[$i - 1][$j], $lcs[$i][$j - 1]);
                        }
                    }
                }

                $raw = [];
                $i = $n;
                $j = $m;

                while ($i > 0 || $j > 0) {
                    if ($i > 0 && $j > 0 && $baseLines[$i - 1] === $targetLines[$j - 1]) {
                        $raw[] = [
                            'type' => 'context',
                            'baseLine' => $i,
                            'targetLine' => $j,
                            'baseText' => $baseLines[$i - 1],
                            'targetText' => $targetLines[$j - 1]
                        ];
                        $i--;
                        $j--;
                        continue;
                    }

                    $left = ($j > 0) ? $lcs[$i][$j - 1] : -1;
                    $up = ($i > 0) ? $lcs[$i - 1][$j] : -1;

                    if ($j > 0 && ($i === 0 || $left >= $up)) {
                        $raw[] = [
                            'type' => 'add',
                            'baseLine' => null,
                            'targetLine' => $j,
                            'baseText' => '',
                            'targetText' => $targetLines[$j - 1]
                        ];
                        $j--;
                        continue;
                    }

                    $raw[] = [
                        'type' => 'remove',
                        'baseLine' => $i,
                        'targetLine' => null,
                        'baseText' => $baseLines[$i - 1],
                        'targetText' => ''
                    ];
                    $i--;
                }

                $raw = array_reverse($raw);
                $operations = [];
                $totalRaw = count($raw);
                $cursor = 0;

                while ($cursor < $totalRaw) {
                    $item = $raw[$cursor];
                    if ($item['type'] !== 'remove') {
                        $operations[] = $item;
                        $cursor++;
                        continue;
                    }

                    $removeBlock = [];
                    while ($cursor < $totalRaw && $raw[$cursor]['type'] === 'remove') {
                        $removeBlock[] = $raw[$cursor];
                        $cursor++;
                    }

                    $addBlock = [];
                    $scan = $cursor;
                    while ($scan < $totalRaw && $raw[$scan]['type'] === 'add') {
                        $addBlock[] = $raw[$scan];
                        $scan++;
                    }

                    if (!empty($addBlock)) {
                        $pairCount = max(count($removeBlock), count($addBlock));
                        for ($k = 0; $k < $pairCount; $k++) {
                            $r = $removeBlock[$k] ?? null;
                            $a = $addBlock[$k] ?? null;
                            if ($r && $a) {
                                $operations[] = [
                                    'type' => 'change',
                                    'baseLine' => $r['baseLine'],
                                    'targetLine' => $a['targetLine'],
                                    'baseText' => $r['baseText'],
                                    'targetText' => $a['targetText']
                                ];
                            } elseif ($r) {
                                $operations[] = $r;
                            } elseif ($a) {
                                $operations[] = $a;
                            }
                        }
                        $cursor = $scan;
                    } else {
                        foreach ($removeBlock as $r) {
                            $operations[] = $r;
                        }
                    }
                }
            }

            $summary = [
                'added' => 0,
                'removed' => 0,
                'changed' => 0,
                'context' => 0
            ];
            foreach ($operations as $row) {
                $type = $row['type'] ?? '';
                if ($type === 'add') {
                    $summary['added']++;
                } elseif ($type === 'remove') {
                    $summary['removed']++;
                } elseif ($type === 'change') {
                    $summary['changed']++;
                } else {
                    $summary['context']++;
                }
            }

            $truncated = false;
            $safeMaxLines = max(100, (int) $maxLines);
            if (count($operations) > $safeMaxLines) {
                $operations = array_slice($operations, 0, $safeMaxLines);
                $truncated = true;
            }

            return [
                'summary' => $summary,
                'truncated' => $truncated,
                'lines' => $operations
            ];
        }

        public function getTemplateDiff($domain, $relativePath, $maxLines = 5000, $themeName = null)
        {
            $domain = $this->sanitizeDomain($domain);
            $themeFilter = $this->resolveThemeFilter($themeName);
            $baseInfo = $this->resolveBase($relativePath);
            if (!$baseInfo) {
                return null;
            }
            if ($themeFilter !== '' && !$this->isAllowedForTheme($baseInfo['relative'], $themeFilter)) {
                return null;
            }

            $baseContent = @file_get_contents($baseInfo['path']);
            if ($baseContent === false) {
                return null;
            }

            $overridePath = $this->getOverridePath($domain, $baseInfo['relative']);
            $hasOverride = $overridePath && is_file($overridePath);
            $targetContent = $baseContent;
            if ($hasOverride) {
                $readOverride = @file_get_contents($overridePath);
                if ($readOverride !== false) {
                    $targetContent = $readOverride;
                }
            }

            $diff = $this->buildLineDiff($baseContent, $targetContent, $maxLines);
            return [
                'path' => $baseInfo['relative'],
                'domain' => $domain,
                'theme' => $themeFilter,
                'hasOverride' => (bool) $hasOverride,
                'baseModified' => is_file($baseInfo['path']) ? date('c', filemtime($baseInfo['path'])) : null,
                'overrideModified' => ($hasOverride && is_file($overridePath)) ? date('c', filemtime($overridePath)) : null,
                'diff' => $diff
            ];
        }

        public function getBaseTemplateContent($relativePath)
        {
            $baseInfo = $this->resolveBase($relativePath);
            if (!$baseInfo) {
                return null;
            }
            $content = @file_get_contents($baseInfo['path']);
            if ($content === false) {
                return null;
            }
            return [
                'path' => $baseInfo['relative'],
                'content' => $content
            ];
        }

        







        public function detectDisallowedUsage($code, $ignoreDynamicFunctionCalls = false)
        {
            $code = (string)$code;
            if ($code === '') {
                return null;
            }

            $heuristicBlocked = $this->detectObfuscatedPayload($code);
            if ($heuristicBlocked !== null) {
                return $heuristicBlocked;
            }

            $scanTargets = [];
            if (strpos($code, '<?') !== false) {
                if (preg_match_all('/<\?(php|=)?(.*?)(\?>|$)/si', $code, $matches, PREG_SET_ORDER)) {
                    foreach ($matches as $match) {
                        $inner = isset($match[2]) ? (string)$match[2] : '';
                        if (trim($inner) === '') {
                            continue;
                        }
                        $scanTargets[] = $inner;
                    }
                }
                if (empty($scanTargets)) {
                    return null;
                }
            } elseif (preg_match('/<(html|head|body|div|section|article|aside|main|header|footer|nav|style|script|form|table)\b/i', $code)) {
                return null;
            } else {
                $scanTargets[] = $code;
            }

            $danger = array_change_key_case(array_flip($this->disallowedFunctions), CASE_LOWER);
            $callbackTargets = [
                'array_map' => 0,
                'array_filter' => 1,
                'array_walk' => 1,
                'array_walk_recursive' => 1,
                'array_reduce' => 1,
                'usort' => 1,
                'uasort' => 1,
                'uksort' => 1,
                'preg_replace_callback' => 1,
                'preg_replace_callback_array' => 0,
                'register_shutdown_function' => 0,
                'set_error_handler' => 0,
                'set_exception_handler' => 0,
                'spl_autoload_register' => 0,
                'iterator_apply' => 1,
                'forward_static_call' => 0,
                'forward_static_call_array' => 0,
            ];

            foreach ($scanTargets as $scanCode) {
                $tokens = @token_get_all("<?php\n" . (string)$scanCode);
                if (!is_array($tokens)) {
                    continue;
                }

                $parenStack = [];
                $n = count($tokens);

                $localClosureVars = [];
                for ($scan = 0; $scan < $n; $scan++) {
                    $token = $tokens[$scan];

                    if (!is_array($token) || $token[0] !== T_VARIABLE) {
                        continue;
                    }

                    $varName = strtolower((string)$token[1]);

                    $eqIndex = $this->skipIgnorable($tokens, $scan + 1);
                    if ($eqIndex >= $n || $tokens[$eqIndex] !== '=') {
                        continue;
                    }

                    $valueIndex = $this->skipIgnorable($tokens, $eqIndex + 1);
                    if ($valueIndex >= $n) {
                        continue;
                    }

                    if (is_array($tokens[$valueIndex]) && $tokens[$valueIndex][0] === T_STATIC) {
                        $valueIndex = $this->skipIgnorable($tokens, $valueIndex + 1);
                        if ($valueIndex >= $n) {
                            continue;
                        }
                    }

                    $valueToken = $tokens[$valueIndex];
                    if (
                        is_array($valueToken) &&
                        (
                            $valueToken[0] === T_FUNCTION ||
                            (defined('T_FN') && $valueToken[0] === T_FN)
                        )
                    ) {
                        $localClosureVars[$varName] = true;
                    }
                }

                for ($i = 0; $i < $n; $i++) {
                    $t = $tokens[$i];

                    if ($t === '`') {
                        return 'backtick-shell';
                    }

                    if ($t === '(') {
                        $parenStack[] = $i;
                        continue;
                    }
                    if ($t === ')') {
                        $openIndex = array_pop($parenStack);
                        if ($openIndex !== null) {
                            $next = $this->skipIgnorable($tokens, $i + 1);
                            if ($next < $n && $tokens[$next] === '(') {
                                $innerTokens = array_slice($tokens, $openIndex + 1, $i - $openIndex - 1);
                                if (!$this->tokensContainClosure($innerTokens) && !$ignoreDynamicFunctionCalls) {
                                    return 'dynamic-function-call';
                                }
                            }
                        }
                        continue;
                    }

                    if (!is_array($t)) {
                        continue;
                    }

                    [$id, $text] = $t;

                    if ($id === T_EVAL) {
                        return 'eval';
                    }
                    if (defined('T_ASSERT') && $id === T_ASSERT) {
                        return 'assert';
                    }
                    if (defined('T_HALT_COMPILER') && $id === T_HALT_COMPILER) {
                        return '__halt_compiler';
                    }

                    if ($id === T_VARIABLE) {
                        $varName = strtolower((string)$text);
                        $j = $this->skipIgnorable($tokens, $i + 1);

                        if ($j < $n && $tokens[$j] === '(') {
                            if (isset($localClosureVars[$varName])) {
                                continue;
                            }
                            if (!$ignoreDynamicFunctionCalls) {
                                return 'dynamic-function-call';
                            }
                        }
                        continue;
                    }

                    if ($id === T_INCLUDE || $id === T_INCLUDE_ONCE || $id === T_REQUIRE || $id === T_REQUIRE_ONCE) {
                        $exprTokens = $this->collectStatementExpressionTokens($tokens, $i + 1);
                        $location = $this->resolveConstantStringFromTokens($exprTokens);
                        if ($location !== null && $this->isRemoteStreamLocation($location)) {
                            return 'remote-include';
                        }
                        if ($location === null && $this->tokensContainRemoteProtocolLiteral($exprTokens)) {
                            return 'remote-include';
                        }
                        continue;
                    }

                    if ($id === T_STRING) {
                        $name = strtolower($text);
                        $openParen = $this->getCallOpenParen($tokens, $i);

                        if (($name === 'call_user_func' || $name === 'call_user_func_array') && $openParen !== -1) {
                            return 'call_user_func';
                        }

                        if (strpos($name, 'curl_') === 0 && $openParen !== -1) {
                            return 'curl';
                        }

                        if ($name === 'preg_replace' && $openParen !== -1) {
                            if ($this->pregReplaceUsesEModifier($tokens, $i)) {
                                return 'preg_replace-e-modifier';
                            }
                        }

                        if (isset($danger[$name]) && $openParen !== -1) {
                            return $name;
                        }

                        if (isset($callbackTargets[$name]) && $openParen !== -1) {
                            $args = $this->collectFunctionArguments($tokens, $openParen);
                            $argIndex = $callbackTargets[$name];
                            if (isset($args[$argIndex]) && $this->callbackArgumentIsDangerous($args[$argIndex], $danger)) {
                                return 'dynamic-callback';
                            }
                        }

                        if (($name === 'file_get_contents' || $name === 'fopen' || $name === 'readfile' || $name === 'copy') && $openParen !== -1) {
                            $args = $this->collectFunctionArguments($tokens, $openParen);
                            if (isset($args[0])) {
                                $location = $this->resolveConstantStringFromTokens($args[0]);
                                if ($location !== null && $this->isRemoteStreamLocation($location)) {
                                    return 'remote-stream';
                                }
                            }
                        }
                    }
                }
            }

            return null;
        }

        private function detectObfuscatedPayload($code)
        {
            if (preg_match('/\x00/', $code)) {
                return 'binary-null-byte';
            }

            $patterns = [
                'obfuscated-decode' => '/\b(base64_decode|gzinflate|gzdecode|gzuncompress|str_rot13|rawurldecode|urldecode)\s*\(/i',
                'encoded-eval-chain' => '/\b(eval|assert)\s*\(\s*(base64_decode|gzinflate|gzdecode|gzuncompress)/i',
                'hex-escape-payload' => '/(?:\\\\x[0-9a-fA-F]{2}){16,}/',
                'chr-payload' => '/(?:\bchr\s*\(\s*\d{1,3}\s*\)\s*\.\s*){4,}\bchr\s*\(\s*\d{1,3}\s*\)/i',
                'ioncube-loader-call' => '/\bioncube_loader(?:_iversion|_version)?\s*\(/i',
                'ioncube-loader-dl' => '/\bdl\s*\(\s*[\'"][^\'"]*ioncube_loader[^\'"]*[\'"]\s*\)/i',
                'ioncube-loader-extension' => '/\bextension_loaded\s*\(\s*[\'"]ioncube loader[\'"]\s*\)/i',
                'halt-compiler' => '/\b__halt_compiler\s*\(/i',
                'ioncube-marker' => '/\b(?:ioncube|ionCube)\b.{0,120}\bloader\b/i',
            ];

            foreach ($patterns as $reason => $regex) {
                if (preg_match($regex, $code)) {
                    return $reason;
                }
            }

            if (
                preg_match('/["\'][A-Za-z0-9+\/]{220,}={0,2}["\']/', $code) &&
                preg_match('/<\?(php|=)?|base64_decode|gzinflate|gzdecode|gzuncompress|str_rot13|eval\s*\(|assert\s*\(/i', $code)
            ) {
                return 'long-base64-literal';
            }

            return null;
        }

        private function isRemoteStreamLocation($value)
        {
            $value = trim((string)$value);
            if ($value === '') {
                return false;
            }
            return preg_match('~^(?:https?|ftp|ftps|php|phar|data|glob|ssh2|expect|zip)://~i', $value) === 1;
        }

        private function isIgnorableToken($token): bool
        {
            return is_array($token) && ($token[0] === T_WHITESPACE || $token[0] === T_COMMENT || $token[0] === T_DOC_COMMENT);
        }

        private function skipIgnorable(array $tokens, int $i): int
        {
            $n = count($tokens);
            while ($i < $n && $this->isIgnorableToken($tokens[$i])) {
                $i++;
            }
            return $i;
        }

        private function getCallOpenParen(array $tokens, int $i): int
        {
            $j = $this->skipIgnorable($tokens, $i + 1);
            if ($j < count($tokens) && $tokens[$j] === '(') {
                return $j;
            }
            return -1;
        }

        private function collectFunctionArguments(array $tokens, int $openParenIndex): array
        {
            $args = [];
            $current = [];
            $depth = 0;
            $n = count($tokens);

            for ($i = $openParenIndex + 1; $i < $n; $i++) {
                $t = $tokens[$i];
                if ($t === '(') {
                    $depth++;
                    $current[] = $t;
                    continue;
                }
                if ($t === ')') {
                    if ($depth === 0) {
                        $args[] = $current;
                        break;
                    }
                    $depth--;
                    $current[] = $t;
                    continue;
                }
                if ($depth === 0 && $t === ',') {
                    $args[] = $current;
                    $current = [];
                    continue;
                }
                $current[] = $t;
            }

            return $args;
        }

        private function collectStatementExpressionTokens(array $tokens, int $startIndex): array
        {
            $result = [];
            $depth = 0;
            $n = count($tokens);

            for ($i = $startIndex; $i < $n; $i++) {
                $t = $tokens[$i];

                if ($t === ';' && $depth === 0) {
                    break;
                }

                if ($t === '(' || $t === '[' || $t === '{') {
                    $depth++;
                } elseif ($t === ')' || $t === ']' || $t === '}') {
                    if ($depth > 0) {
                        $depth--;
                    }
                }

                $result[] = $t;
            }

            return $result;
        }

        public function detectUnsafeTemplateUsage($code, $ignoreDynamicFunctionCalls = false)
        {
            $code = (string)$code;
            $blocked = $this->detectDisallowedUsage($code, (bool)$ignoreDynamicFunctionCalls);

            if ($blocked !== null) {
                $blockedLabel = $this->formatUnsafeUsageReason($blocked);
                if ($blockedLabel === '') {
                    $blockedLabel = $blocked;
                }
                if ($blockedLabel === '') {
                    $blockedLabel = $blocked;
                }
                return $blocked;
            }

            if (method_exists($this, 'sanitizeUnsafeTemplateValidationContent')) {
                $code = $this->sanitizeUnsafeTemplateValidationContent($code);
            } else {
                $code = $this->stripGlobalsAssignmentsForValidation((string)$code);
                $code = preg_replace('/\$GLOBALS\b/i', '__ZN_GLOBALS_READ__', (string)$code);
            }

            if ($code === '') {
                return null;
            }

            $extraBlockedPatterns = [
                'file-get-contents' => '/\bfile_get_contents\s*\(/i',
                'file-read' => '/\b(?:readfile|file|fpassthru|parse_ini_file|show_source|highlight_file)\s*\(/i',
                'dir-list' => '/\b(?:scandir|glob|opendir|readdir)\s*\(/i',
                'filesystem-iterator' => '/\b(?:DirectoryIterator|FilesystemIterator|RecursiveDirectoryIterator|RecursiveIteratorIterator|GlobIterator)\b/i',
                'file-object' => '/\bSplFileObject\b/i',
                'stream-wrapper' => '/\b(?:php|data|zip|phar|glob):\/\//i',
                'stream-read' => '/\bstream_get_contents\s*\(/i',
                'socket-network' => '/\b(?:socket_[a-z_]+|stream_socket_[a-z_]+|dns_get_record|gethostbyname|gethostbyaddr)\s*\(/i',
                'external-process' => '/\b(?:proc_open|proc_close|proc_get_status|popen|pcntl_exec|shell_exec|system|exec|passthru)\s*\(/i',
                'upload-flow' => '/\b(?:move_uploaded_file|is_uploaded_file)\s*\(/i',
                'environment-access' => '/\b(?:getenv|putenv|apache_getenv|get_cfg_var)\s*\(/i',
                'globals-access' => '/\$GLOBALS\b/',
                'global-keyword' => '/\bglobal\s+\$[a-zA-Z_][a-zA-Z0-9_]*/i',
                'superglobal-access' => '/\$_(?:ENV)\b/'
            ];
            foreach ($extraBlockedPatterns as $label => $pattern) {
                if (preg_match($pattern, $code)) {
                    return $label;
                }
            }



            return null;
        }

        public function formatUnsafeUsageReason($label)
        {
            $label = strtolower(trim((string)$label));
            if ($label === '') {
                return '';
            }
            $map = [
                'external-process' => 'shell/exec process call',
                'environment-access' => 'environment access',
                'superglobal-access' => 'superglobal access',
                'globals-access' => 'global scope access',
                'include-require' => 'include/require',
                'stream-wrapper' => 'stream wrapper',
                'stream-read' => 'stream read',
                'socket-network' => 'network socket',
                'file-get-contents' => 'file read',
                'file-read' => 'file read',
                'dir-list' => 'directory list',
                'filesystem-iterator' => 'filesystem iterator',
                'file-object' => 'file object',
                'upload-flow' => 'upload access'
            ];
            if (isset($map[$label])) {
                return $map[$label];
            }
            return $label;
        }

        private function normalizeTemplateValidationPath($relativePath)
        {
            $relativePath = $this->normalizeRelativePath((string)$relativePath);
            $relativePath = strtolower(str_replace('\\', '/', ltrim((string)$relativePath, '/')));
            return trim((string)$relativePath);
        }

        public function isDynamicFunctionCallAllowedForTemplatePath($relativePath)
        {
            $normalizedTemplatePath = $this->normalizeTemplateValidationPath($relativePath);
            if ($normalizedTemplatePath === '') {
                return false;
            }

            $templateFileName = strtolower((string)basename($normalizedTemplatePath));
            return in_array($templateFileName, [
                'headerbackend.php',
                'header.php'
            ], true);
        }

        public function resolveUnsafeTemplateUsageForPath($code, $relativePath = '')
        {
            $blocked = $this->detectUnsafeTemplateUsage($code);
            if ($blocked === 'dynamic-function-call' && $this->isDynamicFunctionCallAllowedForTemplatePath($relativePath)) {
                return $this->detectUnsafeTemplateUsage($code, true);
            }
            return $blocked;
        }

        private function centralHiddenRefStoreEnabled()
        {
            $mode = strtolower(trim((string)zonely_runtime_config_value('ZONELY_TEMPLATE_REF_STORE', 'central')));
            return in_array($mode, ['1', 'true', 'yes', 'on', 'central'], true);
        }

        private function getCentralHiddenRefDirectory($domain, $createIfMissing = true)
        {
            $domain = $this->sanitizeDomain($domain);
            if ($domain === '') {
                return '';
            }
            $root = rtrim((string)$this->getTemplatesRoot(), '/\\');
            if ($root === '') {
                return '';
            }
            $dir = $root . '/.template-refs/' . $domain;
            if ($createIfMissing && !is_dir($dir)) {
                @mkdir($dir, 0777, true);
            }
            return $dir;
        }

        private function getLegacyVisibleHiddenRefDirectory($domain, $createIfMissing = false)
        {
            $domain = $this->sanitizeDomain($domain);
            if ($domain === '') {
                return '';
            }
            $root = rtrim((string)$this->getTemplatesRoot(), '/\\');
            if ($root === '') {
                return '';
            }
            $dir = $root . '/.sftp-converted/' . $domain . '/.refs';
            if ($createIfMissing && !is_dir($dir)) {
                @mkdir($dir, 0777, true);
            }
            return $dir;
        }

        private function removeEmptyDirectoriesUnder($rootPath)
        {
            $rootPath = rtrim(str_replace('\\', '/', (string)$rootPath), '/');
            if ($rootPath === '' || !is_dir($rootPath)) {
                return;
            }
            try {
                $iterator = new \RecursiveIteratorIterator(
                    new \RecursiveDirectoryIterator($rootPath, \RecursiveDirectoryIterator::SKIP_DOTS),
                    \RecursiveIteratorIterator::CHILD_FIRST
                );
                foreach ($iterator as $item) {
                    if (!$item->isDir()) {
                        continue;
                    }
                    $dirPath = str_replace('\\', '/', (string)$item->getPathname());
                    if ($dirPath === $rootPath) {
                        continue;
                    }
                    $children = @scandir($item->getPathname());
                    if (is_array($children) && count($children) <= 2) {
                        @rmdir($item->getPathname());
                    }
                }
            } catch (\Throwable $ignore) {
            }
        }

        private function migrateLegacyVisibleRefStore($domain)
        {
            $domain = $this->sanitizeDomain($domain);
            if ($domain === '') {
                return;
            }

            $legacyDir = $this->getLegacyVisibleHiddenRefDirectory($domain, false);
            if ($legacyDir === '' || !is_dir($legacyDir)) {
                return;
            }
            $targetDir = $this->getCentralHiddenRefDirectory($domain, true);
            if ($targetDir === '' || !is_dir($targetDir)) {
                return;
            }

            $moveFile = function ($legacyPath, $targetPath) {
                if (!is_file($legacyPath)) {
                    return;
                }
                $targetParent = dirname($targetPath);
                if (!is_dir($targetParent)) {
                    @mkdir($targetParent, 0777, true);
                }
                if (!is_file($targetPath)) {
                    $raw = @file_get_contents($legacyPath);
                    if (is_string($raw) && $raw !== '') {
                        @file_put_contents($targetPath, $raw, LOCK_EX);
                    }
                }
                @unlink($legacyPath);
            };

            $moveFile($legacyDir . '/hidden.tpl', $targetDir . '/hidden.tpl');
            $moveFile($legacyDir . '/main.hidden.tpl', $targetDir . '/main.hidden.tpl');

            $legacyTemplatesDir = $legacyDir . '/templates';
            $targetTemplatesDir = $targetDir . '/templates';
            if (is_dir($legacyTemplatesDir)) {
                try {
                    $iterator = new \RecursiveIteratorIterator(
                        new \RecursiveDirectoryIterator($legacyTemplatesDir, \RecursiveDirectoryIterator::SKIP_DOTS),
                        \RecursiveIteratorIterator::SELF_FIRST
                    );
                    foreach ($iterator as $item) {
                        $legacyPath = (string)$item->getPathname();
                        $legacyPathNorm = str_replace('\\', '/', $legacyPath);
                        $baseNorm = rtrim(str_replace('\\', '/', $legacyTemplatesDir), '/') . '/';
                        if (strpos($legacyPathNorm, $baseNorm) !== 0) {
                            continue;
                        }
                        $relative = ltrim(substr($legacyPathNorm, strlen($baseNorm)), '/');
                        if ($relative === '') {
                            continue;
                        }
                        $targetPath = $targetTemplatesDir . '/' . $relative;
                        if ($item->isDir()) {
                            if (!is_dir($targetPath)) {
                                @mkdir($targetPath, 0777, true);
                            }
                            continue;
                        }
                        if (!is_file($targetPath)) {
                            $raw = @file_get_contents($legacyPath);
                            if (is_string($raw) && $raw !== '') {
                                $targetParent = dirname($targetPath);
                                if (!is_dir($targetParent)) {
                                    @mkdir($targetParent, 0777, true);
                                }
                                @file_put_contents($targetPath, $raw, LOCK_EX);
                            }
                        }
                        @unlink($legacyPath);
                    }
                } catch (\Throwable $ignore) {
                }
            }

            $this->removeEmptyDirectoriesUnder($legacyDir);
        }

        private function buildTemplateHiddenRefFilePath($baseDir, $normalizedRelative, $createIfMissing = true)
        {
            $baseDir = rtrim((string)$baseDir, '/\\');
            $normalizedRelative = $this->normalizeTemplateRefRelativePath($normalizedRelative);
            if ($baseDir === '' || $normalizedRelative === '') {
                return '';
            }
            $key = strtolower((string)$normalizedRelative);
            $hash = sha1($key);
            $subDir = $baseDir . '/templates/' . substr($hash, 0, 2);
            if ($createIfMissing && !is_dir($subDir)) {
                @mkdir($subDir, 0777, true);
            }
            $slug = strtolower((string)basename($normalizedRelative));
            $slug = preg_replace('/[^a-z0-9._-]+/i', '-', $slug);
            $slug = trim((string)$slug, '-_.');
            if ($slug === '') {
                $slug = 'template';
            }
            return $subDir . '/' . $slug . '-' . substr($hash, 0, 16) . '.refs.json';
        }

        private function normalizeTemplateRefRelativePath($relativePath)
        {
            $relativePath = str_replace('\\', '/', trim((string)$relativePath));
            $relativePath = ltrim($relativePath, '/');
            $relativePath = preg_replace('~/+~', '/', $relativePath);
            if (!is_string($relativePath) || $relativePath === '') {
                return '';
            }

            $candidates = [$relativePath];
            if (preg_match('/\.tpl$/i', $relativePath)) {
                $phpCandidate = preg_replace('/\.tpl$/i', '.php', $relativePath);
                if (is_string($phpCandidate) && $phpCandidate !== '' && !in_array($phpCandidate, $candidates, true)) {
                    $candidates[] = $phpCandidate;
                }
            }
            foreach ($candidates as $candidate) {
                $baseInfo = $this->resolveBase($candidate);
                if ($baseInfo && !empty($baseInfo['relative'])) {
                    return str_replace('\\', '/', ltrim((string)$baseInfo['relative'], '/'));
                }
            }
            return $relativePath;
        }

        public function getCentralHiddenRefPath($domain)
        {
            $dir = $this->getCentralHiddenRefDirectory($domain, true);
            if ($dir === '') {
                return '';
            }
            $this->migrateLegacyVisibleRefStore($domain);
            return $dir . '/hidden.tpl';
        }

        public function getCentralMainHiddenPath($domain)
        {
            $dir = $this->getCentralHiddenRefDirectory($domain, true);
            if ($dir === '') {
                return '';
            }
            $this->migrateLegacyVisibleRefStore($domain);
            return $dir . '/main.hidden.tpl';
        }

        public function getTemplateHiddenRefPath($domain, $relativePath)
        {
            $normalizedRelative = $this->normalizeTemplateRefRelativePath($relativePath);
            if ($normalizedRelative === '') {
                return '';
            }
            return $this->getCentralHiddenRefPath($domain);
        }

        private function buildHiddenRefMapFromLines(array $refs)
        {
            $map = [];
            foreach ($refs as $line) {
                if (!is_string($line) || $line === '') {
                    continue;
                }
                if (!preg_match('/<\!\s*--\s*-*\s*ZONELY:REF:(\d+):((?:P|Z):[A-Za-z0-9+\/=\s]+)\s*--\s*>/i', $line, $match)) {
                    continue;
                }
                $id = (string)$match[1];
                $payload = $this->normalizeHiddenRefPayload((string)($match[2] ?? ''));
                if ($id === '' || $payload === '') {
                    continue;
                }
                $map[$id] = $payload;
            }
            if (!empty($map)) {
                ksort($map, SORT_NATURAL);
            }
            return $map;
        }

        private function buildHiddenRefLinesFromMap(array $map)
        {
            $lines = [];
            foreach ($map as $id => $payload) {
                $id = trim((string)$id);
                $payload = trim((string)$payload);
                if ($id === '' || !preg_match('/^\d+$/', $id) || !preg_match('/^(?:P|Z):[A-Za-z0-9+\/=]+$/', $payload)) {
                    continue;
                }
                $lines[] = '<!--ZONELY:REF:' . $id . ':' . $payload . '-->';
            }
            return $lines;
        }

        private function isDecodedHiddenRefPlaceholder($decoded)
        {
            $decoded = trim((string)$decoded);
            if ($decoded === '') {
                return false;
            }
            if (preg_match('/^<\s*(?:z-|zonely:)(?:important|ref)\b[^>]*\/?>$/i', $decoded) === 1) {
                return true;
            }
            if (preg_match('/^<\s*(?:z-|zonely:)(?:important|ref)\s*:\s*\d+\b[^>]*\/?>$/i', $decoded) === 1) {
                return true;
            }
            if (preg_match('/^<!--\s*ZN:(?:php|script):\d+\s*-->$/i', $decoded) === 1) {
                return true;
            }
            if (preg_match('/^<!--\s*ZONELY\s+(?:HIDDEN\s+PHP|SCRIPT)\s+BLOCK\s+\d+\s*-->$/i', $decoded) === 1) {
                return true;
            }
            return false;
        }

        private function extractHiddenRefMapFromContent($content)
        {
            $content = (string)$content;
            if ($content === '') {
                return [];
            }
            $map = [];
            if (preg_match_all('/<\!\s*--\s*-*\s*ZONELY:REF:(\d+):((?:P|Z):[A-Za-z0-9+\/=\s]+)\s*--\s*>/i', $content, $matches, PREG_SET_ORDER)) {
                foreach ($matches as $match) {
                    $id = (string)($match[1] ?? '');
                    $payload = $this->normalizeHiddenRefPayload((string)($match[2] ?? ''));
                    if ($id === '' || $payload === '') {
                        continue;
                    }
                    $map[$id] = $payload;
                }
            }
            if (!empty($map)) {
                ksort($map, SORT_NATURAL);
            }
            return $map;
        }

        private function collectRequiredHiddenRefIdsFromDisplay($content)
        {
            $content = (string)$content;
            if ($content === '') {
                return [];
            }

            $ids = [];
            $patterns = [
                '/<\s*(?:zonely:|z-)important\s*:\s*(\d+)\b/i',
                '/<\s*(?:zonely:|z-)important\b[^>]*\bref\s*=\s*["\']?(\d+)["\']?/i',
                '/<!--\s*ZN:(?:php|script):(\d+)\s*-->/i',
                '/<!--\s*ZONELY\s+(?:HIDDEN\s+PHP|SCRIPT)\s+BLOCK\s+(\d+)\s*-->/i',
                '/<\s*(?:zonely:|z-)ref\b[^>]*\bref\s*=\s*["\']?(\d+)["\']?/i'
            ];
            foreach ($patterns as $pattern) {
                if (!preg_match_all($pattern, $content, $matches)) {
                    continue;
                }
                $list = isset($matches[1]) && is_array($matches[1]) ? $matches[1] : [];
                foreach ($list as $idRaw) {
                    $id = trim((string)$idRaw);
                    if ($id === '' || !preg_match('/^\d+$/', $id)) {
                        continue;
                    }
                    $ids[$id] = $id;
                }
            }
            if (!empty($ids)) {
                ksort($ids, SORT_NATURAL);
            }
            return array_values($ids);
        }

        private function buildTemplateHiddenRefBucketKey($normalizedRelative)
        {
            $normalizedRelative = $this->normalizeTemplateRefRelativePath($normalizedRelative);
            if ($normalizedRelative === '') {
                return '';
            }
            return sha1(strtolower((string)$normalizedRelative));
        }

        private function readCentralTemplateRefBuckets($domain)
        {
            $result = [];
            if (!$this->centralHiddenRefStoreEnabled()) {
                return $result;
            }
            $domain = $this->sanitizeDomain($domain);
            if ($domain === '') {
                return $result;
            }
            $path = $this->getCentralHiddenRefPath($domain);
            if ($path === '' || !is_file($path)) {
                $decoded = null;
            } else {
                $raw = @file_get_contents($path);
                if (!is_string($raw) || trim($raw) === '') {
                    $decoded = null;
                } else {
                    $decoded = json_decode($raw, true);
                }
            }

            if (!is_array($decoded)) {
                $baseDir = $this->getCentralHiddenRefDirectory($domain, false);
                $templatesDir = ($baseDir !== '') ? ($baseDir . '/templates') : '';
                if ($templatesDir !== '' && is_dir($templatesDir)) {
                    try {
                        $iterator = new \RecursiveIteratorIterator(
                            new \RecursiveDirectoryIterator($templatesDir, \RecursiveDirectoryIterator::SKIP_DOTS),
                            \RecursiveIteratorIterator::SELF_FIRST
                        );
                        foreach ($iterator as $item) {
                            if (!$item->isFile() || !preg_match('/\.refs\.json$/i', (string)$item->getFilename())) {
                                continue;
                            }
                            $rawTemplate = @file_get_contents((string)$item->getPathname());
                            if (!is_string($rawTemplate) || trim($rawTemplate) === '') {
                                continue;
                            }
                            $decodedTemplate = json_decode($rawTemplate, true);
                            if (!is_array($decodedTemplate)) {
                                continue;
                            }
                            $relative = $this->normalizeTemplateRefRelativePath((string)($decodedTemplate['relative'] ?? ''));
                            if ($relative === '') {
                                continue;
                            }
                            $bucketKey = $this->buildTemplateHiddenRefBucketKey($relative);
                            if ($bucketKey === '') {
                                continue;
                            }
                            $refsRaw = isset($decodedTemplate['refs']) && is_array($decodedTemplate['refs']) ? $decodedTemplate['refs'] : [];
                            $mainRaw = isset($decodedTemplate['mainHidden']) && is_array($decodedTemplate['mainHidden']) ? $decodedTemplate['mainHidden'] : [];
                            $refs = [];
                            foreach ($refsRaw as $refId => $payloadRaw) {
                                $id = trim((string)$refId);
                                $payload = trim((string)$payloadRaw);
                                if ($id === '' || !preg_match('/^\d+$/', $id) || !preg_match('/^(?:P|Z):[A-Za-z0-9+\/=]+$/', $payload)) {
                                    continue;
                                }
                                $refs[$id] = $payload;
                            }
                            if (!empty($refs)) {
                                ksort($refs, SORT_NATURAL);
                            }
                            $mainHidden = [];
                            foreach ($mainRaw as $payloadRaw) {
                                $payload = $this->normalizeMainHiddenPayload((string)$payloadRaw);
                                if ($payload === '') {
                                    continue;
                                }
                                $mainHidden[$payload] = $payload;
                            }
                            if (empty($refs) && empty($mainHidden)) {
                                continue;
                            }
                            $result[$bucketKey] = [
                                'relative' => $relative,
                                'refs' => $refs,
                                'mainHidden' => array_values($mainHidden),
                                'updatedAt' => (string)($decodedTemplate['updatedAt'] ?? '')
                            ];
                        }
                    } catch (\Throwable $ignoreMigrationError) {
                    }

                    if (!empty($result)) {
                        $this->writeCentralTemplateRefBuckets($domain, $result);
                    }
                    $this->removeEmptyDirectoriesUnder($templatesDir);
                }
                return $result;
            }
            $templates = isset($decoded['templates']) && is_array($decoded['templates']) ? $decoded['templates'] : [];
            foreach ($templates as $bucketKey => $bucketData) {
                if (!is_array($bucketData)) {
                    continue;
                }
                $relative = $this->normalizeTemplateRefRelativePath((string)($bucketData['relative'] ?? ''));
                if ($relative === '') {
                    continue;
                }
                $refsRaw = isset($bucketData['refs']) && is_array($bucketData['refs']) ? $bucketData['refs'] : [];
                $mainRaw = isset($bucketData['mainHidden']) && is_array($bucketData['mainHidden']) ? $bucketData['mainHidden'] : [];
                $refs = [];
                foreach ($refsRaw as $refId => $payloadRaw) {
                    $id = trim((string)$refId);
                    $payload = trim((string)$payloadRaw);
                    if ($id === '' || !preg_match('/^\d+$/', $id) || !preg_match('/^(?:P|Z):[A-Za-z0-9+\/=]+$/', $payload)) {
                        continue;
                    }
                    $refs[$id] = $payload;
                }
                if (!empty($refs)) {
                    ksort($refs, SORT_NATURAL);
                }
                $mainHidden = [];
                foreach ($mainRaw as $payloadRaw) {
                    $payload = $this->normalizeMainHiddenPayload((string)$payloadRaw);
                    if ($payload === '') {
                        continue;
                    }
                    $mainHidden[$payload] = $payload;
                }
                $entry = [
                    'relative' => $relative,
                    'refs' => $refs,
                    'mainHidden' => array_values($mainHidden),
                    'updatedAt' => (string)($bucketData['updatedAt'] ?? '')
                ];
                $key = trim((string)$bucketKey);
                if ($key === '') {
                    $key = $this->buildTemplateHiddenRefBucketKey($relative);
                }
                if ($key === '') {
                    continue;
                }
                $result[$key] = $entry;
            }
            return $result;
        }

        private function writeCentralTemplateRefBuckets($domain, array $buckets)
        {
            if (!$this->centralHiddenRefStoreEnabled()) {
                return;
            }
            $path = $this->getCentralHiddenRefPath($domain);
            if ($path === '') {
                return;
            }
            if (empty($buckets)) {
                if (is_file($path)) {
                    @unlink($path);
                }
                return;
            }
            $templates = [];
            ksort($buckets, SORT_NATURAL);
            foreach ($buckets as $bucketKey => $bucketData) {
                if (!is_array($bucketData)) {
                    continue;
                }
                $relative = $this->normalizeTemplateRefRelativePath((string)($bucketData['relative'] ?? ''));
                if ($relative === '') {
                    continue;
                }
                $refsRaw = isset($bucketData['refs']) && is_array($bucketData['refs']) ? $bucketData['refs'] : [];
                $mainRaw = isset($bucketData['mainHidden']) && is_array($bucketData['mainHidden']) ? $bucketData['mainHidden'] : [];
                $refs = [];
                foreach ($refsRaw as $refId => $payloadRaw) {
                    $id = trim((string)$refId);
                    $payload = trim((string)$payloadRaw);
                    if ($id === '' || !preg_match('/^\d+$/', $id) || !preg_match('/^(?:P|Z):[A-Za-z0-9+\/=]+$/', $payload)) {
                        continue;
                    }
                    $refs[$id] = $payload;
                }
                if (!empty($refs)) {
                    ksort($refs, SORT_NATURAL);
                }
                $mainHidden = [];
                foreach ($mainRaw as $payloadRaw) {
                    $payload = $this->normalizeMainHiddenPayload((string)$payloadRaw);
                    if ($payload === '') {
                        continue;
                    }
                    $mainHidden[$payload] = $payload;
                }
                $mainHidden = array_values($mainHidden);
                if (empty($refs) && empty($mainHidden)) {
                    continue;
                }
                $key = trim((string)$bucketKey);
                if ($key === '') {
                    $key = $this->buildTemplateHiddenRefBucketKey($relative);
                }
                if ($key === '') {
                    continue;
                }
                $templates[$key] = [
                    'relative' => $relative,
                    'updatedAt' => date('c'),
                    'refs' => $refs,
                    'mainHidden' => $mainHidden
                ];
            }

            if (empty($templates)) {
                if (is_file($path)) {
                    @unlink($path);
                }
                return;
            }

            $payload = [
                'version' => 2,
                'updatedAt' => date('c'),
                'templates' => $templates
            ];
            $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if (!is_string($json) || $json === '') {
                return;
            }
            if (is_file($path)) {
                $existingRaw = @file_get_contents($path);
                $existingDecoded = is_string($existingRaw) ? json_decode($existingRaw, true) : null;
                if (is_string($existingRaw) && trim($existingRaw) !== '' && !is_array($existingDecoded)) {
                    $backupPath = dirname($path) . '/hidden.legacy.tpl';
                    if (!is_file($backupPath)) {
                        @file_put_contents($backupPath, $existingRaw, LOCK_EX);
                    }
                }
            }
            @file_put_contents($path, $json . "\n", LOCK_EX);
            @chmod($path, 0666);
        }

        private function isCentralTemplateRefStoreJson($domain)
        {
            if (!$this->centralHiddenRefStoreEnabled()) {
                return false;
            }
            $path = $this->getCentralHiddenRefPath($domain);
            if ($path === '' || !is_file($path)) {
                return false;
            }
            $raw = @file_get_contents($path);
            if (!is_string($raw) || trim($raw) === '') {
                return false;
            }
            $decoded = json_decode($raw, true);
            return is_array($decoded) && isset($decoded['templates']) && is_array($decoded['templates']);
        }

        private function readTemplateHiddenRefStore($domain, $relativePath)
        {
            $normalizedRelative = $this->normalizeTemplateRefRelativePath($relativePath);
            $result = [
                'relative' => $normalizedRelative,
                'refs' => [],
                'mainHidden' => []
            ];
            if ($normalizedRelative === '' || !$this->centralHiddenRefStoreEnabled()) {
                return $result;
            }

            $bucketKey = $this->buildTemplateHiddenRefBucketKey($normalizedRelative);
            if ($bucketKey !== '') {
                $buckets = $this->readCentralTemplateRefBuckets($domain);
                if (isset($buckets[$bucketKey]) && is_array($buckets[$bucketKey])) {
                    $bucket = $buckets[$bucketKey];
                    $result['refs'] = isset($bucket['refs']) && is_array($bucket['refs']) ? $bucket['refs'] : [];
                    $result['mainHidden'] = isset($bucket['mainHidden']) && is_array($bucket['mainHidden']) ? $bucket['mainHidden'] : [];
                    return $result;
                }
            }

            $dir = $this->getCentralHiddenRefDirectory($domain, false);
            $legacyPath = $this->buildTemplateHiddenRefFilePath($dir, $normalizedRelative, false);
            if ($legacyPath === '' || !is_file($legacyPath)) {
                return $result;
            }

            $raw = @file_get_contents($legacyPath);
            if (!is_string($raw) || $raw === '') {
                return $result;
            }
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                $refsRaw = isset($decoded['refs']) && is_array($decoded['refs']) ? $decoded['refs'] : [];
                foreach ($refsRaw as $refId => $payloadRaw) {
                    $id = trim((string)$refId);
                    $payload = trim((string)$payloadRaw);
                    if ($id === '' || !preg_match('/^\d+$/', $id) || !preg_match('/^(?:P|Z):[A-Za-z0-9+\/=]+$/', $payload)) {
                        continue;
                    }
                    $result['refs'][$id] = $payload;
                }
                $mainRaw = isset($decoded['mainHidden']) && is_array($decoded['mainHidden']) ? $decoded['mainHidden'] : [];
                foreach ($mainRaw as $payloadRaw) {
                    $payload = $this->normalizeMainHiddenPayload((string)$payloadRaw);
                    if ($payload === '') {
                        continue;
                    }
                    $result['mainHidden'][$payload] = $payload;
                }
                if (!empty($result['refs'])) {
                    ksort($result['refs'], SORT_NATURAL);
                }
                $result['mainHidden'] = array_values($result['mainHidden']);
                $this->writeTemplateHiddenRefStore($domain, $normalizedRelative, $result['refs'], $result['mainHidden']);
                return $result;
            }

            $result['refs'] = $this->extractHiddenRefMapFromContent($raw);
            if (preg_match_all('/<!--\s*ZONELY:MAINHIDDEN:((?:P|Z):[A-Za-z0-9+\/=]+)\s*-->/i', $raw, $matches, PREG_SET_ORDER)) {
                foreach ($matches as $match) {
                    $payload = $this->normalizeMainHiddenPayload($match[1] ?? '');
                    if ($payload === '') {
                        continue;
                    }
                    $result['mainHidden'][$payload] = $payload;
                }
            }
            $result['mainHidden'] = array_values($result['mainHidden']);
            if (!empty($result['refs']) || !empty($result['mainHidden'])) {
                $this->writeTemplateHiddenRefStore($domain, $normalizedRelative, $result['refs'], $result['mainHidden']);
            }
            return $result;
        }

        private function writeTemplateHiddenRefStore($domain, $relativePath, array $refMap, array $mainPayloads)
        {
            if (!$this->centralHiddenRefStoreEnabled()) {
                return;
            }
            $normalizedRelative = $this->normalizeTemplateRefRelativePath($relativePath);
            if ($normalizedRelative === '') {
                return;
            }

            $normalizedRefs = [];
            foreach ($refMap as $refId => $payloadRaw) {
                $id = trim((string)$refId);
                $payload = trim((string)$payloadRaw);
                if ($id === '' || !preg_match('/^\d+$/', $id) || !preg_match('/^(?:P|Z):[A-Za-z0-9+\/=]+$/', $payload)) {
                    continue;
                }
                $normalizedRefs[$id] = $payload;
            }
            if (!empty($normalizedRefs)) {
                ksort($normalizedRefs, SORT_NATURAL);
            }

            $normalizedMain = [];
            foreach ($mainPayloads as $payloadRaw) {
                $payload = $this->normalizeMainHiddenPayload((string)$payloadRaw);
                if ($payload === '') {
                    continue;
                }
                $normalizedMain[$payload] = $payload;
            }
            $normalizedMain = array_values($normalizedMain);

            $bucketKey = $this->buildTemplateHiddenRefBucketKey($normalizedRelative);
            if ($bucketKey === '') {
                return;
            }
            $buckets = $this->readCentralTemplateRefBuckets($domain);
            if (empty($normalizedRefs) && empty($normalizedMain)) {
                if (isset($buckets[$bucketKey])) {
                    unset($buckets[$bucketKey]);
                }
            } else {
                $buckets[$bucketKey] = [
                    'relative' => $normalizedRelative,
                    'refs' => $normalizedRefs,
                    'mainHidden' => $normalizedMain
                ];
            }
            $this->writeCentralTemplateRefBuckets($domain, $buckets);

            $dir = $this->getCentralHiddenRefDirectory($domain, false);
            $legacyTemplatePath = $this->buildTemplateHiddenRefFilePath($dir, $normalizedRelative, false);
            if ($legacyTemplatePath !== '' && is_file($legacyTemplatePath)) {
                @unlink($legacyTemplatePath);
            }
        }

        public function extractHiddenRefDefinitions($content)
        {
            $content = (string)$content;
            if ($content === '') {
                return ['content' => '', 'refs' => []];
            }
            $refs = [];
            $cleaned = preg_replace_callback('/<\!\s*--\s*-*\s*ZONELY:REF:(\d+):((?:P|Z):[A-Za-z0-9+\/=\s]+)\s*--\s*>\s*/i', function ($matches) use (&$refs) {
                $id = isset($matches[1]) ? (string)$matches[1] : '';
                $payload = $this->normalizeHiddenRefPayload((string)($matches[2] ?? ''));
                if ($id !== '' && $payload !== '') {
                    $refs[$id] = '<!--ZONELY:REF:' . $id . ':' . $payload . '-->';
                }
                return '';
            }, $content);
            if (!is_string($cleaned)) {
                $cleaned = $content;
            }
            $cleaned = rtrim((string)$cleaned, "\r\n");
            return ['content' => $cleaned, 'refs' => array_values($refs)];
        }

        public function storeCentralHiddenRefs($domain, array $refs)
        {
            if (!$this->centralHiddenRefStoreEnabled() || empty($refs)) {
                return;
            }
            $path = $this->getCentralHiddenRefPath($domain);
            if ($path === '') {
                return;
            }
            if ($this->isCentralTemplateRefStoreJson($domain)) {
                return;
            }

            $existing = [];
            if (is_file($path)) {
                $raw = @file_get_contents($path);
                if (is_string($raw) && $raw !== '') {
                    $existing = $this->extractHiddenRefMapFromContent($raw);
                }
            }

            $incoming = $this->buildHiddenRefMapFromLines($refs);
            foreach ($incoming as $id => $payload) {
                $existing[$id] = $payload;
            }
            if (empty($existing)) {
                return;
            }
            ksort($existing, SORT_NATURAL);
            $lines = $this->buildHiddenRefLinesFromMap($existing);
            if (empty($lines)) {
                return;
            }
            $body = implode("\n", $lines) . "\n";
            @file_put_contents($path, $body, LOCK_EX);
        }

        public function storeCentralMainHiddenMarkers($domain, array $payloads)
        {
            if (!$this->centralHiddenRefStoreEnabled() || empty($payloads)) {
                return;
            }
            $path = $this->getCentralMainHiddenPath($domain);
            if ($path === '') {
                return;
            }

            $existing = [];
            if (is_file($path)) {
                $raw = @file_get_contents($path);
                if (is_string($raw) && $raw !== '') {
                    if (preg_match_all('/<!--\s*ZONELY:MAINHIDDEN:((?:P|Z):[A-Za-z0-9+\/=]+)\s*-->/i', $raw, $matches, PREG_SET_ORDER)) {
                        foreach ($matches as $match) {
                            $payload = $this->normalizeMainHiddenPayload($match[1] ?? '');
                            if ($payload === '') {
                                continue;
                            }
                            $existing[$payload] = $payload;
                        }
                    }
                }
            }

            foreach ($payloads as $payload) {
                $normalized = $this->normalizeMainHiddenPayload((string)$payload);
                if ($normalized === '') {
                    continue;
                }
                $existing[$normalized] = $normalized;
            }
            if (empty($existing)) {
                return;
            }

            $lines = [];
            foreach (array_values($existing) as $payload) {
                $lines[] = '<!--ZONELY:MAINHIDDEN:' . $payload . '-->';
            }
            $body = implode("\n", $lines) . "\n";
            @file_put_contents($path, $body, LOCK_EX);
        }

        public function readCentralMainHiddenMarkers($domain)
        {
            $result = [];
            if (!$this->centralHiddenRefStoreEnabled()) {
                return $result;
            }
            $path = $this->getCentralMainHiddenPath($domain);
            if ($path === '' || !is_file($path)) {
                return $result;
            }
            $raw = @file_get_contents($path);
            if (!is_string($raw) || $raw === '') {
                return $result;
            }
            if (preg_match_all('/<!--\s*ZONELY:MAINHIDDEN:((?:P|Z):[A-Za-z0-9+\/=]+)\s*-->/i', $raw, $matches, PREG_SET_ORDER)) {
                foreach ($matches as $match) {
                    $payload = $this->normalizeMainHiddenPayload($match[1] ?? '');
                    if ($payload === '') {
                        continue;
                    }
                    $result[$payload] = $payload;
                }
            }
            return array_values($result);
        }

        public function storeCentralHiddenRefsFromDisplay($domain, $content, $relativePath = '')
        {
            if (!$this->centralHiddenRefStoreEnabled()) {
                return (string)$content;
            }

            $normalizedContent = (string)$content;
            $mainExtracted = $this->extractMainHiddenDisplayMarkers($normalizedContent);
            $normalizedContent = isset($mainExtracted['content']) ? (string)$mainExtracted['content'] : $normalizedContent;
            $mainPayloads = isset($mainExtracted['payloads']) && is_array($mainExtracted['payloads']) ? $mainExtracted['payloads'] : [];

            $extracted = $this->extractHiddenRefDefinitions($normalizedContent);
            $normalizedContent = isset($extracted['content']) ? (string)$extracted['content'] : $normalizedContent;
            $refMap = $this->buildHiddenRefMapFromLines(isset($extracted['refs']) && is_array($extracted['refs']) ? $extracted['refs'] : []);
            if (!empty($refMap)) {
                foreach ($refMap as $refId => $payload) {
                    $payload = $this->normalizeHiddenRefPayload((string)$payload);
                    if ($payload === '') {
                        unset($refMap[$refId]);
                        continue;
                    }
                    $decoded = $this->decodeHiddenSegment($payload);
                    if ($this->isDecodedHiddenRefPlaceholder($decoded)) {
                        unset($refMap[$refId]);
                    } else {
                        $refMap[$refId] = $payload;
                    }
                }
            }

            $normalizedRelative = $this->normalizeTemplateRefRelativePath($relativePath);
            if ($normalizedRelative !== '') {
                $this->writeTemplateHiddenRefStore($domain, $normalizedRelative, $refMap, $mainPayloads);
                return $normalizedContent;
            }

            if ($this->isCentralTemplateRefStoreJson($domain)) {
                return $normalizedContent;
            }

            if (!empty($mainPayloads)) {
                $this->storeCentralMainHiddenMarkers($domain, $mainPayloads);
            }
            if (!empty($refMap)) {
                $this->storeCentralHiddenRefs($domain, $this->buildHiddenRefLinesFromMap($refMap));
            }

            return $normalizedContent;
        }

        public function attachCentralHiddenRefs($domain, $content, $relativePath = '')
        {
            $content = (string)$content;
            if (!$this->centralHiddenRefStoreEnabled()) {
                return $content;
            }

            $body = rtrim($content, "\r\n");
            $normalizedRelative = $this->normalizeTemplateRefRelativePath($relativePath);

            $refMap = [];
            $mainPayloads = [];
            if ($normalizedRelative !== '') {
                $templateStore = $this->readTemplateHiddenRefStore($domain, $normalizedRelative);
                $refMap = isset($templateStore['refs']) && is_array($templateStore['refs']) ? $templateStore['refs'] : [];
                $mainPayloads = isset($templateStore['mainHidden']) && is_array($templateStore['mainHidden']) ? $templateStore['mainHidden'] : [];
            }

            if (empty($refMap)) {
                $legacyPath = $this->getCentralHiddenRefPath($domain);
                if ($legacyPath !== '' && is_file($legacyPath)) {
                    $rawRefs = @file_get_contents($legacyPath);
                    if (is_string($rawRefs) && $rawRefs !== '') {
                        $legacyMap = $this->extractHiddenRefMapFromContent($rawRefs);
                        if ($normalizedRelative !== '') {
                            $requiredIds = $this->collectRequiredHiddenRefIdsFromDisplay($body);
                            if (!empty($requiredIds)) {
                                foreach ($requiredIds as $requiredId) {
                                    $requiredId = trim((string)$requiredId);
                                    if ($requiredId === '' || !isset($legacyMap[$requiredId])) {
                                        continue;
                                    }
                                    $refMap[$requiredId] = (string)$legacyMap[$requiredId];
                                }
                            }
                        } else {
                            $refMap = $legacyMap;
                        }
                    }
                }
            }

            if (!empty($refMap)) {
                $existingMap = $this->extractHiddenRefMapFromContent($body);
                $appendLines = [];
                foreach ($refMap as $id => $payload) {
                    $id = trim((string)$id);
                    $payload = trim((string)$payload);
                    $decoded = $this->decodeHiddenSegment($payload);
                    if (
                        $id === ''
                        || isset($existingMap[$id])
                        || !preg_match('/^\d+$/', $id)
                        || !preg_match('/^(?:P|Z):[A-Za-z0-9+\/=]+$/', $payload)
                        || $this->isDecodedHiddenRefPlaceholder($decoded)
                    ) {
                        continue;
                    }
                    $appendLines[] = '<!--ZONELY:REF:' . $id . ':' . $payload . '-->';
                }
                if (!empty($appendLines)) {
                    if ($body !== '') {
                        $body .= "\n";
                    }
                    $body .= implode("\n", $appendLines);
                }
            }

            if (empty($mainPayloads) && $normalizedRelative === '') {
                $mainPayloads = $this->readCentralMainHiddenMarkers($domain);
            }
            if (!empty($mainPayloads)) {
                $currentMainPayloads = $this->collectMainHiddenPayloads($body);
                $currentMainMap = [];
                foreach ($currentMainPayloads as $payload) {
                    $currentMainMap[(string)$payload] = true;
                }
                foreach ($mainPayloads as $payload) {
                    $payload = $this->normalizeMainHiddenPayload((string)$payload);
                    if ($payload === '' || isset($currentMainMap[$payload])) {
                        continue;
                    }
                    if ($body !== '') {
                        $body .= "\n";
                    }
                    $body .= '/' . '* Main code hidden *' . '/<!--' . $payload . '-->';
                }
            }

            return (string)$body;
        }

        private function tokensContainClosure(array $tokens): bool
        {
            foreach ($tokens as $t) {
                if (!is_array($t)) {
                    continue;
                }
                if ($t[0] === T_FUNCTION) {
                    return true;
                }
                if (defined('T_FN') && $t[0] === T_FN) {
                    return true;
                }
            }
            return false;
        }

        private function decodeLiteralString($value)
        {
            $value = $this->unquote($value);
            return stripcslashes($value);
        }

        private function resolveConstantStringFromTokens(array $tokens)
        {
            $value = '';
            $hasString = false;

            foreach ($tokens as $t) {
                if ($this->isIgnorableToken($t)) {
                    continue;
                }
                if ($t === '.') {
                    continue;
                }
                if (is_array($t) && $t[0] === T_CONSTANT_ENCAPSED_STRING) {
                    $value .= $this->decodeLiteralString($t[1]);
                    $hasString = true;
                    continue;
                }
                return null;
            }

            return $hasString ? $value : null;
        }

        private function tokensContainRemoteProtocolLiteral(array $tokens): bool
        {
            foreach ($tokens as $t) {
                if (!is_array($t) || $t[0] !== T_CONSTANT_ENCAPSED_STRING) {
                    continue;
                }
                $literal = $this->decodeLiteralString((string)$t[1]);
                if ($this->isRemoteStreamLocation($literal)) {
                    return true;
                }
            }
            return false;
        }

        private function isNullOrFalseLiteral(array $tokens): bool
        {
            $found = false;
            foreach ($tokens as $t) {
                if ($this->isIgnorableToken($t)) {
                    continue;
                }
                if (!is_array($t)) {
                    return false;
                }
                $text = strtolower($t[1] ?? '');
                if ($text === 'null' || $text === 'false') {
                    $found = true;
                    continue;
                }
                return false;
            }
            return $found;
        }

        private function normalizeCallableName($name)
        {
            $name = ltrim((string) $name, '\\');
            return strtolower($name);
        }

        private function callbackArgumentIsDangerous(array $tokens, array $danger): bool
        {
            $hasMeaning = false;
            foreach ($tokens as $t) {
                if (!$this->isIgnorableToken($t)) {
                    $hasMeaning = true;
                    break;
                }
            }
            if (!$hasMeaning) {
                return false;
            }

            if ($this->tokensContainClosure($tokens)) {
                return false;
            }

            if ($this->isNullOrFalseLiteral($tokens)) {
                return false;
            }

            $value = $this->resolveConstantStringFromTokens($tokens);
            if ($value !== null) {
                $name = $this->normalizeCallableName($value);
                return isset($danger[$name]);
            }

            return true;
        }

         
        private function unquote($s)
        {
            $s = trim($s);
            if ($s === '') {
                return $s;
            }
            $q = $s[0];
            if (($q === "'" || $q === '"') && substr($s, -1) === $q) {
                $s = substr($s, 1, -1);
            }
            return $s;
        }

         
        private function pregReplaceUsesEModifier(array $tokens, int $i): bool
        {
            $n = count($tokens);
            $j = $i + 1;
            while ($j < $n && is_array($tokens[$j]) && $tokens[$j][0] === T_WHITESPACE) {
                $j++;
            }
            if ($j >= $n || $tokens[$j] !== '(') {
                return false;
            }
            $j++;

            while ($j < $n && is_array($tokens[$j]) && $tokens[$j][0] === T_WHITESPACE) {
                $j++;
            }
            if (!($j < $n && is_array($tokens[$j]) && $tokens[$j][0] === T_CONSTANT_ENCAPSED_STRING)) {
                return false;
            }
            $pattern = $this->unquote($tokens[$j][1]);
            if ($pattern === '') {
                return false;
            }

            $delim = $pattern[0];
            $last = $this->findLastUnescapedDelimiter($pattern, $delim);
            if ($last === -1) {
                return false;
            }

            $modifiers = substr($pattern, $last + 1);
            return (strpos($modifiers, 'e') !== false);
        }

         
        private function findLastUnescapedDelimiter(string $pattern, string $delim): int
        {
            $len = strlen($pattern);
            for ($p = $len - 1; $p > 0; $p--) {
                if ($pattern[$p] === $delim) {
                    $bs = 0;
                    $q = $p - 1;
                    while ($q >= 0 && $pattern[$q] === '\\') {
                        $bs++;
                        $q--;
                    }
                    if ($bs % 2 === 0) {
                        return (int)$p;
                    }
                }
            }
            return -1;
        }

         
        private function callUserFuncDangerous(array $tokens, int $i, array $danger): bool
        {
            $n = count($tokens);
            $j = $i + 1;
            while ($j < $n && is_array($tokens[$j]) && $tokens[$j][0] === T_WHITESPACE) {
                $j++;
            }
            if ($j >= $n || $tokens[$j] !== '(') {
                return false;
            }
            $j++;
            while ($j < $n && is_array($tokens[$j]) && $tokens[$j][0] === T_WHITESPACE) {
                $j++;
            }

            if ($j < $n && is_array($tokens[$j]) && $tokens[$j][0] === T_CONSTANT_ENCAPSED_STRING) {
                $fn = strtolower($this->unquote($tokens[$j][1]));
                return isset($danger[$fn]);
            }
            return false;
        }
    }
}
