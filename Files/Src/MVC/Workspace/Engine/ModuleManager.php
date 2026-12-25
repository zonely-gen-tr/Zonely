<?php

require_once __DIR__ . '/../../I18n/Runtime.php';

if (!class_exists('ZonelyTemplateModuleManager')) {
    class ZonelyTemplateModuleManager
    {
        private $root;
        private $modulesRoot;
        private $templateManager;
        private $cloudGateway = null;

        public function __construct($rootPath, ?ZonelyTemplateManager $templateManager = null)
        {
            $this->root = rtrim((string) $rootPath, DIRECTORY_SEPARATOR);
            $this->modulesRoot = \Zonely\MVC\Workspace\Security\PrivateStorage::ensure('workspace/module-engine');
            $this->templateManager = $templateManager ?: new ZonelyTemplateManager($this->root);
            $this->ensureDirectory($this->modulesRoot);
            $this->ensureDirectoryProtection($this->modulesRoot);
        }

        private function getCloudGateway()
        {
            return null;
        }

        public function cloudGateway()
        {
            return $this->getCloudGateway();
        }

        private function ensureDirectory($directory)
        {
            if (!is_dir($directory)) {
                @mkdir($directory, 0775, true);
            }
        }

        private function ensureDirectoryProtection($directory)
        {
            return;
        }

        private function normalizePath($path)
        {
            $path = str_replace('\\', '/', (string) $path);
            $path = preg_replace('~^/+~', '', $path);
            $segments = explode('/', $path);
            $safe = [];
            foreach ($segments as $segment) {
                if ($segment === '' || $segment === '.') {
                    continue;
                }
                if ($segment === '..') {
                    array_pop($safe);
                    continue;
                }
                $safe[] = $segment;
            }
            return implode('/', $safe);
        }

        private function hasPhpExtension($path)
        {
            $extension = strtolower((string) pathinfo((string) $path, PATHINFO_EXTENSION));
            return $extension === 'php';
        }

        private function normalizeModuleTemplatePath($relativePath, $forceAdmin = false)
        {
            $relative = $this->normalizePath($relativePath);
            if ($relative === '') {
                return '';
            }

            $lower = strtolower($relative);
            $adminMap = [
                'files/src/admin/' => 'Admin/',
                'files/admin/' => 'Admin/',
                'files/controllers/drawers/' => 'Admin/Drawers/',
                'drawers/' => 'Admin/Drawers/',
                'admin/' => 'Admin/'
            ];
            foreach ($adminMap as $prefix => $mappedPrefix) {
                if (strpos($lower, $prefix) !== 0) {
                    continue;
                }
                $tail = $this->normalizePath(substr($relative, strlen($prefix)));
                if ($tail === '') {
                    return rtrim($mappedPrefix, '/');
                }
                return $this->normalizePath($mappedPrefix . $tail);
            }

            if ($forceAdmin) {
                $tail = $relative;
                if (stripos($tail, 'Admin/') === 0) {
                    $tail = substr($tail, strlen('Admin/'));
                }
                $tail = $this->normalizePath($tail);
                if ($tail === '') {
                    return 'Admin';
                }
                return $this->normalizePath('Admin/' . $tail);
            }

            return $relative;
        }

        private function classifyModuleTemplateScope($relativePath)
        {
            $relative = $this->normalizeModuleTemplatePath($relativePath);
            if ($relative !== '' && stripos($relative, 'Admin/') === 0) {
                return 'admin';
            }
            return 'site';
        }

        private function normalizeModuleIntegrationPayload($integration)
        {
            if (!is_array($integration)) {
                return [
                    'scopes' => [],
                    'siteCount' => 0,
                    'adminCount' => 0,
                    'supportsSite' => false,
                    'supportsAdmin' => false,
                    'both' => false
                ];
            }

            $siteCount = isset($integration['siteCount']) ? max(0, (int) $integration['siteCount']) : 0;
            $adminCount = isset($integration['adminCount']) ? max(0, (int) $integration['adminCount']) : 0;
            $supportsSite = !empty($integration['supportsSite']);
            $supportsAdmin = !empty($integration['supportsAdmin']);

            $scopes = [];
            if (isset($integration['scopes']) && is_array($integration['scopes'])) {
                foreach ($integration['scopes'] as $scopeValue) {
                    $scope = strtolower(trim((string) $scopeValue));
                    if ($scope === 'site' || $scope === 'admin') {
                        $scopes[$scope] = true;
                    }
                }
            }

            if (isset($scopes['site'])) {
                $supportsSite = true;
            }
            if (isset($scopes['admin'])) {
                $supportsAdmin = true;
            }

            if ($siteCount > 0) {
                $supportsSite = true;
            }
            if ($adminCount > 0) {
                $supportsAdmin = true;
            }

            if ($supportsSite && $siteCount <= 0) {
                $siteCount = 1;
            }
            if ($supportsAdmin && $adminCount <= 0) {
                $adminCount = 1;
            }

            $scopeList = [];
            if ($supportsSite) {
                $scopeList[] = 'site';
            }
            if ($supportsAdmin) {
                $scopeList[] = 'admin';
            }

            return [
                'scopes' => $scopeList,
                'siteCount' => $siteCount,
                'adminCount' => $adminCount,
                'supportsSite' => $supportsSite,
                'supportsAdmin' => $supportsAdmin,
                'both' => $supportsSite && $supportsAdmin
            ];
        }

        private function resolveModuleIntegration($templates, $fallback = null)
        {
            $siteCount = 0;
            $adminCount = 0;

            if (is_array($templates)) {
                foreach ($templates as $templateItem) {
                    $path = '';
                    if (is_array($templateItem)) {
                        $path = (string) ($templateItem['path'] ?? ($templateItem['relative'] ?? ''));
                    } elseif (is_string($templateItem)) {
                        $path = $templateItem;
                    }
                    $path = $this->normalizeModuleTemplatePath($path);
                    if ($path === '') {
                        continue;
                    }
                    if ($this->classifyModuleTemplateScope($path) === 'admin') {
                        $adminCount++;
                    } else {
                        $siteCount++;
                    }
                }
            }

            if ($siteCount === 0 && $adminCount === 0) {
                return $this->normalizeModuleIntegrationPayload($fallback);
            }

            $supportsSite = $siteCount > 0;
            $supportsAdmin = $adminCount > 0;
            $scopes = [];
            if ($supportsSite) {
                $scopes[] = 'site';
            }
            if ($supportsAdmin) {
                $scopes[] = 'admin';
            }

            return [
                'scopes' => $scopes,
                'siteCount' => $siteCount,
                'adminCount' => $adminCount,
                'supportsSite' => $supportsSite,
                'supportsAdmin' => $supportsAdmin,
                'both' => $supportsSite && $supportsAdmin
            ];
        }

        private function decorateModuleIntegrationMeta(array $meta)
        {
            $templates = isset($meta['templates']) && is_array($meta['templates']) ? $meta['templates'] : [];
            $integration = $this->resolveModuleIntegration($templates, $meta['integration'] ?? null);
            $meta['integration'] = $integration;
            $meta['supportsSite'] = !empty($integration['supportsSite']);
            $meta['supportsAdmin'] = !empty($integration['supportsAdmin']);
            if (!isset($meta['templateCount']) || (int) $meta['templateCount'] <= 0) {
                $meta['templateCount'] = is_array($templates) ? count($templates) : 0;
            }
            return $meta;
        }

        private function slugify($value, $fallback = 'module')
        {
            $value = strtolower(trim((string) $value));
            $value = preg_replace('/[^a-z0-9\-_]+/', '-', $value);
            $value = trim($value, '-_');
            return $value !== '' ? $value : $fallback;
        }

        private function sanitizeThemeValue($themeName)
        {
            return $this->templateManager->sanitizeThemeName($themeName, true);
        }

        private function normalizeThemesInput($themes)
        {
            $values = [];
            if (is_string($themes)) {
                $raw = trim($themes);
                if ($raw !== '') {
                    $decoded = json_decode($raw, true);
                    if (is_array($decoded)) {
                        $values = $decoded;
                    } else {
                        $values = preg_split('/[\s,;|]+/', $raw);
                    }
                }
            } elseif (is_array($themes)) {
                $values = $themes;
            }

            $normalized = [];
            foreach ((array) $values as $item) {
                if (is_array($item) && isset($item['name'])) {
                    $item = $item['name'];
                }
                $safe = $this->sanitizeThemeValue($item);
                if ($safe === '') {
                    continue;
                }
                $normalized[$safe] = $safe;
            }
            return array_values($normalized);
        }

        public function normalizeThemeTargets($themes)
        {
            return $this->normalizeThemesInput($themes);
        }

        private function extractThemeTargetsFromConfig(array $config)
        {
            $candidates = [];
            foreach (['targetThemes', 'targets', 'themes', 'integrations'] as $key) {
                if (isset($config[$key])) {
                    $candidates[] = $config[$key];
                }
            }
            if (isset($config['theme']) && !is_array($config['theme'])) {
                $candidates[] = [$config['theme']];
            }
            $merged = [];
            foreach ($candidates as $candidate) {
                $merged = array_merge($merged, $this->normalizeThemesInput($candidate));
            }
            $unique = [];
            foreach ($merged as $theme) {
                $unique[$theme] = $theme;
            }
            return array_values($unique);
        }

        private function resolveApplyThemes(array $module, $themeName = '', $targetThemes = [])
        {
            $activeTheme = $this->sanitizeThemeValue($themeName);
            if ($activeTheme === '') {
                $activeTheme = $this->templateManager->getActiveThemeName();
            }

            $targets = $this->normalizeThemesInput($targetThemes);
            if (empty($targets)) {
                $targets = $this->normalizeThemesInput($module['targetThemes'] ?? []);
            }
            if (empty($targets) && $activeTheme !== '') {
                $targets = [$activeTheme];
            }

            $unique = [];
            foreach ($targets as $theme) {
                $unique[$theme] = $theme;
            }

            return [
                'activeTheme' => $activeTheme,
                'targets' => array_values($unique)
            ];
        }

        private function moduleTemplateTargets($relative, array $themes)
        {
            $short = preg_match('~^(Pages|Navigations)/~D', $relative);
            if (!$themes || (!$short && $this->templateManager->extractThemeFromRelative($relative) === null)) {
                return [$relative];
            }
            $paths = [];
            foreach ($themes as $theme) {
                $theme = $this->sanitizeThemeValue($theme);
                if ($theme !== '') {
                    $paths[] = $short
                        ? 'Views/Themes/' . $theme . '/' . $relative
                        : $this->buildThemeRelativePath($relative, $theme);
                }
            }
            return array_values(array_unique($paths));
        }

        private function buildThemeRelativePath($relativePath, $targetTheme)
        {
            return $this->templateManager->replaceThemeInRelative($relativePath, $targetTheme);
        }

        private function moduleDirectory($moduleId)
        {
            return $this->modulesRoot . '/' . $moduleId;
        }

        private function moduleMetaPath($moduleId)
        {
            return $this->moduleDirectory($moduleId) . '/module.json';
        }

        private function moduleApiDirectory($moduleId)
        {
            return $this->moduleDirectory($moduleId) . '/api';
        }

        private function normalizeModuleApiAction($action)
        {
            $action = strtolower(trim((string) $action));
            if ($action === '') {
                return '';
            }
            $action = str_replace('\\', '/', $action);
            $action = str_replace('/', '.', $action);
            $action = preg_replace('/[^a-z0-9\.\_\-]/', '', $action);
            $action = preg_replace('/\.{2,}/', '.', $action);
            $action = trim((string) $action, '.');
            return $action;
        }

        private function normalizeModuleApiMethods($methods)
        {
            if (is_string($methods)) {
                $methods = preg_split('/[,\s\|;]+/', $methods);
            }
            if (!is_array($methods)) {
                $methods = ['GET', 'POST'];
            }
            $allowed = ['GET' => true, 'POST' => true];
            $normalized = [];
            foreach ($methods as $method) {
                $method = strtoupper(trim((string) $method));
                if ($method === '' || !isset($allowed[$method])) {
                    continue;
                }
                $normalized[$method] = $method;
            }
            if (empty($normalized)) {
                $normalized['GET'] = 'GET';
                $normalized['POST'] = 'POST';
            }
            return array_values($normalized);
        }

        private function extractModuleApiRulesFromConfig($config, $action)
        {
            $action = $this->normalizeModuleApiAction($action);
            $default = [
                'public' => false,
                'methods' => ['GET', 'POST']
            ];
            if ($action === '' || !is_array($config)) {
                return $default;
            }

            if (isset($config['api_public']) && is_array($config['api_public'])) {
                foreach ($config['api_public'] as $publicAction) {
                    if ($this->normalizeModuleApiAction($publicAction) === $action) {
                        $default['public'] = true;
                        break;
                    }
                }
            }

            if (isset($config['api_methods']) && is_array($config['api_methods'])) {
                foreach ($config['api_methods'] as $ruleAction => $ruleMethods) {
                    if ($this->normalizeModuleApiAction($ruleAction) === $action) {
                        $default['methods'] = $this->normalizeModuleApiMethods($ruleMethods);
                        break;
                    }
                }
            }

            if (isset($config['api']) && is_array($config['api'])) {
                foreach ($config['api'] as $ruleAction => $rule) {
                    if ($this->normalizeModuleApiAction($ruleAction) !== $action) {
                        continue;
                    }
                    if (is_array($rule)) {
                        if (array_key_exists('public', $rule)) {
                            $default['public'] = !empty($rule['public']);
                        } elseif (array_key_exists('auth', $rule)) {
                            $default['public'] = !((bool) $rule['auth']);
                        }
                        if (isset($rule['methods'])) {
                            $default['methods'] = $this->normalizeModuleApiMethods($rule['methods']);
                        }
                    }
                    break;
                }
            }

            return $default;
        }

        private function detectUnsafeModuleApiUsage($code)
        {
            $code = (string) $code;
            require_once $this->root . '/Files/Src/MVC/Workspace/Security/ModuleUploadGuard.php';
            try {
                \Zonely\MVC\Workspace\Security\PathGuard::assertSafeUntrustedPhp($code);
            } catch (\Throwable $error) {
                return $error->getMessage();
            }
            return $this->templateManager->detectUnsafeTemplateUsage($code);
        }

        public function validateModuleApiScript($scriptPath)
        {
            $scriptPath = (string) $scriptPath;
            if ($scriptPath === '' || !is_file($scriptPath)) {
                return 'api-file-not-found';
            }
            $size = (int) @filesize($scriptPath);
            if ($size <= 0) {
                return 'api-file-empty';
            }
            if ($size > (256 * 1024)) {
                return 'api-file-too-large';
            }

            $content = @file_get_contents($scriptPath);
            if ($content === false) {
                return 'api-read-failed';
            }

            if (preg_match('/\x00/', $content)) {
                return 'api-binary-null-byte';
            }

            return $this->detectUnsafeModuleApiUsage($content);
        }

        private function hasAppliedTemplates($record)
        {
            return is_array($record) &&
                empty($record['errors']) &&
                !empty($record['templates']) &&
                is_array($record['templates']);
        }

        public function isModuleAppliedToDomain($moduleId, $domain)
        {
            $domain = $this->templateManager->sanitizeDomain($domain);
            if ($domain === '') {
                return false;
            }
            $module = $this->findLocalModuleByCloudOrId($moduleId);
            if (!$module || empty($module['id'])) {
                return false;
            }
            $state = $this->getDomainState($domain);
            return $this->hasAppliedTemplates($state['modules'][$module['id']] ?? null);
        }

        public function resolveModuleApi($moduleId, $action, $domain = '')
        {
            $module = $this->findLocalModuleByCloudOrId($moduleId);
            if (!$module || empty($module['id'])) {
                return null;
            }

            $action = $this->normalizeModuleApiAction($action);
            if ($action === '') {
                return null;
            }

            $api = isset($module['api']) && is_array($module['api']) ? $module['api'] : [];
            $actions = isset($api['actions']) && is_array($api['actions']) ? $api['actions'] : [];
            if (!isset($actions[$action]) || !is_array($actions[$action])) {
                return null;
            }

            $actionMeta = $actions[$action];
            $relativeScript = $this->normalizePath((string) ($actionMeta['path'] ?? ''));
            if ($relativeScript === '' || stripos($relativeScript, 'api/') !== 0) {
                return null;
            }

            $scriptPath = $this->moduleDirectory($module['id']) . '/' . str_replace('/', DIRECTORY_SEPARATOR, $relativeScript);
            if (!is_file($scriptPath)) {
                return null;
            }

            $domain = $this->templateManager->sanitizeDomain($domain);
            $applied = $domain !== '' ? $this->isModuleAppliedToDomain($module['id'], $domain) : false;

            return [
                'module' => $module,
                'moduleId' => $module['id'],
                'action' => $action,
                'script' => $scriptPath,
                'public' => !empty($actionMeta['public']),
                'methods' => $this->normalizeModuleApiMethods($actionMeta['methods'] ?? ['GET', 'POST']),
                'applied' => $applied,
                'domain' => $domain
            ];
        }

        private function readJsonFile($path, $default = [])
        {
            if (!is_file($path)) {
                return $default;
            }
            $raw = @file_get_contents($path);
            if ($raw === false || $raw === '') {
                return $default;
            }
            $decoded = json_decode($raw, true);
            return is_array($decoded) ? $decoded : $default;
        }

        private function writeJsonFile($path, array $payload)
        {
            $directory = dirname($path);
            $this->ensureDirectory($directory);
            $encoded = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            if ($encoded === false || @file_put_contents($path, $encoded, LOCK_EX) === false) {
                throw new \RuntimeException(_('Module metadata could not be saved.'));
            }
        }

        private function listModuleDirectories()
        {
            $result = [];
            if (!is_dir($this->modulesRoot)) {
                return $result;
            }
            foreach (scandir($this->modulesRoot) as $entry) {
                if ($entry === '.' || $entry === '..') {
                    continue;
                }
                $full = $this->modulesRoot . '/' . $entry;
                if (!is_dir($full)) {
                    continue;
                }
                if (!is_file($full . '/module.json')) {
                    continue;
                }
                $result[] = $entry;
            }
            sort($result);
            return $result;
        }

        private function getDomainStatePath($domain)
        {
            $domain = $this->templateManager->sanitizeDomain($domain);
            if ($domain === '') {
                return null;
            }
            return rtrim($this->templateManager->getTemplatesRoot(), '/\\') . '/' . $domain . '/.zonely-modules.json';
        }

        private function getDomainState($domain)
        {
            $statePath = $this->getDomainStatePath($domain);
            if (!$statePath) {
                return ['modules' => []];
            }
            $state = $this->readJsonFile($statePath, ['modules' => []]);
            if (!isset($state['modules']) || !is_array($state['modules'])) {
                $state['modules'] = [];
            }
            return $state;
        }

        private function saveDomainState($domain, array $state)
        {
            $statePath = $this->getDomainStatePath($domain);
            if (!$statePath) {
                return;
            }
            $directory = dirname($statePath);
            $this->ensureDirectory($directory);
            $this->writeJsonFile($statePath, $state);
        }

        public function getModule($moduleId)
        {
            $moduleId = $this->slugify($moduleId, '');
            if ($moduleId === '') {
                return null;
            }
            $metaPath = $this->moduleMetaPath($moduleId);
            if (!is_file($metaPath)) {
                return null;
            }
            $meta = $this->readJsonFile($metaPath, []);
            if (empty($meta)) {
                return null;
            }
            if (!isset($meta['id'])) {
                $meta['id'] = $moduleId;
            }
            return $meta;
        }

        public function listModules($domain = '')
        {
            $domain = $this->templateManager->sanitizeDomain($domain);
            $registered = null;
            $state = $domain !== '' ? $this->getDomainState($domain) : ['modules' => []];
            $stateModules = $state['modules'] ?? [];
            $items = [];

            foreach ($this->listModuleDirectories() as $moduleId) {
                $meta = $this->getModule($moduleId);
                if (!$meta) {
                    continue;
                }
                if (($meta['config']['public'] ?? null) === false) {
                    $owner = (string) ($meta['cloud']['domain'] ?? '');
                    if ($domain === '' || ($owner !== '' && strcasecmp($owner, $domain) !== 0)) {
                        continue;
                    }
                    if ($owner === '') {
                        if ($registered === null) {
                            $registered = [];
                            if (class_exists(\Zonely\MVC\Workspace\Services\ModuleService::class)) {
                                $registered = \Zonely\MVC\Workspace\Services\ModuleService::registeredPrivatePackages($domain);
                            }
                        }
                        if (!isset($registered[$moduleId])) {
                            continue;
                        }
                    }
                }
                $meta = $this->decorateModuleIntegrationMeta($meta);

                $appliedMeta = isset($stateModules[$moduleId]) && is_array($stateModules[$moduleId]) ? $stateModules[$moduleId] : null;
                $meta['applied'] = $this->hasAppliedTemplates($appliedMeta);
                $meta['appliedAt'] = $appliedMeta['appliedAt'] ?? null;
                $meta['appliedVersion'] = $appliedMeta['version'] ?? null;
                $meta['appliedTemplates'] = $appliedMeta['templates'] ?? [];
                $meta['appliedTheme'] = $appliedMeta['theme'] ?? null;
                $meta['targetThemes'] = $this->normalizeThemesInput($appliedMeta['targetThemes'] ?? ($meta['targetThemes'] ?? []));
                $meta['domain'] = $domain;
                $meta['localInstalled'] = true;
                $meta['cloudMissing'] = true;
                $items[] = $meta;
            }

            usort($items, function ($a, $b) {
                return strcmp((string) ($a['name'] ?? $a['id']), (string) ($b['name'] ?? $b['id']));
            });

            return [
                'modules' => $items,
                'meta' => [
                    'total' => count($items),
                    'domain' => $domain
                ]
            ];
        }

        private function pickMessage(array $payload, $default)
        {
            if (isset($payload['message']) && trim((string) $payload['message']) !== '') {
                return (string) $payload['message'];
            }
            if (isset($payload['error']) && trim((string) $payload['error']) !== '') {
                return (string) $payload['error'];
            }
            return (string) $default;
        }

        private function findLocalModuleByCloudOrId($moduleId)
        {
            $needle = $this->slugify($moduleId, '');
            if ($needle === '') {
                return null;
            }
            $direct = $this->getModule($needle);
            if ($direct) {
                return $direct;
            }
            foreach ($this->listModuleDirectories() as $localId) {
                $meta = $this->getModule($localId);
                if (!$meta) {
                    continue;
                }
                $cloudId = '';
                if (isset($meta['cloud']) && is_array($meta['cloud'])) {
                    $cloudId = $this->slugify($meta['cloud']['id'] ?? '', '');
                }
                if ($cloudId !== '' && $cloudId === $needle) {
                    return $meta;
                }
            }
            return null;
        }

        private function normalizeVersionForCompare($version)
        {
            $value = trim((string) $version);
            if ($value === '') {
                return '';
            }
            if (preg_match('/^v(.+)$/i', $value, $match)) {
                $value = trim((string) $match[1]);
            }
            return $value;
        }

        private function compareModuleVersions($leftVersion, $rightVersion)
        {
            $left = $this->normalizeVersionForCompare($leftVersion);
            $right = $this->normalizeVersionForCompare($rightVersion);
            if ($left === '' && $right === '') {
                return 0;
            }
            if ($left === '') {
                return -1;
            }
            if ($right === '') {
                return 1;
            }
            if ($left === $right) {
                return 0;
            }
            $cmp = @version_compare($left, $right);
            if ($cmp > 0) {
                return 1;
            }
            if ($cmp < 0) {
                return -1;
            }
            $fallback = strnatcasecmp($left, $right);
            if ($fallback > 0) {
                return 1;
            }
            if ($fallback < 0) {
                return -1;
            }
            return 0;
        }

        private function resolveModuleVersionState($localVersion, $cloudVersion)
        {
            $local = $this->normalizeVersionForCompare($localVersion);
            $cloud = $this->normalizeVersionForCompare($cloudVersion);
            if ($local === '' && $cloud === '') {
                return 'unknown';
            }
            if ($cloud === '' && $local !== '') {
                return 'local-only';
            }
            if ($local === '' && $cloud !== '') {
                return 'not-installed';
            }
            $cmp = $this->compareModuleVersions($cloud, $local);
            if ($cmp > 0) {
                return 'update-available';
            }
            if ($cmp < 0) {
                return 'local-newer';
            }
            return 'up-to-date';
        }

        private function findCloudModuleRow($moduleId, $domain = '')
        {
            $needle = $this->slugify($moduleId, '');
            if ($needle === '') {
                return null;
            }
            $listed = $this->listCloudModules($domain);
            $rows = isset($listed['modules']) && is_array($listed['modules']) ? $listed['modules'] : [];
            foreach ($rows as $row) {
                if (!is_array($row)) {
                    continue;
                }
                $id = $this->slugify($row['id'] ?? '', '');
                $localId = $this->slugify($row['localId'] ?? '', '');
                if ($id === $needle || ($localId !== '' && $localId === $needle)) {
                    return $row;
                }
            }
            return null;
        }

        public function listCloudModules($domain = '')
        {
            $domain = $this->templateManager->sanitizeDomain($domain);
            $local = $this->listModules($domain);
            $localMap = [];
            foreach ($local['modules'] as $item) {
                $id = $this->slugify($item['id'] ?? '', '');
                if ($id === '') {
                    continue;
                }
                $localMap[$id] = $item;
                if (isset($item['cloud']) && is_array($item['cloud'])) {
                    $cloudId = $this->slugify($item['cloud']['id'] ?? '', '');
                    if ($cloudId !== '') {
                        $localMap[$cloudId] = $item;
                    }
                }
            }

            $gateway = $this->getCloudGateway();
            if (!$gateway) {
                return [
                    'modules' => $local['modules'],
                    'meta' => [
                        'domain' => $domain,
                        'total' => count($local['modules']),
                        'source' => 'local',
                        'cloudAvailable' => false
                    ]
                ];
            }

            $host = $_SERVER['HTTP_HOST'] ?? '';
            $cloudResponse = $gateway->listModules($domain, $host);
            $status = strtolower((string) ($cloudResponse['status'] ?? 'error'));
            if ($status !== 'success') {
                return [
                    'modules' => $local['modules'],
                    'meta' => [
                        'domain' => $domain,
                        'total' => count($local['modules']),
                        'source' => 'fallback-local',
                        'cloudAvailable' => false,
                        'message' => $this->pickMessage($cloudResponse, _('Cloud module list could not be loaded.'))
                    ]
                ];
            }

            $cloudModules = isset($cloudResponse['modules']) && is_array($cloudResponse['modules']) ? $cloudResponse['modules'] : [];
            $merged = [];
            $seen = [];

            foreach ($cloudModules as $cloudItem) {
                if (!is_array($cloudItem)) {
                    continue;
                }
                $cloudIdRaw = $cloudItem['id'] ?? ($cloudItem['module_id'] ?? '');
                $cloudId = $this->slugify($cloudIdRaw, '');
                if ($cloudId === '') {
                    continue;
                }
                $seen[$cloudId] = true;
                $localItem = $localMap[$cloudId] ?? null;
                $localVersion = $localItem['version'] ?? '';
                $cloudVersion = $cloudItem['version'] ?? ($localVersion ?? '');
                $versionState = $this->resolveModuleVersionState($localVersion, $cloudVersion);
                $updateAvailable = $localItem !== null && (
                    $versionState === 'update-available' ||
                    ($versionState === 'not-installed' && $cloudVersion !== '')
                );
                $templateRows = isset($cloudItem['templates']) && is_array($cloudItem['templates']) ? $cloudItem['templates'] : ($localItem['templates'] ?? []);
                $integrationFallback = null;
                if (isset($cloudItem['integration']) && is_array($cloudItem['integration'])) {
                    $integrationFallback = $cloudItem['integration'];
                } elseif ($localItem !== null && isset($localItem['integration']) && is_array($localItem['integration'])) {
                    $integrationFallback = $localItem['integration'];
                }
                $integration = $this->resolveModuleIntegration($templateRows, $integrationFallback);

                $merged[] = [
                    'id' => $cloudId,
                    'name' => $cloudItem['name'] ?? ($localItem['name'] ?? $cloudId),
                    'version' => $cloudVersion,
                    'localVersion' => $localVersion,
                    'cloudVersion' => $cloudVersion,
                    'versionState' => $versionState,
                    'updateAvailable' => $updateAvailable,
                    'author' => $cloudItem['author'] ?? ($cloudItem['maker'] ?? ($localItem['author'] ?? '')),
                    'maker' => $cloudItem['maker'] ?? ($cloudItem['author'] ?? ($localItem['maker'] ?? '')),
                    'description' => $cloudItem['description'] ?? ($localItem['description'] ?? ''),
                    'visibility' => strtolower((string) ($cloudItem['visibility'] ?? 'hidden')),
                    'published' => !empty($cloudItem['published']),
                    'templateCount' => (int) ($cloudItem['templateCount'] ?? $cloudItem['template_count'] ?? ($localItem['templateCount'] ?? 0)),
                    'templates' => $templateRows,
                    'targetThemes' => $this->normalizeThemesInput($cloudItem['targetThemes'] ?? ($cloudItem['target_themes'] ?? ($localItem['targetThemes'] ?? []))),
                    'integration' => $integration,
                    'supportsSite' => !empty($integration['supportsSite']),
                    'supportsAdmin' => !empty($integration['supportsAdmin']),
                    'cloud' => $cloudItem,
                    'domain' => $domain,
                    'localInstalled' => $localItem !== null,
                    'applied' => !empty($localItem['applied']),
                    'appliedAt' => $localItem['appliedAt'] ?? null,
                    'localId' => $localItem['id'] ?? null
                ];
            }

            foreach ($local['modules'] as $localItem) {
                $localId = $this->slugify($localItem['id'] ?? '', '');
                if ($localId === '' || isset($seen[$localId])) {
                    continue;
                }
                $localVersion = $localItem['version'] ?? '';
                $versionState = $this->resolveModuleVersionState($localVersion, '');
                $templateRows = isset($localItem['templates']) && is_array($localItem['templates']) ? $localItem['templates'] : [];
                $integration = $this->resolveModuleIntegration($templateRows, $localItem['integration'] ?? null);
                $merged[] = [
                    'id' => $localId,
                    'name' => $localItem['name'] ?? $localId,
                    'version' => $localVersion,
                    'localVersion' => $localVersion,
                    'cloudVersion' => '',
                    'versionState' => $versionState,
                    'updateAvailable' => false,
                    'author' => $localItem['author'] ?? '',
                    'maker' => $localItem['maker'] ?? ($localItem['author'] ?? ''),
                    'description' => $localItem['description'] ?? '',
                    'visibility' => strtolower((string) ($localItem['visibility'] ?? 'hidden')),
                    'published' => !empty($localItem['published']),
                    'templateCount' => (int) ($localItem['templateCount'] ?? 0),
                    'templates' => $templateRows,
                    'targetThemes' => $this->normalizeThemesInput($localItem['targetThemes'] ?? []),
                    'integration' => $integration,
                    'supportsSite' => !empty($integration['supportsSite']),
                    'supportsAdmin' => !empty($integration['supportsAdmin']),
                    'cloud' => null,
                    'domain' => $domain,
                    'localInstalled' => true,
                    'applied' => !empty($localItem['applied']),
                    'appliedAt' => $localItem['appliedAt'] ?? null,
                    'localId' => $localItem['id'] ?? $localId,
                    'cloudMissing' => true
                ];
            }

            usort($merged, function ($a, $b) {
                return strcmp((string) ($a['name'] ?? $a['id']), (string) ($b['name'] ?? $b['id']));
            });

            return [
                'modules' => $merged,
                'meta' => [
                    'domain' => $domain,
                    'total' => count($merged),
                    'source' => 'cloud',
                    'cloudAvailable' => true
                ]
            ];
        }

        public function getModulesHealthReport($domain = '')
        {
            $domain = $this->templateManager->sanitizeDomain($domain);
            $listed = $this->listCloudModules($domain);
            $rows = isset($listed['modules']) && is_array($listed['modules']) ? $listed['modules'] : [];
            $checkedAt = date('c');

            $healthRows = [];
            $indexById = [];
            $pathOwners = [];

            foreach ($rows as $row) {
                if (!is_array($row)) {
                    continue;
                }

                $moduleId = $this->slugify($row['id'] ?? '', '');
                if ($moduleId === '') {
                    continue;
                }

                $localId = $this->slugify($row['localId'] ?? '', '');
                $localMeta = null;
                if ($localId !== '') {
                    $localMeta = $this->getModule($localId);
                }
                if (!$localMeta) {
                    $localMeta = $this->findLocalModuleByCloudOrId($moduleId);
                }
                if (!$localMeta) {
                    continue;
                }
                if ($localMeta && empty($localId)) {
                    $localId = (string) ($localMeta['id'] ?? '');
                }
                $effectiveId = $this->slugify($localId !== '' ? $localId : $moduleId, $moduleId);

                $templates = isset($row['templates']) && is_array($row['templates']) ? $row['templates'] : [];
                if (empty($templates) && $localMeta && isset($localMeta['templates']) && is_array($localMeta['templates'])) {
                    $templates = $localMeta['templates'];
                }

                $entry = [
                    'id' => $effectiveId,
                    'localId' => $localId,
                    'name' => (string) ($localMeta['name'] ?? ($row['name'] ?? $effectiveId)),
                    'version' => (string) ($localMeta['version'] ?? ($row['localVersion'] ?? $row['version'] ?? '')),
                    'visibility' => strtolower((string) ($localMeta['visibility'] ?? ($row['visibility'] ?? 'hidden'))),
                    'source' => !empty($row['cloudMissing']) ? 'local' : 'cloud',
                    'applied' => !empty($row['applied']),
                    'versionState' => (string) ($row['versionState'] ?? ''),
                    'templateCount' => (int) (is_array($templates) ? count($templates) : 0),
                    'unexpectedCount' => 0,
                    'conflictCount' => 0,
                    'apiRiskCount' => 0,
                    'warningCount' => 0,
                    'criticalCount' => 0,
                    'notes' => [],
                    'severity' => 'ok',
                    'checkedAt' => $checkedAt
                ];

                if (!empty($row['updateAvailable'])) {
                    $entry['warningCount']++;
                    $entry['notes'][] = \mvc_i18n_label('ui_48448008350de9a6');
                }
                if (!empty($row['cloudMissing'])) {
                    $entry['warningCount']++;
                    $entry['notes'][] = \mvc_i18n_label('ui_0b5cdac0a6d7a37c');
                }
                if ($entry['templateCount'] <= 0) {
                    $entry['warningCount']++;
                    $entry['notes'][] = \mvc_i18n_label('ui_bf6d43e511030b26');
                }

                $themePlan = $this->resolveApplyThemes($localMeta, $row['appliedTheme'] ?? '', $row['targetThemes'] ?? []);
                $moduleUniquePaths = [];
                foreach ($templates as $templateItem) {
                    $rawPath = '';
                    if (is_array($templateItem)) {
                        $rawPath = (string) ($templateItem['path'] ?? ($templateItem['relative'] ?? ''));
                    } elseif (is_string($templateItem)) {
                        $rawPath = $templateItem;
                    }
                    $path = $this->normalizeModuleTemplatePath($rawPath);
                    if ($path === '') {
                        $entry['unexpectedCount']++;
                        $entry['warningCount']++;
                        $entry['notes'][] = \mvc_i18n_label('ui_f8c3e0daeba8abeb') . $rawPath;
                        continue;
                    }
                    if ($this->hasPhpExtension($path)) {
                        $entry['unexpectedCount']++;
                        $entry['criticalCount']++;
                        $entry['notes'][] = \mvc_i18n_label('ui_9d2f98c4687b1d4d') . $path;
                    }
                    foreach ($this->moduleTemplateTargets($path, $themePlan['targets']) as $path) {
                        $baseInfo = $this->templateManager->resolveBase($path);
                        if (!$baseInfo) {
                            $entry['unexpectedCount']++;
                            $entry['warningCount']++;
                            $entry['notes'][] = \mvc_i18n_label('ui_aadd9268e1eeff5b') . $path;
                        }

                        $pathKey = strtolower((string) ($baseInfo['relative'] ?? $path));
                        if (!isset($moduleUniquePaths[$pathKey])) {
                            $moduleUniquePaths[$pathKey] = true;
                            if (!isset($pathOwners[$pathKey])) {
                                $pathOwners[$pathKey] = [];
                            }
                            $pathOwners[$pathKey][$effectiveId] = true;
                        }
                    }
                }

                $apiActions = [];
                if ($localMeta && isset($localMeta['api']) && is_array($localMeta['api']) && isset($localMeta['api']['actions']) && is_array($localMeta['api']['actions'])) {
                    $apiActions = $localMeta['api']['actions'];
                }
                if (!empty($apiActions)) {
                    foreach ($apiActions as $actionName => $actionMeta) {
                        if (!is_array($actionMeta)) {
                            $entry['apiRiskCount']++;
                            $entry['criticalCount']++;
                            $entry['notes'][] = \mvc_i18n_label('ui_cbe901966566a309') . (string) $actionName;
                            continue;
                        }
                        $relativeScript = $this->normalizePath((string) ($actionMeta['path'] ?? ''));
                        if ($relativeScript === '' || stripos($relativeScript, 'api/') !== 0) {
                            $entry['apiRiskCount']++;
                            $entry['criticalCount']++;
                            $entry['notes'][] = \mvc_i18n_label('ui_071196b8855c50fa') . (string) $actionName;
                            continue;
                        }

                        $metaModuleId = $this->slugify($localMeta['id'] ?? $localId, '');
                        if ($metaModuleId === '') {
                            $metaModuleId = $moduleId;
                        }
                        $scriptPath = $this->moduleDirectory($metaModuleId) . '/' . str_replace('/', DIRECTORY_SEPARATOR, $relativeScript);
                        $risk = $this->validateModuleApiScript($scriptPath);
                        if ($risk !== null) {
                            $entry['apiRiskCount']++;
                            $entry['criticalCount']++;
                            $entry['notes'][] = 'API riski (' . (string) $actionName . '): ' . (string) $risk;
                        }
                    }
                }

                $indexById[$effectiveId] = count($healthRows);
                $healthRows[] = $entry;
            }

            foreach ($pathOwners as $pathKey => $owners) {
                $ownerIds = array_keys((array) $owners);
                if (count($ownerIds) < 2) {
                    continue;
                }
                $ownerCount = count($ownerIds);
                foreach ($ownerIds as $ownerId) {
                    if (!isset($indexById[$ownerId])) {
                        continue;
                    }
                    $rowIndex = $indexById[$ownerId];
                    $healthRows[$rowIndex]['conflictCount']++;
                    $healthRows[$rowIndex]['warningCount']++;
                    $healthRows[$rowIndex]['notes'][] = \mvc_i18n_label('ui_52f694856ac19522') . $pathKey . ' (' . $ownerCount . \mvc_i18n_label('ui_32a496195df31e75');
                }
            }

            $summary = [
                'totalModules' => 0,
                'okCount' => 0,
                'warningCount' => 0,
                'criticalCount' => 0,
                'appliedCount' => 0,
                'unexpectedTotal' => 0,
                'conflictTotal' => 0,
                'apiRiskTotal' => 0,
                'checkedAt' => $checkedAt
            ];

            foreach ($healthRows as $index => $entry) {
                $notes = isset($entry['notes']) && is_array($entry['notes']) ? $entry['notes'] : [];
                $notes = array_values(array_unique(array_filter(array_map(function ($item) {
                    return trim((string) $item);
                }, $notes))));
                if (count($notes) > 10) {
                    $notes = array_slice($notes, 0, 10);
                    $notes[] = '...';
                }
                $healthRows[$index]['notes'] = $notes;

                if ((int) $entry['criticalCount'] > 0) {
                    $healthRows[$index]['severity'] = 'critical';
                    $summary['criticalCount']++;
                } elseif ((int) $entry['warningCount'] > 0) {
                    $healthRows[$index]['severity'] = 'warning';
                    $summary['warningCount']++;
                } else {
                    $healthRows[$index]['severity'] = 'ok';
                    $summary['okCount']++;
                }

                if (!empty($entry['applied'])) {
                    $summary['appliedCount']++;
                }
                $summary['unexpectedTotal'] += (int) ($entry['unexpectedCount'] ?? 0);
                $summary['conflictTotal'] += (int) ($entry['conflictCount'] ?? 0);
                $summary['apiRiskTotal'] += (int) ($entry['apiRiskCount'] ?? 0);
            }

            $summary['totalModules'] = count($healthRows);

            return [
                'modules' => $healthRows,
                'summary' => $summary,
                'meta' => [
                    'domain' => $domain,
                    'source' => $listed['meta']['source'] ?? 'unknown',
                    'cloudAvailable' => !empty($listed['meta']['cloudAvailable'])
                ]
            ];
        }

        public function updateModuleFromCloudAndApply($moduleId, $domain, $uploadedBy = null, $themeName = '', $targetThemes = [], $force = false)
        {
            $domain = $this->templateManager->sanitizeDomain($domain);
            if ($domain === '') {
                throw new \InvalidArgumentException(_('Domain is required.'));
            }

            $row = $this->findCloudModuleRow($moduleId, $domain);
            if (!$row) {
                throw new \InvalidArgumentException(_('Module not found.'));
            }
            if (!empty($row['cloudMissing']) || empty($row['cloud'])) {
                throw new \RuntimeException(_('Cloud version of this module could not be found.'));
            }
            if (empty($row['localInstalled'])) {
                throw new \RuntimeException(_('Module is not installed locally.'));
            }

            $updateAvailable = !empty($row['updateAvailable']);
            $currentVersion = (string) ($row['localVersion'] ?? '');
            $latestVersion = (string) ($row['cloudVersion'] ?? '');
            if (!$force && !$updateAvailable) {
                return [
                    'status' => 'up_to_date',
                    'module' => $this->findLocalModuleByCloudOrId($moduleId),
                    'currentVersion' => $currentVersion,
                    'latestVersion' => $latestVersion
                ];
            }

            $cloudId = $this->slugify(($row['cloud']['id'] ?? '') ?: ($row['id'] ?? ''), '');
            if ($cloudId === '') {
                $cloudId = $this->slugify($moduleId, '');
            }
            if ($cloudId === '') {
                throw new \RuntimeException(_('Cloud module id could not be resolved.'));
            }

            $updated = $this->pullModuleFromCloudAndApply($cloudId, $domain, $uploadedBy, $themeName, $targetThemes);
            $module = $updated['module'] ?? null;
            $apply = $updated['apply'] ?? null;

            return [
                'status' => 'success',
                'module' => $module,
                'apply' => $apply,
                'previousVersion' => $currentVersion,
                'latestVersion' => (string) ($module['version'] ?? $latestVersion)
            ];
        }

        private function findFirstEntryByName(\ZipArchive $zip, array $candidates)
        {
            $count = $zip->numFiles;
            for ($i = 0; $i < $count; $i++) {
                $stat = $zip->statIndex($i);
                if (!$stat || !isset($stat['name'])) {
                    continue;
                }
                $name = $this->normalizePath($stat['name']);
                if ($name === '' || substr($name, -1) === '/') {
                    continue;
                }
                foreach ($candidates as $candidate) {
                    if (strcasecmp($name, $candidate) === 0) {
                        return $name;
                    }
                }
            }
            return null;
        }

        private function findEntryByExactName(\ZipArchive $zip, $entryName)
        {
            $wanted = $this->normalizePath($entryName);
            if ($wanted === '') {
                return null;
            }
            $count = $zip->numFiles;
            for ($i = 0; $i < $count; $i++) {
                $stat = $zip->statIndex($i);
                if (!$stat || !isset($stat['name'])) {
                    continue;
                }
                $name = $this->normalizePath($stat['name']);
                if ($name === '') {
                    continue;
                }
                if (strcasecmp($name, $wanted) === 0) {
                    return $name;
                }
            }
            return null;
        }

        private function readConfigFromZip(\ZipArchive $zip, &$entryName = null)
        {
            $entryName = $this->findFirstEntryByName($zip, [
                'config.json',
                'module.json',
                'manifest.json',
                'manifest/config.json'
            ]);
            if (!$entryName) {
                return null;
            }
            $raw = $zip->getFromName($entryName);
            if ($raw === false || trim($raw) === '') {
                return null;
            }
            $decoded = json_decode($raw, true);
            return is_array($decoded) ? $decoded : null;
        }

        public function installFromZip($zipPath, $uploadedBy = null)
        {
            require_once $this->root . '/Files/Src/MVC/Workspace/Security/ModuleUploadGuard.php';
            \Zonely\MVC\Workspace\Security\ModuleUploadGuard::inspect($zipPath);
            if (!is_file($zipPath)) {
                throw new \InvalidArgumentException(_('Module ZIP not found.'));
            }
            if ((int) @filesize($zipPath) > 30 * 1024 * 1024) {
                throw new \InvalidArgumentException(_('Module ZIP cannot exceed 30 MB.'));
            }

            if (!class_exists('ZipArchive')) {
                throw new \RuntimeException(_('ZIP support is not available on server.'));
            }

            $zip = new \ZipArchive();
            if ($zip->open($zipPath) !== true) {
                throw new \RuntimeException(_('Module ZIP could not be opened.'));
            }

            $configEntry = null;
            $config = $this->readConfigFromZip($zip, $configEntry);
            if (!$config) {
                $zip->close();
                throw new \InvalidArgumentException(_('Module config.json is required.'));
            }

            if (array_key_exists('moduleTables', $config)) {
                require_once $this->root . '/Files/Src/MVC/Workspace/Security/ModuleTables.php';
                \Zonely\MVC\Workspace\Security\ModuleTables::validate($config);
            }
            $moduleName = trim((string) ($config['name'] ?? ''));
            $moduleId = $this->slugify($config['id'] ?? $moduleName, 'module-' . date('YmdHis'));
            $version = trim((string) ($config['version'] ?? ''));
            $author = trim((string) ($config['author'] ?? ($config['maker'] ?? '')));
            $description = trim((string) ($config['description'] ?? ''));
            $existingModule = $this->getModule($moduleId);
            $isUpdate = is_array($existingModule) && !empty($existingModule);
            if ($isUpdate) {
                if ($author === '') {
                    $author = trim((string) ($existingModule['author'] ?? ($existingModule['maker'] ?? '')));
                }
                if ($description === '') {
                    $description = trim((string) ($existingModule['description'] ?? ''));
                }
                if ($version === '') {
                    $version = trim((string) ($existingModule['version'] ?? '1.0.0'));
                }
            }
            $imageEntry = $this->normalizePath((string) ($config['image'] ?? ''));
            $entryFile = $this->normalizePath((string) ($config['entry'] ?? ($config['main'] ?? '')));
            $targetThemes = $this->extractThemeTargetsFromConfig($config);

            $moduleDir = $this->moduleDirectory($moduleId);
            $templatesDir = $moduleDir . '/templates';
            $moduleApiDir = $moduleDir . '/api';
            $this->ensureDirectory($templatesDir);
            $this->ensureDirectory($moduleApiDir);
            $this->ensureDirectoryProtection($moduleDir);
            $this->ensureDirectoryProtection($moduleApiDir);

            $maxEntries = 2000;
            if ($zip->numFiles > $maxEntries) {
                $zip->close();
                throw new \RuntimeException(_('Module ZIP contains too many files.'));
            }

            $totalSize = 0;
            $maxTotalSize = 25 * 1024 * 1024;
            $acceptedRoots = [
                'templates/' => 'auto',
                'converted/' => 'auto',
                'template_changes/' => 'auto',
                'admin_templates/' => 'admin',
                'admin/' => 'admin'
            ];
            $acceptedApiRoots = [
                'api/',
                'module_api/',
                'apis/'
            ];
            $allowedModuleZipHint = 'config.json/module.json/manifest.json, templates/, converted/, template_changes/, admin_templates/, admin/, api/, module_api/, apis/';
            $templates = [];
            $apiScripts = [];
            $previewFilename = null;
            $maxApiScripts = 40;
            $maxApiScriptSize = 256 * 1024;

            for ($i = 0; $i < $zip->numFiles; $i++) {
                $stat = $zip->statIndex($i);
                if (!$stat || !isset($stat['name'])) {
                    continue;
                }

                $entryNameRaw = $stat['name'];
                $entryName = $this->normalizePath($entryNameRaw);
                if ($entryName === '' || substr($entryNameRaw, -1) === '/') {
                    continue;
                }
                if (stripos($entryName, '__MACOSX/') === 0) {
                    continue;
                }
                if ($configEntry !== null && strcasecmp($entryName, (string) $configEntry) === 0) {
                    continue;
                }

                $entrySize = isset($stat['size']) ? (int) $stat['size'] : 0;
                $totalSize += $entrySize;
                if ($totalSize > $maxTotalSize) {
                    $zip->close();
                    throw new \RuntimeException(_('Module ZIP size limit exceeded.'));
                }

                $relativeTemplatePath = null;
                $forceAdminTemplate = false;
                foreach ($acceptedRoots as $rootPrefix => $rootScope) {
                    if (stripos($entryName, $rootPrefix) === 0) {
                        $relativeTemplatePath = $this->normalizePath(substr($entryName, strlen($rootPrefix)));
                        $forceAdminTemplate = ($rootScope === 'admin');
                        break;
                    }
                }

                if ($relativeTemplatePath !== null && $relativeTemplatePath !== '') {
                    $relativeTemplatePath = $this->normalizeModuleTemplatePath($relativeTemplatePath, $forceAdminTemplate);
                    if ($relativeTemplatePath === '') {
                        continue;
                    }
                    if ($this->hasPhpExtension($relativeTemplatePath)) {
                        $zip->close();
                        throw new \InvalidArgumentException(sprintf(_('Template files in module ZIP cannot use .php extension: %s'), $relativeTemplatePath));
                    }
                    $content = $zip->getFromIndex($i);
                    if ($content === false) {
                        continue;
                    }
                    $rawContent = $this->templateManager->convertFromDisplay((string) $content);
                    $blocked = $this->templateManager->detectDisallowedUsage($rawContent);
                    if ($blocked === null && method_exists($this->templateManager, 'detectUnsafeTemplateUsage')) {
                        $blocked = $this->templateManager->detectUnsafeTemplateUsage($rawContent);
                    }
                    if ($blocked !== null) {
                        $blockedLabel = $this->formatUnsafeUsageReason($blocked);
                        if ($blockedLabel === '') {
                            $blockedLabel = $blocked;
                        }
                        if ($blockedLabel === '') {
                            $blockedLabel = $blocked;
                        }
                        $zip->close();
                        throw new \InvalidArgumentException(sprintf(_('Unsafe module template detected (%s): %s'), $relativeTemplatePath, $blocked));
                    }
                    $targetPath = $templatesDir . '/' . str_replace('/', DIRECTORY_SEPARATOR, $relativeTemplatePath);
                    $this->ensureDirectory(dirname($targetPath));
                    @file_put_contents($targetPath, $content, LOCK_EX);
                    $templates[] = [
                        'path' => $relativeTemplatePath,
                        'scope' => $this->classifyModuleTemplateScope($relativeTemplatePath),
                        'source' => $entryName,
                        'size' => strlen($content),
                        'sha1' => sha1($content)
                    ];
                    continue;
                }

                $relativeApiPath = null;
                foreach ($acceptedApiRoots as $apiRootPrefix) {
                    if (stripos($entryName, $apiRootPrefix) === 0) {
                        $relativeApiPath = $this->normalizePath(substr($entryName, strlen($apiRootPrefix)));
                        break;
                    }
                }
                if ($relativeApiPath !== null && $relativeApiPath !== '') {
                    if (!$this->hasPhpExtension($relativeApiPath)) {
                        continue;
                    }
                    if (count($apiScripts) >= $maxApiScripts) {
                        $zip->close();
                        throw new \InvalidArgumentException(_('Module API file count limit exceeded.'));
                    }
                    if ($entrySize > $maxApiScriptSize) {
                        $zip->close();
                        throw new \InvalidArgumentException(sprintf(_('Module API file is too large: %s'), $entryName));
                    }
                    $apiAction = $this->normalizeModuleApiAction(substr($relativeApiPath, 0, -4));
                    if ($apiAction === '') {
                        $zip->close();
                        throw new \InvalidArgumentException(sprintf(_('Module API action is invalid: %s'), $entryName));
                    }
                    if (isset($apiScripts[$apiAction])) {
                        $zip->close();
                        throw new \InvalidArgumentException(sprintf(_('Duplicate module API action: %s'), $apiAction));
                    }
                    $content = $zip->getFromIndex($i);
                    if ($content === false) {
                        continue;
                    }
                    $apiBlocked = $this->detectUnsafeModuleApiUsage((string) $content);
                    if ($apiBlocked !== null) {
                        $zip->close();
                        throw new \InvalidArgumentException(sprintf(_('Unsafe module API detected (%s): %s'), $entryName, $apiBlocked));
                    }
                    $apiTargetRelative = 'api/' . $relativeApiPath;
                    $apiTargetPath = $moduleDir . '/' . str_replace('/', DIRECTORY_SEPARATOR, $apiTargetRelative);
                    $this->ensureDirectory(dirname($apiTargetPath));
                    @file_put_contents($apiTargetPath, $content, LOCK_EX);

                    $apiRules = $this->extractModuleApiRulesFromConfig($config, $apiAction);
                    $apiScripts[$apiAction] = [
                        'path' => $apiTargetRelative,
                        'public' => !empty($apiRules['public']),
                        'methods' => $this->normalizeModuleApiMethods($apiRules['methods'] ?? ['GET', 'POST']),
                        'source' => $entryName,
                        'size' => strlen($content),
                        'sha1' => sha1($content)
                    ];
                    continue;
                }

                if ($imageEntry !== '' && strcasecmp($entryName, $imageEntry) === 0) {
                    $content = $zip->getFromIndex($i);
                    if ($content !== false) {
                        $ext = strtolower((string) pathinfo($imageEntry, PATHINFO_EXTENSION));
                        $allowedPreviewExtensions = ['png', 'jpg', 'jpeg', 'webp', 'gif', 'avif'];
                        if (!in_array($ext, $allowedPreviewExtensions, true)) {
                            $zip->close();
                            throw new \InvalidArgumentException(sprintf(_('Unsupported module preview file type: %s'), $entryName));
                        }
                        $previewFilename = 'preview.' . $ext;
                        @file_put_contents($moduleDir . '/' . $previewFilename, $content, LOCK_EX);
                    }
                    continue;
                }

                if ($entryFile !== '' && strcasecmp($entryName, $entryFile) === 0) {
                    $content = $zip->getFromIndex($i);
                    if ($content !== false) {
                        $entryBlocked = $this->templateManager->detectDisallowedUsage((string) $content);
                        if ($entryBlocked === null && method_exists($this->templateManager, 'detectUnsafeTemplateUsage')) {
                            $entryBlocked = $this->templateManager->detectUnsafeTemplateUsage((string) $content);
                        }
                        if ($entryBlocked !== null) {
                            $zip->close();
                            throw new \InvalidArgumentException(sprintf(_('Unsafe module entry detected (%s): %s'), $entryName, $entryBlocked));
                        }
                        @file_put_contents($moduleDir . '/entry.php', $content, LOCK_EX);
                    }
                    continue;
                }

                $zip->close();
                throw new \InvalidArgumentException(sprintf(
                    _('Unsupported file in module ZIP: %s. Allowed only: %s'),
                    $entryName,
                    $allowedModuleZipHint
                ));
            }

            $zip->close();

            if (empty($templates)) {
                throw new \InvalidArgumentException(_('Module ZIP must contain at least one template change file.'));
            }
            if (!empty($apiScripts)) {
                ksort($apiScripts, SORT_NATURAL | SORT_FLAG_CASE);
                $this->ensureDirectory($moduleApiDir);
            }
            $integration = $this->resolveModuleIntegration($templates, $config['integration'] ?? null);

            @copy($zipPath, $moduleDir . '/source.zip');

            $meta = [
                'id' => $moduleId,
                'name' => $moduleName !== '' ? $moduleName : $moduleId,
                'version' => $version !== '' ? $version : '1.0.0',
                'author' => $author,
                'maker' => $author,
                'description' => $description,
                'image' => $imageEntry !== '' ? $imageEntry : null,
                'preview' => $previewFilename,
                'config' => $config,
                'configEntry' => $configEntry,
                'templateCount' => count($templates),
                'templates' => $templates,
                'integration' => $integration,
                'supportsSite' => !empty($integration['supportsSite']),
                'supportsAdmin' => !empty($integration['supportsAdmin']),
                'targetThemes' => $targetThemes,
                'entry' => is_file($moduleDir . '/entry.php') ? 'entry.php' : null,
                'apiCount' => count($apiScripts),
                'api' => [
                    'enabled' => !empty($apiScripts),
                    'actions' => $apiScripts
                ],
                'operation' => $isUpdate ? 'updated' : 'installed',
                'previousVersion' => $isUpdate ? (string) ($existingModule['version'] ?? '') : null,
                'installedAt' => $isUpdate ? (string) ($existingModule['installedAt'] ?? date('c')) : date('c'),
                'updatedAt' => date('c'),
                'uploadedBy' => $uploadedBy
            ];

            $this->writeJsonFile($this->moduleMetaPath($moduleId), $meta);
            return $meta;
        }

        public function patchModuleMeta($moduleId, array $patch)
        {
            $meta = $this->getModule($moduleId);
            if (!$meta) {
                return null;
            }
            $merged = array_replace_recursive($meta, $patch);
            $merged['updatedAt'] = date('c');
            $this->writeJsonFile($this->moduleMetaPath($meta['id']), $merged);
            return $merged;
        }

        private function deleteDirectoryRecursive($directory)
        {
            if (!is_dir($directory)) {
                return;
            }
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($directory, \RecursiveDirectoryIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::CHILD_FIRST
            );
            foreach ($iterator as $item) {
                if ($item->isDir()) {
                    @rmdir($item->getPathname());
                } else {
                    @unlink($item->getPathname());
                }
            }
            @rmdir($directory);
        }

        public function deleteLocalModule($moduleId, $domain = '')
        {
            $module = $this->findLocalModuleByCloudOrId($moduleId);
            if (!$module) {
                return false;
            }
            $localId = $module['id'];
            $moduleDir = $this->moduleDirectory($localId);
            $this->deleteDirectoryRecursive($moduleDir);

            $domain = $this->templateManager->sanitizeDomain($domain);
            if ($domain !== '') {
                $state = $this->getDomainState($domain);
                if (isset($state['modules'][$localId])) {
                    unset($state['modules'][$localId]);
                    $this->saveDomainState($domain, $state);
                }
            }
            return true;
        }

        public function uploadModuleToCloudAndApply($zipPath, $domain, $visibility = 'hidden', $uploadedBy = null, $themeName = '', $targetThemes = [], array $metaOverrides = [])
        {
            $domain = $this->templateManager->sanitizeDomain($domain);
            if ($domain === '') {
                throw new \InvalidArgumentException(_('Domain is required.'));
            }

            $gateway = $this->getCloudGateway();
            if (!$gateway) {
                throw new \RuntimeException(_('Cloud module gateway is not configured.'));
            }

            $host = $_SERVER['HTTP_HOST'] ?? '';
            $visibility = strtolower(trim((string) $visibility));
            if (!in_array($visibility, ['hidden', 'published'], true)) {
                $visibility = 'hidden';
            }
            $targetThemes = $this->normalizeThemesInput($targetThemes);
            $metaPatch = [];
            if (!empty($metaOverrides['maker'])) {
                $maker = trim((string) $metaOverrides['maker']);
                if ($maker !== '') {
                    $metaPatch['maker'] = $maker;
                    $metaPatch['author'] = $maker;
                }
            }
            if (!empty($metaOverrides['author'])) {
                $author = trim((string) $metaOverrides['author']);
                if ($author !== '') {
                    $metaPatch['author'] = $author;
                    if (!isset($metaPatch['maker'])) {
                        $metaPatch['maker'] = $author;
                    }
                }
            }
            if (!empty($metaOverrides['description'])) {
                $description = trim((string) $metaOverrides['description']);
                if ($description !== '') {
                    $metaPatch['description'] = $description;
                }
            }
            if (!empty($metaOverrides['version'])) {
                $version = trim((string) $metaOverrides['version']);
                if ($version !== '') {
                    $metaPatch['version'] = $version;
                }
            }

            $cloudResponse = $gateway->uploadModule($zipPath, $domain, $host, $visibility);
            if (strtolower((string) ($cloudResponse['status'] ?? 'error')) !== 'success') {
                throw new \RuntimeException($this->pickMessage($cloudResponse, _('Cloud module upload failed.')));
            }

            $installed = $this->installFromZip($zipPath, $uploadedBy);
            $cloudId = $this->slugify($cloudResponse['module']['id'] ?? ($cloudResponse['module_id'] ?? $installed['id']), $installed['id']);
            $patched = $this->patchModuleMeta($installed['id'], [
                'visibility' => $visibility,
                'targetThemes' => !empty($targetThemes) ? $targetThemes : ($installed['targetThemes'] ?? []),
                'cloud' => [
                    'id' => $cloudId,
                    'domain' => $domain,
                    'uploadedAt' => date('c'),
                    'response' => $cloudResponse
                ]
            ]);
            if (!empty($metaPatch)) {
                $patched = $this->patchModuleMeta($installed['id'], $metaPatch);
            }
            if ($patched) {
                $installed = $patched;
            }

            $apply = $this->applyModule($installed['id'], $domain, $themeName, $targetThemes);
            return [
                'cloud' => $cloudResponse,
                'module' => $installed,
                'apply' => $apply
            ];
        }

        public function pullModuleFromCloud($moduleId, $domain, $uploadedBy = null)
        {
            $domain = $this->templateManager->sanitizeDomain($domain);
            if ($domain === '') {
                throw new \InvalidArgumentException(_('Domain is required.'));
            }
            $gateway = $this->getCloudGateway();
            if (!$gateway) {
                throw new \RuntimeException(_('Cloud module gateway is not configured.'));
            }

            $host = $_SERVER['HTTP_HOST'] ?? '';
            $package = $gateway->downloadModulePackage($moduleId, $domain, $host);
            if (!isset($package['file']) || !is_file($package['file'])) {
                throw new \RuntimeException(_('Cloud module package could not be downloaded.'));
            }

            try {
                $installed = $this->installFromZip($package['file'], $uploadedBy);
            } finally {
                @unlink($package['file']);
            }

            $this->patchModuleMeta($installed['id'], [
                'cloud' => [
                    'id' => $this->slugify($moduleId, $installed['id']),
                    'domain' => $domain,
                    'pulledAt' => date('c')
                ]
            ]);

            return [
                'module' => $this->getModule($installed['id']) ?: $installed
            ];
        }

        public function pullModuleFromCloudAndApply($moduleId, $domain, $uploadedBy = null, $themeName = '', $targetThemes = [])
        {
            $pulled = $this->pullModuleFromCloud($moduleId, $domain, $uploadedBy);
            $module = $pulled['module'] ?? null;
            if (!$module || !isset($module['id'])) {
                throw new \RuntimeException(_('Module could not be installed from cloud.'));
            }
            $apply = $this->applyModule($module['id'], $domain, $themeName, $targetThemes);
            return [
                'module' => $module,
                'apply' => $apply
            ];
        }

        public function setCloudVisibility($moduleId, $domain, $visibility)
        {
            $domain = $this->templateManager->sanitizeDomain($domain);
            $visibility = strtolower(trim((string) $visibility));
            if (!in_array($visibility, ['hidden', 'published'], true)) {
                $visibility = 'hidden';
            }
            $gateway = $this->getCloudGateway();
            if (!$gateway) {
                throw new \RuntimeException(_('Cloud module gateway is not configured.'));
            }
            $host = $_SERVER['HTTP_HOST'] ?? '';
            $response = $gateway->setVisibility($moduleId, $domain, $visibility, $host);
            if (strtolower((string) ($response['status'] ?? 'error')) !== 'success') {
                throw new \RuntimeException($this->pickMessage($response, _('Cloud visibility update failed.')));
            }

            $local = $this->findLocalModuleByCloudOrId($moduleId);
            if ($local) {
                $this->patchModuleMeta($local['id'], ['visibility' => $visibility]);
            }
            return $response;
        }

        public function removeCloudModule($moduleId, $domain)
        {
            $domain = $this->templateManager->sanitizeDomain($domain);
            $gateway = $this->getCloudGateway();
            if (!$gateway) {
                throw new \RuntimeException(_('Cloud module gateway is not configured.'));
            }
            $host = $_SERVER['HTTP_HOST'] ?? '';
            $response = $gateway->deleteModule($moduleId, $domain, $host);
            if (strtolower((string) ($response['status'] ?? 'error')) !== 'success') {
                throw new \RuntimeException($this->pickMessage($response, _('Cloud module delete failed.')));
            }
            $this->deleteLocalModule($moduleId, $domain);
            return $response;
        }

        private function collectModuleTemplateFiles($moduleId, array $module)
        {
            $expected = null;
            if (isset($module['templates']) && is_array($module['templates'])) {
                $expected = [];
                foreach ($module['templates'] as $item) {
                    $path = is_array($item) ? ($item['path'] ?? $item['relative'] ?? '') : $item;
                    $path = $this->normalizePath($path);
                    if ($path !== '') {
                        $expected[$path] = true;
                    }
                }
            }
            $moduleDir = $this->moduleDirectory($moduleId);
            $templatesDir = $moduleDir . '/templates';
            $result = [];
            if (!is_dir($templatesDir)) {
                return $result;
            }
            $iterator = new \RecursiveIteratorIterator(
                new \RecursiveDirectoryIterator($templatesDir, \RecursiveDirectoryIterator::SKIP_DOTS),
                \RecursiveIteratorIterator::SELF_FIRST
            );
            foreach ($iterator as $item) {
                if (!$item->isFile()) {
                    continue;
                }
                $absolute = str_replace('\\', '/', $item->getPathname());
                $base = str_replace('\\', '/', rtrim($templatesDir, DIRECTORY_SEPARATOR)) . '/';
                $relative = $this->normalizePath(substr($absolute, strlen($base)));
                if ($relative === '' || ($expected !== null && !isset($expected[$relative]))) {
                    continue;
                }
                if ($expected !== null) {
                    unset($expected[$relative]);
                }
                $result[] = [
                    'path' => $relative,
                    'file' => $item->getPathname()
                ];
            }
            if ($expected) {
                throw new \RuntimeException(_('Module template files are missing.'));
            }
            usort($result, function ($a, $b) {
                return strcmp($a['path'], $b['path']);
            });
            return $result;
        }

        public function exportModuleSources($moduleId, $domain)
        {
            $domain = $this->templateManager->sanitizeDomain($domain);
            if (!$this->isModuleAppliedToDomain($moduleId, $domain)) {
                throw new \RuntimeException('Module is not applied to this domain.');
            }
            $module = $this->findLocalModuleByCloudOrId($moduleId);
            require_once $this->root . '/Files/Src/MVC/Workspace/Security/ModuleSources.php';
            return \Zonely\MVC\Workspace\Security\ModuleSources::publish(
                $this->root, $domain, $module['id'], $this->moduleDirectory($module['id']) . '/source.zip'
            );
        }

        public function applyModule($moduleId, $domain, $themeName = '', $targetThemes = [])
        {
            $domain = $this->templateManager->sanitizeDomain($domain);
            if ($domain === '') {
                throw new \InvalidArgumentException(_('Domain is required for module apply.'));
            }

            $module = $this->findLocalModuleByCloudOrId($moduleId);
            if (!$module) {
                throw new \InvalidArgumentException(_('Module not found.'));
            }
            $moduleId = $module['id'];

            $templateFiles = $this->collectModuleTemplateFiles($moduleId, $module);
            if (empty($templateFiles)) {
                throw new \RuntimeException(_('Module has no template changes to apply.'));
            }

            if (array_key_exists('moduleTables', (array) ($module['config'] ?? []))) {
                require_once $this->root . '/Files/Src/MVC/Workspace/Security/ModuleTables.php';
                \Zonely\MVC\Workspace\Security\ModuleTables::provision($module['config'], $domain, 'legacy', $moduleId);
            }
            $themePlan = $this->resolveApplyThemes($module, $themeName, $targetThemes);
            $activeTheme = $themePlan['activeTheme'];
            $effectiveTargets = $themePlan['targets'];

            $imported = [];
            $importedByScope = ['site' => [], 'admin' => []];
            $errors = [];
            $skipped = [];

            foreach ($templateFiles as $item) {
                $relative = $this->normalizePath($item['path']);
                if ($relative === '') {
                    continue;
                }
                if ($this->hasPhpExtension($relative)) {
                    $errors[] = sprintf(_('Module template path cannot end with .php: %s'), $relative);
                    continue;
                }

                $content = @file_get_contents($item['file']);
                if ($content === false) {
                    $errors[] = sprintf(_('Template file could not be read: %s'), $relative);
                    continue;
                }
                $rawContent = $this->templateManager->convertFromDisplay($content);
                $blocked = $this->templateManager->detectDisallowedUsage($rawContent);
                if ($blocked === null && method_exists($this->templateManager, 'detectUnsafeTemplateUsage')) {
                    $blocked = $this->templateManager->detectUnsafeTemplateUsage($rawContent);
                }
                if ($blocked !== null) {
                    $blockedLabel = $this->formatUnsafeUsageReason($blocked);
                    if ($blockedLabel === '') {
                        $blockedLabel = $blocked;
                    }
                    if ($blockedLabel === '') {
                        $blockedLabel = $blocked;
                    }
                    $blockedLabel = method_exists($this->templateManager, 'formatUnsafeUsageReason')
                        ? $this->templateManager->formatUnsafeUsageReason($blocked)
                        : $blocked;
                    if ($blockedLabel === '') {
                        $blockedLabel = $blocked;
                    }
                    $errors[] = sprintf(_('Disallowed keyword "%s": %s'), $blockedLabel, $relative);
                    continue;
                }

                $candidatePaths = $this->moduleTemplateTargets($relative, $effectiveTargets);
                if (empty($candidatePaths)) {
                    $skipped[] = $relative;
                    continue;
                }

                foreach ($candidatePaths as $candidateRelative) {
                    $baseInfo = $this->templateManager->resolveBase($candidateRelative);
                    if (!$baseInfo) {
                        $errors[] = sprintf(_('Template base not found: %s'), $candidateRelative);
                        continue;
                    }

                    try {
                        $saveResult = $this->templateManager->saveTemplate($domain, $baseInfo['relative'], $rawContent, 'all');
                        if (isset($saveResult['saved']) && $saveResult['saved'] === false) {
                            $skipped[] = $baseInfo['relative'];
                            continue;
                        }
                        $imported[] = $baseInfo['relative'];
                        $scopeKey = $this->classifyModuleTemplateScope($baseInfo['relative']);
                        if (!isset($importedByScope[$scopeKey])) {
                            $importedByScope[$scopeKey] = [];
                        }
                        $importedByScope[$scopeKey][] = $baseInfo['relative'];
                    } catch (\Throwable $exception) {
                        $errors[] = sprintf(_('Template could not be saved (%s): %s'), $candidateRelative, $exception->getMessage());
                    }
                }
            }

            $imported = array_values(array_unique($imported));
            foreach ($importedByScope as $scopeKey => $paths) {
                $importedByScope[$scopeKey] = array_values(array_unique(array_filter((array) $paths)));
            }
            $skipped = array_values(array_unique($skipped));

            $state = $this->getDomainState($domain);
            $state['modules'][$moduleId] = [
                'version' => $module['version'] ?? null,
                'appliedAt' => date('c'),
                'theme' => $activeTheme,
                'targetThemes' => $effectiveTargets,
                'templates' => $imported,
                'templatesByScope' => $importedByScope,
                'skipped' => $skipped,
                'errors' => $errors
            ];
            $this->saveDomainState($domain, $state);

            $status = 'error';
            if (!empty($imported) && empty($errors)) {
                $status = 'success';
            } elseif (!empty($imported) || !empty($skipped)) {
                $status = 'partial';
            }

            $moduleSources = ['status' => 'pending'];
            if ($status === 'success') {
                try {
                    $moduleSources = ['status' => 'success'] + $this->exportModuleSources($moduleId, $domain);
                } catch (\Throwable $error) {
                    $moduleSources = ['status' => 'error', 'message' => $error->getMessage()];
                }
            }

            return [
                'module' => $module,
                'domain' => $domain,
                'theme' => $activeTheme,
                'targetThemes' => $effectiveTargets,
                'imported' => $imported,
                'importedByScope' => $importedByScope,
                'skipped' => $skipped,
                'errors' => $errors,
                'supportsSite' => !empty($importedByScope['site']),
                'supportsAdmin' => !empty($importedByScope['admin']),
                'sourceExport' => $moduleSources,
                'status' => $status
            ];
        }

        public function disableModule($moduleId, $domain)
        {
            $domain = $this->templateManager->sanitizeDomain($domain);
            if ($domain === '') {
                throw new \InvalidArgumentException(_('Domain is required for module disable.'));
            }

            $module = $this->findLocalModuleByCloudOrId($moduleId);
            if (!$module) {
                throw new \InvalidArgumentException(_('Module not found.'));
            }
            $localId = $this->slugify($module['id'] ?? $moduleId, '');
            if ($localId === '') {
                throw new \InvalidArgumentException(_('Module id is invalid.'));
            }

            $state = $this->getDomainState($domain);
            $stateModules = isset($state['modules']) && is_array($state['modules']) ? $state['modules'] : [];
            $appliedMeta = isset($stateModules[$localId]) && is_array($stateModules[$localId]) ? $stateModules[$localId] : null;

            if (!$appliedMeta) {
                return [
                    'status' => 'success',
                    'module' => $module,
                    'domain' => $domain,
                    'reverted' => [],
                    'skipped' => [],
                    'errors' => [],
                    'alreadyDisabled' => true
                ];
            }

            $paths = [];
            if (isset($appliedMeta['templates']) && is_array($appliedMeta['templates'])) {
                $paths = array_merge($paths, $appliedMeta['templates']);
            }
            if (isset($appliedMeta['templatesByScope']) && is_array($appliedMeta['templatesByScope'])) {
                foreach ($appliedMeta['templatesByScope'] as $scopePaths) {
                    if (is_array($scopePaths)) {
                        $paths = array_merge($paths, $scopePaths);
                    }
                }
            }
            $paths = array_values(array_unique(array_filter(array_map(function ($item) {
                return $this->normalizePath((string) $item);
            }, $paths))));

            $reverted = [];
            $skipped = [];
            $errors = [];

            foreach ($paths as $relativePath) {
                try {
                    if ($this->templateManager->revertTemplate($domain, $relativePath, 'all')) {
                        $reverted[] = $relativePath;
                    } else {
                        $skipped[] = $relativePath;
                    }
                } catch (\Throwable $exception) {
                    $errors[] = sprintf(_('Template could not be reverted (%s): %s'), $relativePath, $exception->getMessage());
                }
            }

            unset($stateModules[$localId]);
            $state['modules'] = $stateModules;
            $this->saveDomainState($domain, $state);

            $status = 'error';
            if (!empty($errors) && !empty($reverted)) {
                $status = 'partial';
            } elseif (empty($errors)) {
                $status = 'success';
            }

            return [
                'status' => $status,
                'module' => $module,
                'domain' => $domain,
                'reverted' => array_values(array_unique($reverted)),
                'skipped' => array_values(array_unique($skipped)),
                'errors' => $errors,
                'alreadyDisabled' => false
            ];
        }

        public function getModuleTemplateDiff($moduleId, $relativePath, $maxLines = 5000)
        {
            $module = $this->findLocalModuleByCloudOrId($moduleId);
            if (!$module) {
                return null;
            }
            $moduleId = $module['id'];
            $relativePath = $this->normalizePath($relativePath);
            if ($relativePath === '') {
                return null;
            }

            $sourcePath = $this->moduleDirectory($moduleId) . '/templates/' . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
            if (!is_file($sourcePath)) {
                return null;
            }
            $moduleContent = @file_get_contents($sourcePath);
            if ($moduleContent === false) {
                return null;
            }
            $moduleRaw = $this->templateManager->convertFromDisplay($moduleContent);

            $baseInfo = $this->templateManager->getBaseTemplateContent($relativePath);
            if (!$baseInfo) {
                return null;
            }
            $diff = $this->templateManager->buildLineDiff($baseInfo['content'], $moduleRaw, $maxLines);

            return [
                'moduleId' => $moduleId,
                'moduleName' => $module['name'] ?? $moduleId,
                'version' => $module['version'] ?? '',
                'path' => $relativePath,
                'diff' => $diff
            ];
        }

        public function publishModule($moduleId, $domain, $action = 'publish')
        {
            $domain = $this->templateManager->sanitizeDomain($domain);
            $action = trim((string) $action) !== '' ? trim((string) $action) : 'publish';
            $action = strtolower($action);
            $gateway = $this->getCloudGateway();
            if (!$gateway) {
                throw new \RuntimeException(_('Cloud module gateway is not configured.'));
            }

            $module = $this->findLocalModuleByCloudOrId($moduleId);
            $cloudId = $this->slugify($moduleId, '');
            if ($module && isset($module['cloud']) && is_array($module['cloud'])) {
                $cloudId = $this->slugify($module['cloud']['id'] ?? $cloudId, $cloudId);
            }
            if ($cloudId === '') {
                $cloudId = $this->slugify($moduleId, '');
            }
            if ($cloudId === '') {
                throw new \InvalidArgumentException(_('Module id is required.'));
            }

            $host = $_SERVER['HTTP_HOST'] ?? '';
            $decoded = null;
            $statusCode = 200;
            if ($action === 'publish') {
                $decoded = $gateway->setVisibility($cloudId, $domain, 'published', $host);
                $this->patchModuleMeta($module['id'] ?? $cloudId, ['visibility' => 'published', 'published' => true]);
            } elseif ($action === 'hide' || $action === 'hidden') {
                $decoded = $gateway->setVisibility($cloudId, $domain, 'hidden', $host);
                $this->patchModuleMeta($module['id'] ?? $cloudId, ['visibility' => 'hidden', 'published' => false]);
            } elseif ($action === 'delete') {
                $decoded = $gateway->deleteModule($cloudId, $domain, $host);
                $this->deleteLocalModule($cloudId, $domain);
            } else {
                $visibility = ($action === 'visibility' && isset($_POST['visibility'])) ? strtolower((string) $_POST['visibility']) : 'hidden';
                if (!in_array($visibility, ['hidden', 'published'], true)) {
                    $visibility = 'hidden';
                }
                $decoded = $gateway->setVisibility($cloudId, $domain, $visibility, $host);
                if ($module) {
                    $this->patchModuleMeta($module['id'], ['visibility' => $visibility, 'published' => $visibility === 'published']);
                }
            }

            if (!is_array($decoded)) {
                $decoded = ['status' => 'error', 'message' => _('Cloud API response is invalid.')];
            }
            if (strtolower((string) ($decoded['status'] ?? 'error')) !== 'success') {
                $message = $this->pickMessage($decoded, _('Cloud module action failed.'));
                throw new \RuntimeException($message);
            }
            if (isset($decoded['statusCode'])) {
                $statusCode = (int) $decoded['statusCode'];
            }

            return [
                'statusCode' => $statusCode,
                'response' => $decoded
            ];
        }
    }
}
