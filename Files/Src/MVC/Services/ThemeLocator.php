<?php
namespace Zonely\MVC\Services;

final class ThemeLocator
{
    private $root;
    private $domain;
    private $coreRoot;
    private $baseTheme;
    private $renderSnapshotDepth = 0;
    private $renderManifests = array();
    private $renderRoots = array();
    private $renderDirectories = array();
    private $scriptSnapshot = null;

    public function beginRenderSnapshot()
    {
        if ($this->renderSnapshotDepth++ === 0) {
            $this->renderManifests = array();
            $this->renderRoots = array();
            $this->renderDirectories = array();
            $this->scriptSnapshot = new \stdClass();
        }
    }

    public function endRenderSnapshot()
    {
        if ($this->renderSnapshotDepth > 0) $this->renderSnapshotDepth--;
        if ($this->renderSnapshotDepth === 0) {
            $this->renderManifests = array();
            $this->renderRoots = array();
            $this->renderDirectories = array();
            $this->scriptSnapshot = null;
        }
    }

    public function scriptSnapshotKey($root)
    {
        if ($this->renderSnapshotDepth <= 0 || !$this->isSnapshotCoreRoot($root)) return null;
        return $this->scriptSnapshot;
    }

    public function renderDirectoryExists($root)
    {
        if ($this->renderSnapshotDepth <= 0 || !is_string($root)) return is_dir($root);
        if (isset($this->renderDirectories[$root])) return true;
        $valid = is_dir($root);
        if ($valid && $this->isSnapshotCoreRoot($root)) $this->renderDirectories[$root] = true;
        return $valid;
    }

    public function renderCoreManifest($root)
    {
        if ($this->renderSnapshotDepth <= 0 || !$this->isSnapshotCoreRoot($root)) return null;
        return $this->manifestAt($root);
    }

    private function isSnapshotCoreRoot($root)
    {
        $root = rtrim(str_replace('\\', '/', (string)$root), '/');
        foreach (array('/Files/Src/Views/Themes/', '/Files/Views/Themes/') as $base) {
            $prefix = $this->root . $base;
            if (strpos($root, $prefix) === 0
                && in_array(substr($root, strlen($prefix)), array('Default', 'Norix', 'Velux', 'Brivn', 'Ovrix'), true)) return true;
        }
        return false;
    }

    public function __construct($root = null, $domain = null)
    {
        $this->root = rtrim(str_replace('\\', '/', (string)($root !== null ? $root : (defined('__ROOT__') ? __ROOT__ : dirname(__DIR__, 4)))), '/');
        $this->domain = $this->sanitizeDomain($domain !== null ? $domain : $this->requestDomain());
        if ($this->domain === '') $this->domain = 'localhost';
    }

    public function root()
    {
        return $this->root;
    }

    public function domain()
    {
        return $this->domain;
    }

    // Share the inventory only within the same discovery call. A later base
    // lookup after a separate root lookup must still see current manifests.
    private function scanCoreDirectory($root)
    {
        $score = 0;
        $strong = $rootThemes = $all = array();
        foreach ((array)@scandir($root) as $entry) {
            if ($entry === '.' || $entry === '..' || strcasecmp($entry, 'Drawers') === 0) continue;
            $slug = $this->sanitizeSlug($entry);
            if ($slug === '') continue;
            $dir = rtrim($root, '/\\') . '/' . $slug;
            if (!$this->isPlatformThemeRoot($dir, $manifest)) continue;
            $isBase = !empty($manifest['base']) || strtolower((string)($manifest['role'] ?? '')) === 'base';
            $isRoot = trim((string)($manifest['extends'] ?? '')) === '';
            $score += 1 + ($isBase ? 100 : ($isRoot ? 10 : 0));
            $all[$slug] = $slug;
            if ($isBase) $strong[$slug] = $slug;
            if ($isRoot) $rootThemes[$slug] = $slug;
        }
        return array($score, $strong, $rootThemes, $all);
    }

