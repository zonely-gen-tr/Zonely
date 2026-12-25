<?php

namespace Zonely\MVC\Workspace\Services;

require_once __DIR__ . '/../../I18n/Runtime.php';

use Zonely\MVC\Workspace\Core\Runtime;
use Zonely\MVC\Workspace\Security\PathGuard;
use Zonely\MVC\Workspace\Security\PrivateStorage;
use Zonely\MVC\Workspace\Security\ZipGuard;

final class ModuleService
{
    private $domain;
    private $themeService;

    public function __construct()
    {
        $this->domain = Runtime::domain();
        if ($this->domain === '') {
            $this->domain = 'localhost';
        }
        $this->themeService = new ThemeService();
    }

    public static function registeredPrivatePackages($domain)
    {
        if ($domain === '' || strcasecmp(Runtime::domain(), $domain) !== 0)
            return array();
        $result = array();
        foreach ((new self())->readLegacyRegistry() as $id => $entry) {
            if (is_array($entry) && ($entry['domain'] ?? '') === $domain)
                $result[$id] = true;
        }
        return $result;
    }

    public static function withPrivateOverview(array $result, $domain, $health = false)
    {
        if ($domain === '' || strcasecmp(Runtime::domain(), $domain) !== 0)
            return $result;
        $seen = array();
        foreach ($result['modules'] as $row) {
            $seen[(string) ($row['id'] ?? '')] = true;
            $seen[(string) ($row['localId'] ?? '')] = true;
        }
        foreach ((new self())->listModernModules() as $row) {
            $id = (string) ($row['id'] ?? '');
            if ($id === '' ||
                isset($seen[$id]) ||
                !empty($row['sharedPublic']) ||
                ($row['public'] ?? null) !== false ||
                ($row['ownerDomain'] ?? '') !== $domain)
                continue;
            $seen[$id] = true;
            $item = array(
                'id' => $id, 'localId' => $id, 'engine' => 'modern', 'readOnly' => true,
                'name' => (string) ($row['name'] ?? $id), 'version' => (string) ($row['version'] ?? ''),
                'author' => (string) ($row['author'] ?? ''), 'visibility' => 'hidden',
                'localInstalled' => true, 'cloudMissing' => true, 'applied' => !empty($row['applied']),
                'appliedAt' => $row['appliedAt'] ?? null, 'templateCount' => count((array) ($row['written'] ?? array())),
                'targetThemes' => empty($row['theme']) ? array() : array($row['theme'])
            );
            if ($health) {
                $item += array(
                    'source' => 'local', 'severity' => 'warning', 'warningCount' => 1, 'criticalCount' => 0,
                    'unexpectedCount' => 0, 'conflictCount' => 0, 'apiRiskCount' => 0, 'checkedAt' => null,
                    'notes' => array(_('Çalışma alanı modülü. Eski paket denetimleri bu biçimi kapsamıyor.'))
                );
                $result['summary']['warningCount']++;
                if ($item['applied'])
                    $result['summary']['appliedCount']++;
            }
            $result['modules'][] = $item;
        }
        if ($health)
            $result['summary']['totalModules'] = count($result['modules']);
        else
            $result['meta']['total'] = count($result['modules']);
        return $result;
    }

    public function listModules()
    {
        $modern = $this->listModernModules();
        $legacy = array();
        if (class_exists('ZonelyTemplateModuleManager') && class_exists('ZonelyTemplateManager')) {
            try {
                $manager = new \ZonelyTemplateModuleManager(Runtime::root(), new \ZonelyTemplateManager(Runtime::root()));
                $result = $manager->listModules($this->domain);
                $allowed = $this->readLegacyRegistry();
                foreach ((array) ($result['modules'] ?? array()) as $row) {
                    $id = (string) ($row['id'] ?? '');
                    if ($id === '' || !isset($allowed[$id])) {
                        continue;
                    }
                    $row['engine'] = 'legacy';
                    $legacy[] = $row;
                }
            } catch (\Throwable $e) {
                $legacy = array();
            }
        }
        return array(
            'domain' => $this->domain,
            'modules' => array_values(array_merge($modern, $legacy)),
        );
    }

    public function install($zipPath, $apply = true, $theme = '')
    {
        if (!is_file($zipPath) || (int) @filesize($zipPath) > 30 * 1024 * 1024) {
            throw new \RuntimeException('Module ZIP cannot exceed 30 MB.');
        }
        \Zonely\MVC\Workspace\Security\ModuleUploadGuard::inspect($zipPath);
        $format = $this->detectFormat($zipPath);
        if ($format === 'modern') {
            $installed = $this->installModern($zipPath);
            if ($apply) {
                $installed['apply'] = $this->applyModern($installed['id'], $theme);
            }
            return $installed;
        }

        if (!class_exists('ZonelyTemplateModuleManager') || !class_exists('ZonelyTemplateManager')) {
            throw new \RuntimeException('Legacy module engine is not available.');
        }
        $manager = new \ZonelyTemplateModuleManager(Runtime::root(), new \ZonelyTemplateManager(Runtime::root()));
        $account = Runtime::account();
        $installed = $manager->installFromZip($zipPath, isset($account['id']) ? $account['id'] : null);
        $id = (string) ($installed['id'] ?? '');
        if ($id === '') {
            throw new \RuntimeException('Module id could not be resolved.');
        }
        $registry = $this->readLegacyRegistry();
        $registry[$id] = array('installedAt' => date('c'), 'domain' => $this->domain);
        $this->writeLegacyRegistry($registry);
        $result = array('status' => 'success', 'engine' => 'legacy', 'id' => $id, 'module' => $installed);
        if ($apply) {
            $result['apply'] = $manager->applyModule($id, $this->domain, $theme ?: $this->themeService->activeTheme(), array($theme ?: $this->themeService->activeTheme()));
            $result['status'] = $result['apply']['status'] ?? 'error';
            if ($result['status'] !== 'success') {
                $result['errors'] = $result['apply']['errors'] ?? array();
                $result['message'] = $result['status'] === 'partial'
                    ? _('Module applied with partial errors.')
                    : _('Module could not be applied.');
            }
        }
        return $result;
    }