    private function discoverCoreRoot(&$inventory)
    {
        if ($this->coreRoot !== null) return $this->coreRoot;
        $candidates = array(
            $this->root . '/Files/Src/Views/Themes',
            $this->root . '/Files/Views/Themes',
        );
        $best = $candidates[0];
        $bestScore = -1;
        foreach ($candidates as $candidate) {
            if (!is_dir($candidate)) continue;
            $found = $this->scanCoreDirectory($candidate);
            if ($found[0] > $bestScore) {
                $bestScore = $found[0];
                $best = $candidate;
                $inventory = $found;
            }
        }
        $this->coreRoot = rtrim(str_replace('\\', '/', $best), '/');
        return $this->coreRoot;
    }

    public function coreThemesRoot()
    {
        $unused = null;
        return $this->discoverCoreRoot($unused);
    }

    public function baseThemeName()
    {
        if ($this->baseTheme !== null) return $this->baseTheme;
        $inventory = null;
        $root = $this->discoverCoreRoot($inventory);
        if ($inventory === null) {
            $inventory = is_dir($root)
                ? $this->scanCoreDirectory($root)
                : array(0, array(), array(), array());
        }
        list(, $strong, $rootThemes, $all) = $inventory;
        foreach (array($strong, $rootThemes, $all) as $set) {
            if (!$set) continue;
            natcasesort($set);
            $this->baseTheme = (string)reset($set);
            return $this->baseTheme;
        }
        throw new \RuntimeException('Platform base theme could not be resolved.');
    }

    public function activeThemeName(array $settings = null, array $cookies = null)
    {
        $base = $this->baseThemeName();
        if ($settings === null) $settings = isset($GLOBALS['getSettings']) && is_array($GLOBALS['getSettings']) ? $GLOBALS['getSettings'] : array();
        if ($cookies === null) $cookies = $_COOKIE;
        $selected = $base;
        $hasSettings = false;
        $raw = isset($settings['themename']) ? (string)$settings['themename'] : '';
        $decoded = json_decode($raw, true);

        if (is_array($decoded) && isset($decoded['domains']) && is_array($decoded['domains'])) {
            $hasSettings = true;
            $entry = isset($decoded['domains'][$this->domain]) ? $decoded['domains'][$this->domain] : null;
            if (is_array($entry)) {
                $candidate = $this->sanitizeSlug((string)($entry['selectedTheme'] ?? $entry['theme'] ?? ''));
                if ($candidate !== '') $selected = $candidate;
            } elseif (is_string($entry)) {
                $candidate = $this->sanitizeSlug($entry);
                if ($candidate !== '') $selected = $candidate;
            }
        } elseif (is_array($decoded) && !empty($decoded['selectedTheme'])) {
            $candidate = $this->sanitizeSlug((string)$decoded['selectedTheme']);
            if ($candidate !== '') {
                $root = $this->sourceRoot($candidate);
                $domainPrefix = rtrim(str_replace('\\', '/', $this->domainThemesRoot()), '/') . '/';
                $normalizedRoot = rtrim(str_replace('\\', '/', (string)$root), '/');
                if ($normalizedRoot !== '' && strpos($normalizedRoot . '/', $domainPrefix) !== 0) {
                    $selected = $candidate;
                    $hasSettings = true;
                }
            }
        }
        if (!$hasSettings && isset($cookies['selected_theme']) && (string)$cookies['selected_theme'] !== '') {
            $cookieRaw = (string)$cookies['selected_theme'];
            $cookieDecoded = json_decode($cookieRaw, true);
            $candidate = is_array($cookieDecoded) ? (string)($cookieDecoded['selectedTheme'] ?? '') : $cookieRaw;
            $candidate = $this->sanitizeSlug($candidate);
            if ($candidate !== '') $selected = $candidate;
        }
        return $this->isVisible($selected) ? $selected : $base;
    }

    public function isVisible($themeName)
    {
        return $this->sourceRoot($themeName) !== '';
    }

    public function sourceRoot($themeName)
    {
        $slug = $this->sanitizeSlug($themeName);
        if ($slug === '' || strcasecmp($slug, 'Drawers') === 0) return '';

        $domainRoot = $this->domainThemeRoot($slug);
        if ($this->isPrivateThemeRoot($domainRoot)) return $domainRoot;

        $core = $this->coreThemesRoot() . '/' . $slug;
        if ($this->isPlatformThemeRoot($core)) return $core;

        $shared = $this->sharedThemesRoot() . '/' . $slug;
        if ($this->isPublicSharedThemeRoot($shared)) return $shared;
        return '';
    }

    public function domainOverrideRoot($themeName)
    {
        $slug = $this->sanitizeSlug($themeName);
        if ($slug === '') return '';
        $root = $this->domainThemeRoot($slug);
        if (!is_dir($root)) return '';
        if ($this->isPrivateThemeRoot($root)) return '';
        return $root;
    }

    public function sharedThemesRoot()
    {
        return $this->root . '/Files/Templates/_shared/Views/Themes';
    }

    public function domainThemesRoot()
    {
        return $this->root . '/Files/Templates/' . $this->domain . '/Views/Themes';
    }

    public function domainThemeRoot($themeName)
    {
        $slug = $this->sanitizeSlug($themeName);
        return $slug === '' ? '' : $this->domainThemesRoot() . '/' . $slug;
    }

    public function manifest($themeName)
    {
        $root = $this->sourceRoot($themeName);
        if ($root === '') return array();
        return $this->manifestAt($root);
    }

    public function parentThemeName($themeName)
    {
        $slug = $this->sanitizeSlug($themeName);
        if ($slug === '') return '';

        $manifest = $this->manifest($slug);
        $parent = $this->sanitizeSlug((string)($manifest['extends'] ?? ''));
        if ($parent !== '' && strcasecmp($parent, $slug) !== 0 && $this->isVisible($parent)) {
            return $parent;
        }
        return '';
    }

    public function chainNames($themeName)
    {
        $slug = $this->sanitizeSlug($themeName);
        if ($slug === '' || !$this->isVisible($slug)) $slug = $this->baseThemeName();

        $reverse = array();
        $seen = array();
        $current = $slug;
        for ($i = 0; $i < 16 && $current !== ''; $i++) {
            $key = strtolower($current);
            if (isset($seen[$key])) break;
            $seen[$key] = true;
            $reverse[] = $current;
            $current = $this->parentThemeName($current);
        }

        return array_values(array_unique(array_reverse($reverse)));
    }

    public function readRoots($themeName)
    {
        $snapshotKey = (string)$themeName;
        if ($this->renderSnapshotDepth > 0 && isset($this->renderRoots[$snapshotKey])) {
            return $this->renderRoots[$snapshotKey];
        }
        $roots = array();
        foreach ($this->chainNames($themeName) as $name) {
            $source = $this->sourceRoot($name);

            $remote = $this->managedSharedFallbackRoot($name, $source);
            if ($remote !== '') $roots[] = $remote;

            if ($source !== '') $roots[] = $source;
            $override = $this->domainOverrideRoot($name);
            if ($override !== '') $roots[] = $override;
        }
        $roots = array_values(array_unique($roots));
        if ($this->renderSnapshotDepth > 0 && $roots) {
            $coreOnly = true;
            foreach ($roots as $root) {
                if (!$this->isSnapshotCoreRoot($root)) { $coreOnly = false; break; }
            }
            if ($coreOnly) $this->renderRoots[$snapshotKey] = $roots;
        }
        return $roots;
    }

    public function mostSpecificRoots($themeName)
    {
        return array_reverse($this->readRoots($themeName));
    }

    public function themeNameFromRoot($root)
    {
        $root = rtrim(str_replace('\\', '/', (string)$root), '/');
        if (preg_match('~/Views/Themes/([^/]+)$~', $root, $m)) return $this->sanitizeSlug((string)$m[1]);
        return '';
    }

    public function platformThemes()
    {
        $items = array();
        $root = $this->coreThemesRoot();
        if (!is_dir($root)) return $items;
        foreach ((array)@scandir($root) as $entry) {
            if ($entry === '.' || $entry === '..' || strcasecmp($entry, 'Drawers') === 0) continue;
            $slug = $this->sanitizeSlug($entry);
            if ($slug !== '' && $this->isPlatformThemeRoot($root . '/' . $slug)) $items[$slug] = $slug;
        }
        natcasesort($items);
        return array_values($items);
    }