    public function apply($moduleId, $theme = '')
    {
        $moduleId = PathGuard::sanitizeSlug($moduleId, '');
        if ($moduleId === '') {
            throw new \InvalidArgumentException('Module id is required.');
        }
        if (is_dir($this->modernModuleRoot($moduleId))) {
            return $this->applyModern($moduleId, $theme);
        }
        $registry = $this->readLegacyRegistry();
        if (!isset($registry[$moduleId])) {
            throw new \RuntimeException('Module is not installed for this site.');
        }
        $manager = new \ZonelyTemplateModuleManager(Runtime::root(), new \ZonelyTemplateManager(Runtime::root()));
        return $manager->applyModule($moduleId, $this->domain, $theme ?: $this->themeService->activeTheme(), array($theme ?: $this->themeService->activeTheme()));
    }

    public function disable($moduleId)
    {
        $moduleId = PathGuard::sanitizeSlug($moduleId, '');
        if ($moduleId === '') {
            throw new \InvalidArgumentException('Module id is required.');
        }
        if (is_dir($this->modernModuleRoot($moduleId)) || !empty($this->readModernState($moduleId))) {
            return $this->disableModern($moduleId);
        }
        $registry = $this->readLegacyRegistry();
        if (!isset($registry[$moduleId])) {
            throw new \RuntimeException('Module is not installed for this site.');
        }
        $manager = new \ZonelyTemplateModuleManager(Runtime::root(), new \ZonelyTemplateManager(Runtime::root()));
        return $manager->disableModule($moduleId, $this->domain);
    }