    private function managedSharedFallbackRoot($themeName, $sourceRoot)
    {
        $slug = $this->sanitizeSlug($themeName);
        if ($slug === '' || $sourceRoot === '') return '';

        $domainRoot = rtrim(str_replace('\\', '/', $this->domainThemeRoot($slug)), '/');
        $sourceRoot = rtrim(str_replace('\\', '/', (string)$sourceRoot), '/');
        if ($domainRoot === '' || strcasecmp($domainRoot, $sourceRoot) !== 0 || !is_dir($domainRoot)) return '';

        $manifest = $this->manifestAt($domainRoot);
        $source = strtolower(trim((string)($manifest['source'] ?? '')));
        $managed = isset($manifest['managed']) && is_array($manifest['managed']) ? $manifest['managed'] : array();
        $remoteAssets = !empty($manifest['managedMarketplace'])
            && $source === 'managed'
            && !empty($managed['remoteAssets']);
        if (!$remoteAssets) return '';

        $shared = rtrim(str_replace('\\', '/', $this->sharedThemesRoot()), '/') . '/' . $slug;
        return $this->isPublicSharedThemeRoot($shared) ? $shared : '';
    }

    private function isPlatformThemeRoot($root, &$manifest = null)
    {
        if (!is_dir($root)) return false;
        $manifest = $this->manifestAt($root);
        $source = strtolower(trim((string)($manifest['source'] ?? '')));
        return !in_array($source, array('created','zip','domain','custom','managed'), true);
    }

    private function isPrivateThemeRoot($root)
    {
        if ($root === '' || !is_dir($root)) return false;
        $manifest = $this->manifestAt($root);
        if (!$manifest) return false;
        $isPublic = !empty($manifest['public']) || strtolower((string)($manifest['visibility'] ?? 'private')) === 'public';
        if ($isPublic) return false;
        $owner = strtolower(trim((string)($manifest['ownerDomain'] ?? $manifest['domain'] ?? '')));
        $source = strtolower(trim((string)($manifest['source'] ?? '')));
        return ($owner !== '' && $owner === strtolower($this->domain)) || in_array($source, array('created','zip','domain','custom','managed'), true);
    }

    private function isPublicSharedThemeRoot($root)
    {
        if (!is_dir($root)) return false;
        $manifest = $this->manifestAt($root);
        return !empty($manifest) && (!empty($manifest['public']) || strtolower((string)($manifest['visibility'] ?? '')) === 'public');
    }

    private function manifestAt($root)
    {
        $file = rtrim((string)$root, '/\\') . '/theme.json';
        $snapshot = $this->renderSnapshotDepth > 0 && $this->isSnapshotCoreRoot($root);
        if ($snapshot && array_key_exists($file, $this->renderManifests)) return $this->renderManifests[$file];
        if (!is_file($file)) return array();
        $decoded = json_decode((string)@file_get_contents($file), true);
        $manifest = is_array($decoded) ? $decoded : array();
        if ($snapshot) $this->renderManifests[$file] = $manifest;
        return $manifest;
    }

    private function sanitizeSlug($value)
    {
        $value = preg_replace('/[^A-Za-z0-9_-]/', '', trim((string)$value));
        return is_string($value) ? $value : '';
    }

    private function sanitizeDomain($domain)
    {
        $domain = trim((string)$domain);
        if (strpos($domain, ',') !== false) $domain = trim((string)explode(',', $domain)[0]);
        $domain = preg_replace('~^https?://~i', '', $domain);
        $domain = preg_replace('~^//~', '', $domain);
        $domain = preg_replace('~/.*$~', '', $domain);
        $domain = preg_replace('~:\d+$~', '', $domain);
        $domain = strtolower(preg_replace('~^www\.~i', '', $domain));
        return preg_replace('/[^a-z0-9.\-]/', '', $domain);
    }

    private function requestDomain()
    {
        if (defined('ZONELY_TENANT_DOMAIN') && (string)ZONELY_TENANT_DOMAIN !== '') return (string)ZONELY_TENANT_DOMAIN;
        if (isset($_ENV['ZONELY_TENANT_DOMAIN']) && (string)$_ENV['ZONELY_TENANT_DOMAIN'] !== '') return (string)$_ENV['ZONELY_TENANT_DOMAIN'];
        if (function_exists('getenv') && getenv('ZONELY_TENANT_DOMAIN')) return (string)getenv('ZONELY_TENANT_DOMAIN');
        return (string)($_SERVER['HTTP_HOST'] ?? ($_SERVER['SERVER_NAME'] ?? 'localhost'));
    }
}