    public function remove($moduleId)
    {
        $moduleId = PathGuard::sanitizeSlug($moduleId, '');
        if ($moduleId === '')
            throw new \InvalidArgumentException('Module id is required.');

        $root = $this->modernModuleRoot($moduleId);
        if (is_dir($root)) {
            $meta = $this->readModernMeta($root);
            $isShared = $this->isSharedModernRoot($root) && !empty($meta['public']);
            $owner = (string) ($meta['ownerDomain'] ?? $meta['domain'] ?? '');
            $this->disableModern($moduleId);

            if ($isShared) {
                if ($owner !== '' && strcasecmp($owner, $this->domain) === 0) {
                    if ($this->hasOtherAppliedModernStates($moduleId, $this->domain)) {
                        $meta['public'] = false;
                        $meta['visibility'] = 'withdrawn';
                        $meta['withdrawn'] = true;
                        $meta['withdrawnAt'] = date('c');
                        @file_put_contents($root . '/.workspace-module.json', json_encode($meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
                        $this->removeTree($this->modernStateRoot($moduleId));
                        return array('status' => 'success', 'removed' => $moduleId, 'engine' => 'modern', 'public' => true, 'globalRemoved' => true, 'retainedForActiveSites' => true);
                    }
                    $this->removeTree($root);
                    $this->removeTree($this->modernStateRoot($moduleId));
                    return array('status' => 'success', 'removed' => $moduleId, 'engine' => 'modern', 'public' => true, 'globalRemoved' => true);
                }
                $this->removeTree($this->modernStateRoot($moduleId));
                $this->cleanupWithdrawnSharedModern($moduleId);
                return array('status' => 'success', 'removed' => $moduleId, 'engine' => 'modern', 'public' => true, 'detached' => true, 'note' => 'Shared module package was retained.');
            }

            $this->removeTree($root);
            $this->removeTree($this->modernStateRoot($moduleId));
            return array('status' => 'success', 'removed' => $moduleId, 'engine' => 'modern', 'public' => false);
        }

        $registry = $this->readLegacyRegistry();
        if (!isset($registry[$moduleId]))
            throw new \RuntimeException('Module is not installed for this site.');
        try {
            $manager = new \ZonelyTemplateModuleManager(Runtime::root(), new \ZonelyTemplateManager(Runtime::root()));
            $manager->disableModule($moduleId, $this->domain);
        } catch (\Throwable $e) {
        }
        unset($registry[$moduleId]);
        $this->writeLegacyRegistry($registry);
        return array('status' => 'success', 'removed' => $moduleId, 'engine' => 'legacy', 'note' => 'Legacy package files are retained for other sites.');
    }

    private function detectFormat($zipPath)
    {
        if (!class_exists('ZipArchive')) {
            throw new \RuntimeException('ZIP support is not available.');
        }
        $zip = new \ZipArchive();
        if ($zip->open($zipPath) !== true) {
            throw new \RuntimeException('Module ZIP could not be opened.');
        }
        $names = array();
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $stat = $zip->statIndex($i);
            if (!$stat || empty($stat['name']) || substr((string) $stat['name'], -1) === '/')
                continue;
            $names[] = str_replace('\\', '/', (string) $stat['name']);
        }
        $zip->close();
        $prefix = $this->singleRootPrefix($names);
        foreach ($names as $name) {
            if ($prefix !== '' && strpos($name, $prefix . '/') === 0) {
                $name = substr($name, strlen($prefix) + 1);
            }
            if (strtolower($name) === 'module.json')
                return 'modern';
            if (preg_match('~^(?:site|admin|drawers|api)/~i', $name))
                return 'modern';
        }
        return 'legacy';
    }

    public function resolvePrivatePost(string $id, string $action): ?string
    {
        if (!preg_match('/^[a-z0-9][a-z0-9_-]{0,127}$/D', $id) ||
            !preg_match('/^[a-z][a-z0-9_-]{0,62}$/D', $action))
            return null;
        $dir = $this->privateModernModuleRoot($id);
        $meta = $this->readModernMeta($dir);
        $state = $this->readModernState($id);
        if (($meta['ownerDomain'] ?? '') !== $this->domain ||
                ($meta['id'] ?? '') !== $id ||
                ($meta['public'] ?? null) !== false ||
                empty($state['applied']) ||
                empty($meta['hostRevision']) ||
                ($state['hostRevision'] ?? '') !== $meta['hostRevision']) {
            return null;
        }
        $digest = $meta['privatePost'][$action] ?? null;
        $script = $dir . '/api/' . $action . '.php';
        if (!is_string($digest) ||
            !is_file($script) ||
            is_link($script) ||
            !hash_equals($digest, (string) hash_file('sha256', $script)))
            return null;
        return $digest;
    }

    private static function privatePostDeclarations(array $config, array $entries): array
    {
        $result = [];
        foreach ((array) ($config['api'] ?? []) as $name => $rule) {
            if (!is_array($rule) || ($rule['hostBound'] ?? false) !== true)
                continue;
            $file = 'api/' . $name . '.php';
            if (($config['public'] ?? null) !== false ||
                    !preg_match('/^[a-z][a-z0-9_-]{0,62}$/D', (string) $name) ||
                    ($rule['file'] ?? '') !== $file ||
                    ($rule['methods'] ?? []) !== ['POST'] ||
                    ($rule['csrf'] ?? null) !== true ||
                    ($rule['public'] ?? null) !== false) {
                throw new \InvalidArgumentException('Invalid host action.');
            }
            foreach ($entries as $entry) {
                if ($entry['name'] !== $file)
                    continue;
                $result[$name] = hash('sha256', $entry['content']);
            }
            if (!isset($result[$name]))
                throw new \InvalidArgumentException('Missing host action file.');
        }
        return $result;
    }

    private function installModern($zipPath, $catalogStage = null, $catalogRow = null)
    {
        $guard = new ZipGuard(1500, 30 * 1024 * 1024, 4 * 1024 * 1024, 30 * 1024 * 1024);
        $allowed = array('php', 'json', 'txt', 'md', 'svg', 'png', 'jpg', 'jpeg', 'webp', 'gif', 'po', 'pot');
        $entries = $guard->inspect($zipPath, $allowed, false);
        $entries = $this->normalizePackageEntries($entries);
        $config = null;
        foreach ($entries as $entry) {
            $lower = strtolower($entry['name']);
            if ($lower === 'module.json' || $lower === 'config.json') {
                $decoded = json_decode((string) $entry['content'], true);
                if (is_array($decoded))
                    $config = $decoded;
                break;
            }
        }
        if (!$config)
            throw new \RuntimeException('module.json or config.json is required.');

        $name = trim((string) ($config['name'] ?? ''));
        $id = PathGuard::sanitizeSlug($config['id'] ?? $name, '');
        if ($id === '')
            throw new \RuntimeException('Module id is required.');
        $isPublic = array_key_exists('public', $config) ? (bool) $config['public'] : true;
        $tables = \Zonely\MVC\Workspace\Security\ModuleTables::validate($config);
        $privatePost = self::privatePostDeclarations($config, $entries);

        $privateRoot = $this->privateModernModuleRoot($id);
        $sharedRoot = $this->sharedModernModuleRoot($id);
        if ($catalogStage !== null) {
            $root = $catalogStage;
            $isPublic = false;
            if (file_exists($root))
                throw new \RuntimeException('Modül hazırlık dizini dolu.');
        } elseif ($isPublic) {
            if (is_dir($privateRoot))
                throw new \RuntimeException('A private module with this id already exists for this site.');
            if (is_dir($sharedRoot)) {
                $existing = $this->readModernMeta($sharedRoot);
                $owner = (string) ($existing['ownerDomain'] ?? $existing['domain'] ?? '');
                if ($owner === '' || strcasecmp($owner, $this->domain) !== 0) {
                    throw new \RuntimeException('A public module with this id already exists.');
                }
                $this->removeTree($sharedRoot);
            }
            $root = $sharedRoot;
        } else {
            if (is_dir($sharedRoot))
                throw new \RuntimeException('A public module with this id already exists.');
            $root = $privateRoot;
            if (is_dir($root))
                $this->removeTree($root);
        }

        if (!@mkdir($root, 0770, true) && !is_dir($root))
            throw new \RuntimeException('Module directory could not be created.');
        $fileCount = 0;
        try {
            foreach ($entries as $entry) {
                $path = PathGuard::normalizeRelative($entry['name']);
                if ($path === '' || in_array(strtolower($path), array('module.json', 'config.json'), true))
                    continue;
                if (!preg_match('~^(?:site|admin|drawers|api)(?:/|$)~i', $path))
                    throw new \RuntimeException('Unsupported module path: ' . $path);
                if (stripos($path, 'api/') === 0) {
                    if (strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'php')
                        throw new \RuntimeException('Module API files must use .php extension.');
                    $this->assertSafeModuleApi((string) $entry['content']);
                } elseif (strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'php') {
                    PathGuard::assertNoExecutablePhp((string) $entry['content']);
                }
                $target = PathGuard::joinInside($root, $path);
                $dir = dirname($target);
                if (!is_dir($dir))
                    @mkdir($dir, 0770, true);
                if (@file_put_contents($target, $entry['content'], LOCK_EX) === false)
                    throw new \RuntimeException('Module file could not be written: ' . $path);
                $fileCount++;
            }

            if (!copy($zipPath, $root . '/source.zip'))
                throw new \RuntimeException('Cannot retain module package.');
            $operations = isset($config['operations']) && is_array($config['operations']) ? $config['operations'] : array();
            if ($fileCount < 1 && empty($operations)) {
                throw new \RuntimeException('Module ZIP does not contain module files or operations.');
            }

            $meta = array(
                'id' => $id,
                'name' => $name !== '' ? $name : $id,
                'version' => (string) ($config['version'] ?? '1.0.0'),
                'author' => (string) ($config['author'] ?? ''),
                'description' => (string) ($config['description'] ?? ''),
                'category' => (string) ($config['category'] ?? \mvc_i18n_label('ui_c5fe7ac26f4041f9')),
                'public' => $isPublic,
                'visibility' => $isPublic ? 'public' : 'private',
                'shared' => $isPublic,
                'ownerDomain' => $this->domain,
                'operations' => $operations,
                'engine' => 'modern',
                'domain' => $this->domain,
                'installedAt' => date('c'),
                'files' => $fileCount,
                'applied' => false,
            );
            if ($catalogRow !== null) {
                $meta['catalogRepo'] = $catalogRow['repo'];
                $meta['catalogHash'] = $catalogRow['sha256'];
            }
            if ($tables)
                $meta['moduleTables'] = $tables;
            if ($privatePost) {
                $meta['privatePost'] = $privatePost;
                $meta['hostRevision'] = bin2hex(random_bytes(16));
            }
            if (@file_put_contents($root . '/.workspace-module.json', json_encode($meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX) === false) {
                throw new \RuntimeException('Module metadata could not be written.');
            }
        } catch (\Throwable $e) {
            $this->removeTree($root);
            throw $e;
        }
        return array('status' => 'success', 'engine' => 'modern', 'id' => $id, 'module' => $meta, 'public' => $isPublic);
    }

    private function applyModern($moduleId, $theme = '')
    {
        $root = $this->modernModuleRoot($moduleId);
        if (!is_dir($root)) {
            throw new \RuntimeException('Module not found.');
        }
        $theme = PathGuard::sanitizeSlug($theme ?: $this->themeService->activeTheme(), $this->themeService->baseTheme());
        $installed = $this->readModernMeta($root);
        if (array_key_exists('moduleTables', $installed)) {
            if (($installed['ownerDomain'] ?? '') !== $this->domain || ($installed['id'] ?? '') !== $moduleId) {
                throw new \RuntimeException('Module owner mismatch.');
            }
            \Zonely\MVC\Workspace\Security\ModuleTables::provision($installed, $this->domain, 'modern', $moduleId);
        }
        $overrideRoot = Runtime::root() . '/Files/Templates/' . $this->domain;
        $destinations = array(
            'site' => $overrideRoot . '/Views/Themes/' . $theme,
            'admin' => $overrideRoot . '/Admin',
            'drawers' => $overrideRoot . '/Views/Themes/Drawers',
        );
        $themeSourceRoot = $this->themeService->sourceThemeRoot($theme);
        $baseDestinations = array(
            'site' => $themeSourceRoot !== '' ? $themeSourceRoot : (Runtime::root() . '/Files/Src/Views/Themes/' . $theme),
            'admin' => Runtime::root() . '/Files/Src/Admin',
            'drawers' => Runtime::root() . '/Files/Src/Views/Themes/Drawers',
        );
        foreach ($destinations as $destinationRoot)
            if (!is_dir($destinationRoot))
                @mkdir($destinationRoot, 0775, true);
        $state = $this->readModernState($moduleId);
        if (!empty($state['applied'])) {
            $this->disableModern($moduleId);
            $state = $this->readModernState($moduleId);
        }
        $stateRoot = $this->modernStateRoot($moduleId);
        $backupRoot = $stateRoot . '/backups';
        if (is_dir($backupRoot))
            $this->removeTree($backupRoot);
        if (!is_dir($backupRoot))
            @mkdir($backupRoot, 0770, true);
        $backups = array();
        $created = array();
        $written = array();
        $tracked = array();
        foreach ($destinations as $scope => $destinationRoot) {
            $sourceRoot = $root . '/' . $scope;
            if (!is_dir($sourceRoot))
                continue;
            $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($sourceRoot, \FilesystemIterator::SKIP_DOTS));
            foreach ($iterator as $item) {
                if (!$item->isFile())
                    continue;
                $relative = str_replace('\\', '/', substr($item->getPathname(), strlen($sourceRoot) + 1));
                if ($scope === 'drawers' && preg_match('~^(?:Controllers|Core|Config|TemplateRuntime|Reports)(?:/|$)~i', $relative)) {
                    throw new \RuntimeException('Modern modules cannot overwrite Drawer backend internals.');
                }
                $target = PathGuard::joinInside($destinationRoot, $relative);
                $trackingKey = $scope . '/' . $relative;
                if (!isset($tracked[$trackingKey]) && is_file($target)) {
                    $backup = $backupRoot . '/' . $scope . '/' . $relative;
                    $dir = dirname($backup);
                    if (!is_dir($dir))
                        @mkdir($dir, 0770, true);
                    @copy($target, $backup);
                    $backups[] = array('scope' => $scope, 'path' => $relative, 'backup' => $backup);
                } elseif (!isset($tracked[$trackingKey])) {
                    $created[] = array('scope' => $scope, 'path' => $relative);
                }
                $tracked[$trackingKey] = true;
                $dir = dirname($target);
                if (!is_dir($dir))
                    @mkdir($dir, 0775, true);
                if (!@copy($item->getPathname(), $target)) {
                    throw new \RuntimeException('Module file could not be applied: ' . $relative);
                }
                $written[] = $scope . '/' . $relative;
            }
        }
        $metaFile = $root . '/.workspace-module.json';
        $meta = is_file($metaFile) ? json_decode((string) @file_get_contents($metaFile), true) : array();
        $appliedOperations = array();
        foreach ((array) ($meta['operations'] ?? array()) as $index => $operation) {
            if (!is_array($operation))
                continue;
            $scope = strtolower(trim((string) ($operation['scope'] ?? 'site')));
            $relative = PathGuard::normalizeRelative((string) ($operation['path'] ?? ''));
            $type = strtolower(trim((string) ($operation['type'] ?? 'replace')));
            if ($relative === '' || !isset($destinations[$scope]) || !in_array($type, array('replace', 'prepend', 'append'), true)) {
                throw new \RuntimeException('Invalid module operation #' . ($index + 1) . '.');
            }
            $target = PathGuard::joinInside($destinations[$scope], $relative);
            $trackingKey = $scope . '/' . $relative;
            if (!isset($tracked[$trackingKey])) {
                if (is_file($target)) {
                    $backup = $backupRoot . '/' . $scope . '/' . $relative;
                    $dir = dirname($backup);
                    if (!is_dir($dir))
                        @mkdir($dir, 0770, true);
                    @copy($target, $backup);
                    $backups[] = array('scope' => $scope, 'path' => $relative, 'backup' => $backup);
                } else {
                    $created[] = array('scope' => $scope, 'path' => $relative);
                }
                $tracked[$trackingKey] = true;
            }
            if (is_file($target)) {
                $content = (string) @file_get_contents($target);
            } else {
                $base = PathGuard::joinInside($baseDestinations[$scope], $relative);
                if (!is_file($base) && $scope === 'site') {
                    $baseThemeRoot = $this->themeService->sourceThemeRoot($this->themeService->baseTheme());
                    if ($baseThemeRoot !== '')
                        $base = PathGuard::joinInside($baseThemeRoot, $relative);
                }
                $content = is_file($base) ? (string) @file_get_contents($base) : '';
            }
            $payload = (string) ($operation['content'] ?? $operation['replace'] ?? '');
            if ($type === 'prepend')
                $content = $payload . $content;
            elseif ($type === 'append')
                $content .= $payload;
            else {
                $find = (string) ($operation['find'] ?? '');
                if ($find === '' || strpos($content, $find) === false)
                    throw new \RuntimeException('Module replacement target was not found: ' . $relative);
                $content = str_replace($find, $payload, $content);
            }
            if (strtolower((string) pathinfo($relative, PATHINFO_EXTENSION)) === 'php')
                PathGuard::assertNoExecutablePhp($content);
            $dir = dirname($target);
            if (!is_dir($dir))
                @mkdir($dir, 0775, true);
            if (@file_put_contents($target, $content, LOCK_EX) === false)
                throw new \RuntimeException('Module operation could not be applied: ' . $relative);
            if (!in_array($trackingKey, $written, true))
                $written[] = $trackingKey;
            $appliedOperations[] = array('type' => $type, 'scope' => $scope, 'path' => $relative);
        }
        $state = array(
            'applied' => true,
            'hostRevision' => $installed['hostRevision'] ?? null,
            'appliedAt' => date('c'),
            'theme' => $theme,
            'backups' => $backups,
            'created' => $created,
            'written' => $written,
            'operations' => $appliedOperations,
        );
        if (!empty($installed['catalogRepo'])) {
            foreach ($written as $name)
                $state['installedHashes'][$name] = hash_file('sha256', $this->catalogTarget($name, $theme));
        }
        $this->writeModernState($moduleId, $state);
        try {
            $sourceExport = array('status' => 'success') + \Zonely\MVC\Workspace\Security\ModuleSources::publish(Runtime::root(), $this->domain, $moduleId, $root . '/source.zip');
        } catch (\Throwable $error) {
            $sourceExport = array('status' => 'error', 'message' => $error->getMessage());
        }
        return array('status' => 'success', 'engine' => 'modern', 'module' => $moduleId, 'theme' => $theme, 'written' => $written, 'sourceExport' => $sourceExport);
    }

    private function disableModern($moduleId)
    {
        $state = $this->readModernState($moduleId);
        if (empty($state['applied'])) {
            return array('status' => 'success', 'alreadyDisabled' => true, 'engine' => 'modern');
        }
        $theme = PathGuard::sanitizeSlug($state['theme'] ?? $this->themeService->activeTheme(), $this->themeService->baseTheme());
        $overrideRoot = Runtime::root() . '/Files/Templates/' . $this->domain;
        $destinations = array(
            'site' => $overrideRoot . '/Views/Themes/' . $theme,
            'admin' => $overrideRoot . '/Admin',
            'drawers' => $overrideRoot . '/Views/Themes/Drawers',
        );
        foreach ((array) ($state['created'] ?? array()) as $created) {
            $scope = $created['scope'] ?? '';
            if (!isset($destinations[$scope]))
                continue;
            $target = PathGuard::joinInside($destinations[$scope], (string) ($created['path'] ?? ''));
            if (is_file($target))
                @unlink($target);
        }
        foreach ((array) ($state['backups'] ?? array()) as $backup) {
            $scope = $backup['scope'] ?? '';
            $backupFile = $backup['backup'] ?? '';
            if (!isset($destinations[$scope]) || !is_file($backupFile))
                continue;
            $target = PathGuard::joinInside($destinations[$scope], (string) ($backup['path'] ?? ''));
            $dir = dirname($target);
            if (!is_dir($dir))
                @mkdir($dir, 0775, true);
            @copy($backupFile, $target);
        }
        $state['applied'] = false;
        $state['disabledAt'] = date('c');
        $this->writeModernState($moduleId, $state);
        return array('status' => 'success', 'engine' => 'modern', 'module' => $moduleId);
    }

    private function listModernModules()
    {
        $result = array();
        $seen = array();
        $roots = array(
            array('root' => PrivateStorage::ensure('workspace/shared/modules'), 'shared' => true),
            array('root' => PrivateStorage::ensure('workspace/modules/' . $this->domain), 'shared' => false),
        );
        foreach ($roots as $rootInfo) {
            $root = $rootInfo['root'];
            foreach ((array) @scandir($root) as $entry) {
                if ($entry === '.' || $entry === '..' || !is_dir($root . '/' . $entry))
                    continue;
                $id = PathGuard::sanitizeSlug($entry, '');
                if ($id === '')
                    continue;
                $meta = $this->readModernMeta($root . '/' . $entry);
                if (empty($meta))
                    continue;
                $state = $this->readModernState($id);
                if (!empty($rootInfo['shared']) && empty($meta['public']) && empty($state['applied']))
                    continue;
                if (isset($seen[$id]) && !empty($rootInfo['shared']))
                    continue;
                $meta['applied'] = !empty($state['applied']);
                $meta['appliedAt'] = $state['appliedAt'] ?? null;
                $meta['theme'] = $state['theme'] ?? null;
                $meta['written'] = $state['written'] ?? array();
                $meta['appliedOperations'] = $state['operations'] ?? array();
                $meta['engine'] = 'modern';
                $meta['sharedPublic'] = !empty($rootInfo['shared']);
                $meta['isPublic'] = !empty($meta['public']);
                $owner = (string) ($meta['ownerDomain'] ?? $meta['domain'] ?? '');
                $meta['canManage'] = empty($rootInfo['shared']) || ($owner !== '' && strcasecmp($owner, $this->domain) === 0);
                $meta['protected'] = !$meta['canManage'];
                $seen[$id] = count($result);
                $result[] = $meta;
            }
        }
        usort($result, function ($a, $b) {
            return strcasecmp((string) ($a['name'] ?? $a['id'] ?? ''), (string) ($b['name'] ?? $b['id'] ?? ''));
        });
        return $result;
    }

    private function modernModuleRoot($moduleId)
    {
        $id = PathGuard::sanitizeSlug($moduleId, '');
        if ($id === '')
            return '';
        $private = $this->privateModernModuleRoot($id);
        if (is_dir($private))
            return $private;
        $shared = $this->sharedModernModuleRoot($id);
        if (is_dir($shared)) {
            $meta = $this->readModernMeta($shared);
            $state = $this->readModernState($id);
            if (!empty($meta['public']) || !empty($state))
                return $shared;
        }
        return $private;
    }

    private function privateModernModuleRoot($moduleId)
    {
        return PrivateStorage::path('workspace/modules/' . $this->domain . '/' . PathGuard::sanitizeSlug($moduleId, ''));
    }

    private function sharedModernModuleRoot($moduleId)
    {
        return PrivateStorage::path('workspace/shared/modules/' . PathGuard::sanitizeSlug($moduleId, ''));
    }

    private function isSharedModernRoot($root)
    {
        $base = rtrim(str_replace('\\', '/', PrivateStorage::path('workspace/shared/modules')), '/') . '/';
        $path = rtrim(str_replace('\\', '/', (string) $root), '/') . '/';
        return strpos($path, $base) === 0;
    }

    private function readModernMeta($root)
    {
        $path = rtrim((string) $root, '/\\') . '/.workspace-module.json';
        if (!is_file($path))
            return array();
        $meta = json_decode((string) @file_get_contents($path), true);
        return is_array($meta) ? $meta : array();
    }

    private function modernStateRoot($moduleId)
    {
        return PrivateStorage::path('workspace/module-state/' . $this->domain . '/' . PathGuard::sanitizeSlug($moduleId, ''));
    }

    private function modernStatePath($moduleId)
    {
        return $this->modernStateRoot($moduleId) . '/state.json';
    }

    private function readModernState($moduleId)
    {
        $path = $this->modernStatePath($moduleId);
        if (!is_file($path))
            return array('applied' => false);
        $data = json_decode((string) @file_get_contents($path), true);
        return is_array($data) ? $data : array('applied' => false);
    }

    private function writeModernState($moduleId, array $state)
    {
        $root = $this->modernStateRoot($moduleId);
        if (!is_dir($root))
            @mkdir($root, 0770, true);
        if (@file_put_contents($this->modernStatePath($moduleId), json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX) === false) {
            throw new \RuntimeException('Module state could not be written.');
        }
    }

    private function legacyRegistryPath()
    {
        return PrivateStorage::path('workspace/legacy-module-sites/' . $this->domain . '.json');
    }

    private function readLegacyRegistry()
    {
        $path = $this->legacyRegistryPath();
        if (!is_file($path))
            return array();
        $data = json_decode((string) @file_get_contents($path), true);
        return is_array($data) ? $data : array();
    }

    private function writeLegacyRegistry(array $registry)
    {
        PrivateStorage::ensure('workspace/legacy-module-sites');
        @file_put_contents($this->legacyRegistryPath(), json_encode($registry, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
    }

    private function hasOtherAppliedModernStates($moduleId, $excludeDomain = '')
    {
        $moduleId = PathGuard::sanitizeSlug($moduleId, '');
        if ($moduleId === '')
            return false;
        $base = PrivateStorage::path('workspace/module-state');
        if (!is_dir($base))
            return false;
        foreach ((array) @scandir($base) as $domain) {
            if ($domain === '.' || $domain === '..' || $domain === '')
                continue;
            if ($excludeDomain !== '' && strcasecmp($domain, $excludeDomain) === 0)
                continue;
            $statePath = $base . '/' . $domain . '/' . $moduleId . '/state.json';
            if (!is_file($statePath))
                continue;
            $state = json_decode((string) @file_get_contents($statePath), true);
            if (is_array($state) && !empty($state['applied']))
                return true;
        }
        return false;
    }

    private function cleanupWithdrawnSharedModern($moduleId)
    {
        $root = $this->sharedModernModuleRoot($moduleId);
        if (!is_dir($root))
            return;
        $meta = $this->readModernMeta($root);
        if (empty($meta['withdrawn']) || !empty($meta['public']))
            return;
        if ($this->hasOtherAppliedModernStates($moduleId, ''))
            return;
        $this->removeTree($root);
    }

    private function normalizePackageEntries(array $entries)
    {
        $names = array();
        foreach ($entries as $entry)
            $names[] = (string) ($entry['name'] ?? '');
        $prefix = $this->singleRootPrefix($names);
        if ($prefix === '')
            return $entries;
        $result = array();
        foreach ($entries as $entry) {
            $name = (string) ($entry['name'] ?? '');
            if (strpos($name, $prefix . '/') === 0)
                $name = substr($name, strlen($prefix) + 1);
            if ($name === '')
                continue;
            $entry['name'] = $name;
            $result[] = $entry;
        }
        return $result;
    }

    private function singleRootPrefix(array $names)
    {
        $prefix = null;
        foreach ($names as $name) {
            $name = str_replace('\\', '/', ltrim((string) $name, '/'));
            if ($name === '' || strpos($name, '/') === false)
                return '';
            $first = explode('/', $name, 2)[0];
            if ($first === '')
                return '';
            if ($prefix === null)
                $prefix = $first;
            elseif (strcasecmp($prefix, $first) !== 0)
                return '';
        }
        return $prefix !== null ? $prefix : '';
    }

    private function assertSafeModuleApi($code)
    {
        PathGuard::assertSafeUntrustedPhp((string) $code);
    }

    private function removeTree($path)
    {
        if (!file_exists($path))
            return;
        if (is_file($path) || is_link($path)) {
            @unlink($path);
            return;
        }
        $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($it as $item) {
            if ($item->isDir() && !$item->isLink())
                @rmdir($item->getPathname());
            else
                @unlink($item->getPathname());
        }
        @rmdir($path);
    }

    public function installCatalogRelease(array $row, OfficialThemeService $source, bool $update)
    {
        $id = $row['id'];
        $root = $this->privateModernModuleRoot($id);
        $dir = PrivateStorage::ensure('catalog/' . $this->domain . '/modules');
        if ($update && !is_dir($root))
            return false;
        $lock = fopen($dir . '/' . $id . '.lock', 'c');
        if (!$lock || !flock($lock, LOCK_EX | LOCK_NB))
            throw new \RuntimeException('Modül kurulumu devam ediyor.');
        $zip = $stage = null;
        try {
            $local = $this->readModernMeta($root);
            $state = $this->readModernState($id);
            if ($update) {
                if (($local['catalogRepo'] ?? '') !== $row['repo'] || !version_compare($row['version'], $local['version'] ?? '0', '>'))
                    return false;
                if (!is_file($root . '/source.zip') || hash_file('sha256', $root . '/source.zip') !== $local['catalogHash'])
                    return false;
            } elseif (file_exists($root) || file_exists($this->sharedModernModuleRoot($id)) || isset($this->readLegacyRegistry()[$id]) || $state['applied']) {
                throw new \RuntimeException('Aynı kimlikte bir modül zaten kurulu.');
            }
            $enabled = !$update || !empty($state['applied']);
            $theme = PathGuard::sanitizeSlug($state['theme'] ?? $this->themeService->activeTheme(), '');
            if (!$theme || is_link($root))
                throw new \RuntimeException('Geçersiz hedef.');
            $zip = $source->archive($row, $dir);
            $entries = $this->normalizePackageEntries(\Zonely\MVC\Workspace\Security\ModuleUploadGuard::inspect($zip));
            $config = null;
            $paths = [];
            foreach ($entries as $entry) {
                $path = $entry['name'];
                if (strtolower($path) === 'module.json') {
                    $config = json_decode($entry['content'], true, 32, JSON_THROW_ON_ERROR);
                } elseif (preg_match('~^(site|admin|drawers)/~', $path)) {
                    $paths[] = $path;
                } elseif (!str_starts_with($path, 'api/'))
                    throw new \RuntimeException('Desteklenmeyen modül dosyası.');
            }
            if (($config['id'] ?? null) !== $id || ($config['version'] ?? null) !== $row['version'])
                throw new \RuntimeException('Modül kimliği veya sürümü uyuşmuyor.');
            foreach ((array) ($config['operations'] ?? []) as $op) {
                if (!is_array($op))
                    throw new \RuntimeException('Geçersiz işlem.');
                PathGuard::assertNoExecutablePhp((string) ($op['content'] ?? $op['replace'] ?? ''));
                $paths[] = strtolower(trim((string) ($op['scope'] ?? 'site'))) . '/' . ($op['path'] ?? '');
            }
            $stage = $dir . '/new-' . bin2hex(random_bytes(10));
            $this->installModern($zip, $stage, $row);
            $targets = [];
            if ($enabled) {
                foreach (array_unique(array_merge($paths, $state['written'] ?? [])) as $name) {
                    $target = $this->catalogTarget($name, $theme);
                    if ($update && in_array($name, $state['written'] ?? [], true) && (!isset($state['installedHashes'][$name]) || !is_file($target) || hash_file('sha256', $target) !== $state['installedHashes'][$name])) {
                        throw new \RuntimeException('Modülün yerel düzenlemeleri korundu.');
                    }
                    if (!in_array($name, $state['written'] ?? [], true) && is_file($target) && in_array($name, $paths, true)) {
                        foreach ($entries as $entry)
                            if ($entry['name'] === $name)
                                throw new \RuntimeException('Mevcut şablonun üzerine yazılamaz.');
                    }
                    $targets[$name] = $target;
                }
            }
            $backup = PrivateStorage::ensure('catalog/' . $this->domain . '/backups/' . $id . '/' . date('YmdHis') . '-' . bin2hex(random_bytes(5)));
            $stateDir = $this->modernStateRoot($id);
            if (is_dir($stateDir))
                self::snapshotTree($stateDir, $backup . '/state');
            foreach ($targets as $name => $target)
                if (is_file($target))
                    self::snapshotFile($target, $backup . '/targets/' . $name);
            $hadOld = false;
            $placed = false;
            try {
                if ($update && $enabled)
                    $this->disableModern($id);
                if ($update) {
                    if (!rename($root, $backup . '/package'))
                        throw new \RuntimeException('Yedek alınamadı.');
                    $hadOld = true;
                }
                if (!is_dir(dirname($root)) && !mkdir(dirname($root), 0770, true))
                    throw new \RuntimeException('Modül dizini oluşturulamadı.');
                if (file_exists($root) || !rename($stage, $root))
                    throw new \RuntimeException('Modül kurulamadı.');
                $placed = true;
                if ($enabled)
                    $this->applyModern($id, $theme);
            } catch (\Throwable $failure) {
                if ($placed)
                    $this->removeTree($root);
                if ($hadOld && !rename($backup . '/package', $root))
                    throw new \RuntimeException('Modül yedekten geri alınamadı.');
                if (is_dir($stateDir))
                    $this->removeTree($stateDir);
                if (is_dir($backup . '/state'))
                    self::snapshotTree($backup . '/state', $stateDir);
                foreach ($targets as $name => $target) {
                    if (is_file($backup . '/targets/' . $name))
                        self::snapshotFile($backup . '/targets/' . $name, $target);
                    elseif (is_file($target))
                        unlink($target);
                }
                throw $failure;
            }
            return $update ? true : ['installed' => true, 'module' => $id, 'version' => $row['version']];
        } finally {
            if ($zip && is_file($zip))
                @unlink($zip);
            if ($stage && is_dir($stage))
                $this->removeTree($stage);
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }

    private function catalogTarget($name, $theme)
    {
        $parts = explode('/', $name, 2);
        $dirs = ['site' => 'Views/Themes/' . $theme, 'admin' => 'Admin', 'drawers' => 'Views/Themes/Drawers'];
        if (!isset($dirs[$parts[0]], $parts[1]) || $parts[1] === '' || $parts[1] !== PathGuard::normalizeRelative($parts[1]))
            throw new \RuntimeException('Geçersiz modül yolu.');
        $path = Runtime::root() . '/Files/Templates';
        foreach (explode('/', $this->domain . '/' . $dirs[$parts[0]] . '/' . $parts[1]) as $part) {
            $path .= '/' . $part;
            if (is_link($path))
                throw new \RuntimeException('Modül hedefi bağlantı olamaz.');
        }
        return $path;
    }

    private static function snapshotFile($src, $dest)
    {
        if (!is_dir(dirname($dest)) && !mkdir(dirname($dest), 0770, true))
            throw new \RuntimeException('Yedek klasörü oluşturulamadı.');
        if (!copy($src, $dest) || !touch($dest, filemtime($src)))
            throw new \RuntimeException('Modül yedeği oluşturulamadı.');
    }

    private static function snapshotTree($src, $dest)
    {
        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($src, \FilesystemIterator::SKIP_DOTS)) as $f) {
            if ($f->isLink())
                throw new \RuntimeException('Geçersiz yedek dosyası.');
            self::snapshotFile($f->getPathname(), $dest . substr($f->getPathname(), strlen($src)));
        }
    }
}
