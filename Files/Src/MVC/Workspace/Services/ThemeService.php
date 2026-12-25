<?php
namespace Zonely\MVC\Workspace\Services;
require_once __DIR__.'/ThemeShowcase.php';
require_once __DIR__.'/../../I18n/Runtime.php';


use Zonely\MVC\Workspace\Core\Runtime;
use Zonely\MVC\Workspace\Security\PathGuard;
use Zonely\MVC\Workspace\Security\PrivateStorage;
use Zonely\MVC\Workspace\Security\ZipGuard;
use Zonely\MVC\Services\ThemeLocator;

final class ThemeService
{
    private $root;
    private $themesRoot;
    private $domain;
    private $domainThemesRoot;
    private $sharedThemesRoot;
    private $locator;

    public function __construct()
    {
        $this->root = Runtime::root();
        $this->domain = Runtime::domain();
        if ($this->domain === '') $this->domain = 'localhost';

        $this->locator = new ThemeLocator($this->root, $this->domain);
        $this->themesRoot = $this->locator->coreThemesRoot();
        if (!is_dir($this->themesRoot)) {
            throw new \RuntimeException('Core themes directory was not found.');
        }

        $this->sharedThemesRoot = $this->locator->sharedThemesRoot();
        $this->domainThemesRoot = $this->locator->domainThemesRoot();
    }

    public function activeTheme()
    {
        return $this->locator->activeThemeName(Runtime::settings(), $_COOKIE);
    }

    public function baseTheme()
    {
        return $this->locator->baseThemeName();
    }

    public function listThemes()
    {
        $registry = $this->readRegistry();
        $sharedRegistry = $this->readSharedRegistry();
        $active = $this->activeTheme();
        $slugs = array();

        foreach ((array) @scandir($this->themesRoot) as $entry) {
            if ($entry === '.' || $entry === '..' || strcasecmp($entry, 'Drawers') === 0) continue;
            $slug = PathGuard::sanitizeSlug($entry, '');
            if ($slug !== '' && $this->isSharedCoreTheme($slug)) $slugs[$slug] = 'core';
        }

        foreach (is_dir($this->sharedThemesRoot) ? (array) @scandir($this->sharedThemesRoot) : [] as $entry) {
            if ($entry === '.' || $entry === '..' || strcasecmp($entry, 'Drawers') === 0) continue;
            $slug = PathGuard::sanitizeSlug($entry, '');
            if ($slug !== '' && $this->isPublishedSharedTheme($slug, $sharedRegistry)) $slugs[$slug] ??= 'shared';
        }

        foreach (is_dir($this->domainThemesRoot) ? (array) @scandir($this->domainThemesRoot) : [] as $entry) {
            if ($entry === '.' || $entry === '..' || strcasecmp($entry, 'Drawers') === 0) continue;
            $slug = PathGuard::sanitizeSlug($entry, '');
            if ($slug === '') continue;
            $full = $this->domainThemesRoot . '/' . $slug;
            if (!is_dir($full)) continue;
            if ($this->isPrivateDomainTheme($slug, $registry)) {
                $slugs[$slug] = 'domain';
            }
        }

        foreach ($registry as $slug => $meta) {
            $safe = PathGuard::sanitizeSlug($slug, '');
            if ($safe === '') continue;
            if ($this->isPrivateDomainTheme($safe, $registry)) $slugs[$safe] = 'domain';
            elseif ($this->isPublishedSharedTheme($safe, $sharedRegistry)) $slugs[$safe] ??= 'shared';
        }

        $uniqueSlugs = array();
        $priority = ['shared' => 0, 'core' => 1, 'domain' => 2];
        foreach ($slugs as $slug => $origin) {
            $key = strtolower($slug);
            $existing = $uniqueSlugs[$key] ?? null;
            if ($existing === null || $priority[$origin] > $priority[$existing[1]]) {
                $uniqueSlugs[$key] = [$slug, $origin];
            }
        }
        foreach (['orbix' => 'veyra', 'astromo' => 'kestrel'] as $legacy => $replacement) {
            if (isset($uniqueSlugs[$replacement], $uniqueSlugs[$legacy])
                && $uniqueSlugs[$legacy][1] !== 'domain'
                && strcasecmp($uniqueSlugs[$legacy][0], $active) !== 0
            ) unset($uniqueSlugs[$legacy]);
        }
        $slugs = array_column($uniqueSlugs, 1, 0);

        $publicPreviews = array();
        $publicCatalog = $this->root.'/Files/Controllers/ControllersAll.php';
        if (is_file($publicCatalog)) {
            if (!function_exists('p2_load_ZonelyThemeCatalog')) { $__p2Unit = '@boot'; require $publicCatalog; }
            \p2_load_ZonelyThemeCatalog();
            try {
                $previewLocale = \ZonelyThemeCatalog::requestLocale();
                foreach ((new \ZonelyThemeCatalog($this->root, '/Files/Api/public-themes.php', $previewLocale))->themes() as $publicTheme) {
                    $publicPreviews[strtolower($publicTheme['id'])] = $publicTheme;
                }
            } catch (\InvalidArgumentException $ignore) {}
        }
        $items = array();
        foreach ($slugs as $slug => $origin) {
            if (strcasecmp($slug, 'Drawers') === 0) continue;
            if ($origin === 'domain') {
                $root = $this->domainThemesRoot . '/' . $slug;
                $meta = array_merge($this->readThemeManifest($root), isset($registry[$slug]) && is_array($registry[$slug]) ? $registry[$slug] : array());
            } elseif ($origin === 'shared') {
                $root = $this->sharedThemesRoot . '/' . $slug;
                $meta = array_merge($this->readThemeManifest($root), isset($sharedRegistry[$slug]) && is_array($sharedRegistry[$slug]) ? $sharedRegistry[$slug] : array());
                if (isset($registry[$slug]) && is_array($registry[$slug]) && strcasecmp((string)($registry[$slug]['ownerDomain'] ?? $registry[$slug]['domain'] ?? ''), $this->domain) === 0) {
                    $meta = array_merge($meta, $registry[$slug]);
                }
            } else {
                $root = $this->themesRoot . '/' . $slug;
                $meta = $this->readThemeManifest($root);
            }
            if (!is_dir($root)) continue;

            if ($origin !== 'core') {
                $domainPreviewRoot = $this->domainThemesRoot . '/' . $slug;
                if (is_dir($domainPreviewRoot)) {
                    $domainPreviewMeta = $this->readThemeManifest($domainPreviewRoot);
                    $domainPreviewOwner = (string)($domainPreviewMeta['ownerDomain'] ?? $domainPreviewMeta['domain'] ?? '');
                    $domainPreviewSource = strtolower(trim((string)($domainPreviewMeta['source'] ?? '')));
                    if (($domainPreviewOwner !== '' && strcasecmp($domainPreviewOwner, $this->domain) === 0) || in_array($domainPreviewSource, array('created','zip','domain','custom'), true)) {
                        $this->migrateLegacyPreviewFiles($domainPreviewRoot);
                    }
                }
                $this->migrateLegacyPreviewFiles($root);
            }
            $stats = $this->effectiveDirectoryStats($slug, $origin === 'domain');
            $previews = $this->discoverPreviews($slug, $meta, $origin === 'domain');
            $description = (string)($meta['description'] ?? '');
            if ($origin !== 'domain' && isset($publicPreviews[strtolower($slug)])) {
                $publicTheme = $publicPreviews[strtolower($slug)];
                $previews = array('light'=>$publicTheme['previewLight'], 'dark'=>$publicTheme['previewDark']);
                foreach (['light', 'dark'] as $mode) {
                    if (!empty($meta[$mode === 'light' ? 'previewLightRemoved' : 'previewDarkRemoved'])) continue;
                    $previews[$mode] = ThemeShowcase::url($slug, $mode) ?? $previews[$mode];
                }
                if (is_array($meta['localizedDescriptions'] ?? null)) {
                    $description = $publicTheme['description'];
                }
            }
            $supports = isset($meta['supports']) && is_array($meta['supports']) ? $meta['supports'] : array();
            $rawCategory = strtolower(trim((string) (isset($meta['category']) ? $meta['category'] : (isset($meta['scope']) ? $meta['scope'] : 'digital'))));
            if (in_array($rawCategory, array('game', 'games', 'oyun'), true)) $category = 'game';
            elseif (in_array($rawCategory, array('smm', 'smm-panel', 'smmpanel'), true)) $category = 'smm';
            elseif (in_array($rawCategory, array('admin', 'admincp', 'admin_cp', 'management'), true)) $category = 'admincp';
            elseif (in_array($rawCategory, array('other', 'module', 'addon'), true)) $category = 'other';
            else $category = 'digital';

            $ownerDomain = (string)($meta['ownerDomain'] ?? $meta['domain'] ?? '');
            $platformTheme = $origin === 'core' || (
                $origin === 'shared' && $ownerDomain === '' && class_exists(OfficialThemeService::class)
                && (new OfficialThemeService())->verifiedSharedInstall($slug, (string) ($meta['version'] ?? ''))
            );
            $isPublic = $platformTheme || $origin === 'shared';
            $managedMarketplace = !empty($meta['managedMarketplace']) || strtolower(trim((string)($meta['source'] ?? ''))) === 'managed';
            $canManage = !$managedMarketplace && ($origin === 'domain' || ($origin === 'shared' && $ownerDomain !== '' && strcasecmp($ownerDomain, $this->domain) === 0));

            $items[] = array(
                'id' => $slug,
                'name' => isset($meta['name']) && $meta['name'] !== '' ? (string) $meta['name'] : $slug,
                'version' => isset($meta['version']) ? (string) $meta['version'] : '1.0.0',
                'author' => isset($meta['author']) ? (string) $meta['author'] : '',
                'description' => $description,
                'source' => isset($meta['source']) ? (string) $meta['source'] : ($origin === 'core' ? 'filesystem' : $origin),
                'createdAt' => isset($meta['createdAt']) ? (string) $meta['createdAt'] : null,
                'updatedAt' => isset($meta['updatedAt']) ? (string) $meta['updatedAt'] : null,
                'active' => strcasecmp($slug, $active) === 0,
                'files' => $stats['files'],
                'size' => $stats['size'],
                'preview' => $previews['light'] !== '' ? $previews['light'] : $previews['dark'],
                'previewLight' => $previews['light'],
                'previewDark' => $previews['dark'],
                'category' => $category,
                'scope' => $category,
                'isPublic' => $isPublic,
                'visibility' => $isPublic ? 'public' : 'private',
                'supports' => array(
                    'light' => array_key_exists('light', $supports) ? (bool) $supports['light'] : true,
                    'dark' => array_key_exists('dark', $supports) ? (bool) $supports['dark'] : true,
                ),
                'extends' => isset($meta['extends']) ? PathGuard::sanitizeSlug((string) $meta['extends'], '') : '',
                'assetMode' => strtolower(trim((string)($meta['assetMode'] ?? 'php-static'))) === 'inline' ? 'inline' : 'php-static',
                'protected' => !$canManage,
                'domainScoped' => $origin === 'domain',
                'sharedPublic' => $origin === 'shared',
                'platformTheme' => $platformTheme,
                'ownerDomain' => $ownerDomain,
                'canManage' => $canManage,
                'managedMarketplace' => $managedMarketplace,
            );
        }

        usort($items, function ($a, $b) {
            if (!empty($a['active']) !== !empty($b['active'])) return !empty($a['active']) ? -1 : 1;
            return strcasecmp((string) $a['name'], (string) $b['name']);
        });

        $createdCount = 0;
        foreach ($registry as $slug => $meta) {
            if (!is_array($meta)) continue;
            $owner = (string)($meta['ownerDomain'] ?? $meta['domain'] ?? '');
            if ($owner !== '' && strcasecmp($owner, $this->domain) !== 0) continue;
            if (strcasecmp((string)($meta['source'] ?? ''), 'created') === 0) $createdCount++;
        }

        return array(
            'themes' => $items,
            'active' => $active,
            'createdCount' => $createdCount,
            'createLimit' => 0,
            'createRemaining' => null,
            'domain' => $this->domain,
        );
    }

    public function select($theme)
    {
        $theme = PathGuard::sanitizeSlug($theme, '');
        if ($theme === '' || strcasecmp($theme, 'Drawers') === 0 || !$this->themeExists($theme)) {
            throw new \InvalidArgumentException('Theme not found.');
        }
        if (class_exists('Zonely\MVC\Workspace\Services\ThemeMarketplaceService')) {
            $marketplace = new ThemeMarketplaceService();
            if (!$marketplace->canUseTheme($theme, $this)) {
                throw new \RuntimeException(\mvc_i18n_label('ui_36bd4451a1a1b6da'));
            }
        }
        $db = Runtime::database();
        if (!$db) throw new \RuntimeException('Database connection is not available.');

        $settings = Runtime::settings();
        $raw = isset($settings['themename']) ? (string) $settings['themename'] : '';
        $payload = json_decode($raw, true);
        if (!is_array($payload)) $payload = array();
        if (!isset($payload['domains']) || !is_array($payload['domains'])) $payload['domains'] = array();
        $payload['domains'][$this->domain] = array(
            'selectedTheme' => $theme,
            'updatedAt' => date('c'),
        );
        unset($payload['selectedTheme']);
        $settingsValue = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $settingsId = isset($settings['id']) ? (int) $settings['id'] : 0;
        if ($settingsId < 1) {
            $settingsQuery = $db->query('SELECT id FROM settings ORDER BY id DESC LIMIT 1');
            $settingsId = $settingsQuery ? (int) $settingsQuery->fetchColumn() : 0;
        }
        if ($settingsId < 1) throw new \RuntimeException('Settings record is not available.');

        $stmt = $db->prepare('UPDATE settings SET themename = ? WHERE id = ?');
        $stmt->execute(array($settingsValue, $settingsId));
        if (!isset($GLOBALS['getSettings']) || !is_array($GLOBALS['getSettings'])) $GLOBALS['getSettings'] = array();
        $GLOBALS['getSettings']['themename'] = $settingsValue;

        $cookieValue = json_encode(array('selectedTheme' => $theme), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if (!headers_sent()) {
            @setcookie('selected_theme', $cookieValue, array(
                'expires' => time() + 31536000,
                'path' => '/',
                'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                'httponly' => false,
                'samesite' => 'Lax',
            ));
        }
        $_COOKIE['selected_theme'] = $cookieValue;
        return array('selected' => $theme, 'active' => $theme);
    }

    public function create($name, $baseTheme = '', array $meta = array())
    {
        $slug = PathGuard::sanitizeSlug($name, '');
        if ($slug === '') throw new \InvalidArgumentException('Theme name is required.');
        if (strlen($slug) > 64) throw new \InvalidArgumentException('Theme name is too long.');
        if (strcasecmp($slug, 'Drawers') === 0) throw new \InvalidArgumentException('Reserved theme name.');
        if ($this->themeExists($slug)) throw new \RuntimeException('A theme with this name already exists for this site.');

        $isPublic = false;
        if ($isPublic && ($this->isSharedCoreTheme($slug) || $this->isPublishedSharedTheme($slug))) {
            throw new \RuntimeException('A public theme with this name already exists.');
        }

        $baseTheme = PathGuard::sanitizeSlug($baseTheme, '');
        if ($baseTheme === '') $baseTheme = $this->baseTheme();
        if (!$this->themeExists($baseTheme)) throw new \RuntimeException('Base theme not found.');

        $lockRoot = PrivateStorage::ensure('workspace/archive-locks');
        $lock = @fopen($lockRoot . '/theme-create-' . hash('sha256', $this->domain) . '.lock', 'c+');
        if (!is_resource($lock) || !@flock($lock, LOCK_EX)) {
            if (is_resource($lock)) @fclose($lock);
            throw new \RuntimeException('Theme creation is currently busy.');
        }

        $destination = ($isPublic ? $this->sharedThemesRoot : $this->domainThemesRoot) . '/' . $slug;
        $createdDestination = false;
        try {
            $registry = $this->readRegistry();
            $createdDestination = true;
            if (!is_dir($destination) && !@mkdir($destination, 0775, true) && !is_dir($destination)) {
                throw new \RuntimeException('Theme directory could not be created.');
            }
            $this->copyEffectiveTheme($baseTheme, $destination);

            foreach (array('Pages', 'Navigations', 'Styles', 'Scripts', 'Icons') as $directory) {
                $path = $destination . '/' . $directory;
                if (!is_dir($path) && !@mkdir($path, 0775, true) && !is_dir($path)) {
                    throw new \RuntimeException('Theme directory could not be created: ' . $directory);
                }
            }
            foreach (array('Styles/theme.php', 'Scripts/theme.php', 'Icons/theme.php') as $assetFile) {
                $path = $destination . '/' . $assetFile;
                if (!is_file($path) && @file_put_contents($path, '', LOCK_EX) === false) {
                    throw new \RuntimeException('Theme asset source could not be initialized: ' . $assetFile);
                }
            }
            $this->ensureStandaloneAssetSnapshot($destination, $baseTheme);
            $baseMeta = $this->themeMeta($baseTheme);
            $version = trim((string) (isset($meta['version']) ? $meta['version'] : ''));
            $themeMeta = array(
                'id' => $slug,
                'name' => trim((string) $name),
                'version' => $version !== '' ? $version : (string) (isset($baseMeta['version']) ? $baseMeta['version'] : '1.0.0'),
                'author' => trim((string) (isset($meta['author']) ? $meta['author'] : (isset($baseMeta['author']) ? $baseMeta['author'] : ''))),
                'description' => trim((string) (isset($meta['description']) ? $meta['description'] : '')),
                'category' => (string) (isset($baseMeta['category']) ? $baseMeta['category'] : 'digital'),
                'public' => $isPublic,
                'visibility' => $isPublic ? 'public' : 'private',
                'supports' => array(
                    'light' => array_key_exists('supports_light', $meta) ? (bool) $meta['supports_light'] : true,
                    'dark' => array_key_exists('supports_dark', $meta) ? (bool) $meta['supports_dark'] : true,
                ),
                'previewLight' => (string) (isset($baseMeta['previewLight']) ? $baseMeta['previewLight'] : ''),
                'previewDark' => (string) (isset($baseMeta['previewDark']) ? $baseMeta['previewDark'] : ''),
                'extends' => '',
                'source' => 'created',
                'storageMode' => 'standalone',
                'assetMode' => 'php-static',
                'starterTheme' => $baseTheme,
                'baseTheme' => $baseTheme,
                'domain' => $this->domain,
                'ownerDomain' => $this->domain,
                'shared' => $isPublic,
                'createdAt' => date('c'),
                'updatedAt' => date('c'),
            );
            $this->writeThemeManifest($slug, $themeMeta, $isPublic ? 'shared' : 'domain');
            $this->writeMeta($slug, $themeMeta);
            if ($isPublic) $this->writeSharedMeta($slug, $themeMeta);
            return array('theme' => $slug, 'createdCount' => null, 'createLimit' => 0, 'domain' => $this->domain, 'public' => $isPublic);
        } catch (\Throwable $e) {
            if ($createdDestination && is_dir($destination)) $this->removeTree($destination);
            throw $e;
        } finally {
            @flock($lock, LOCK_UN);
            @fclose($lock);
        }
    }

    public function installZip($zipPath, $name, array $meta = array())
    {
        if (!is_file($zipPath) || (int) @filesize($zipPath) > 30 * 1024 * 1024) {
            throw new \RuntimeException('Theme ZIP cannot exceed 30 MB.');
        }
        $guard = new ZipGuard(3000, 30 * 1024 * 1024, 12 * 1024 * 1024, 30 * 1024 * 1024);
        $allowed = array('php', 'tpl', 'css', 'js', 'json', 'xml', 'yml', 'yaml', 'png', 'jpg', 'jpeg', 'webp', 'gif', 'avif', 'svg', 'ico', 'woff', 'woff2', 'ttf', 'otf', 'eot', 'txt', 'md');
        $entries = $guard->inspect($zipPath, $allowed, true);
        if (empty($entries)) throw new \RuntimeException('Theme ZIP is empty.');

        $prefix = $this->detectSingleRootPrefix($entries);
        $manifest = array();
        foreach ($entries as $entry) {
            $manifestPath = $entry['name'];
            if ($prefix !== '' && strpos($manifestPath, $prefix . '/') === 0) $manifestPath = substr($manifestPath, strlen($prefix) + 1);
            if (strcasecmp($manifestPath, 'theme.json') === 0) {
                $decoded = json_decode((string) $entry['content'], true);
                if (!is_array($decoded)) throw new \RuntimeException('theme.json is not valid JSON.');
                $manifest = $decoded;
                break;
            }
        }

        $requestedName = trim((string) $name);
        if ($requestedName === '') $requestedName = trim((string) (isset($manifest['id']) ? $manifest['id'] : (isset($manifest['name']) ? $manifest['name'] : '')));
        $slug = PathGuard::sanitizeSlug($requestedName, '');
        if ($slug === '') throw new \InvalidArgumentException('Theme name or theme.json id is required.');
        $manifestPublic = array_key_exists('public', $manifest)
            ? (bool) $manifest['public']
            : (strtolower(trim((string)($manifest['visibility'] ?? 'private'))) === 'public');

        $isManagedArchive = !empty($manifest['managedMarketplace']) || strtolower(trim((string)($manifest['source'] ?? ''))) === 'managed';
        if ($isManagedArchive) {
            if (!class_exists('Zonely\\MVC\\Workspace\\Services\\ThemeProtectionService')
                || !(new ThemeProtectionService($this->domain))->verifyManagedManifest($manifest, true)) {
                throw new \RuntimeException(\mvc_i18n_label('ui_24b698c6d49e87cd'));
            }
            $manifestPublic = false;
        }

        $isPublicRequested = $manifestPublic;
        $updatingOwnedShared = false;
        $updatingOwnedPrivate = false;
        if ($this->themeExists($slug)) {
            if ($isPublicRequested && $this->isPublishedSharedTheme($slug)) {
                $sharedRegistry = $this->readSharedRegistry();
                $sharedMeta = isset($sharedRegistry[$slug]) && is_array($sharedRegistry[$slug])
                    ? $sharedRegistry[$slug]
                    : $this->readThemeManifest($this->sharedThemesRoot . '/' . $slug);
                $owner = (string)($sharedMeta['ownerDomain'] ?? $sharedMeta['domain'] ?? '');
                $updatingOwnedShared = $owner !== '' && strcasecmp($owner, $this->domain) === 0;
            }

            if (!$updatingOwnedShared && is_dir($this->domainThemesRoot . '/' . $slug)) {
                $localRegistry = $this->readRegistry();
                $localMeta = isset($localRegistry[$slug]) && is_array($localRegistry[$slug])
                    ? $localRegistry[$slug]
                    : $this->readThemeManifest($this->domainThemesRoot . '/' . $slug);
                $owner = (string)($localMeta['ownerDomain'] ?? $localMeta['domain'] ?? $this->domain);
                $localManaged = !empty($localMeta['managedMarketplace']) || strtolower(trim((string)($localMeta['source'] ?? ''))) === 'managed';
                $updatingOwnedPrivate = $isManagedArchive
                    ? $localManaged
                    : ($owner === '' || strcasecmp($owner, $this->domain) === 0);
            }

            $managedPublicShadow = $isManagedArchive && $this->isPublishedSharedTheme($slug);
            if (!$updatingOwnedShared && !$updatingOwnedPrivate && !$managedPublicShadow) {
                throw new \RuntimeException('A theme with this name already exists for this site.');
            }
        }

        $normalized = array();
        $normalizedSeen = array();
        $themeContentFiles = 0;
        foreach ($entries as $entry) {
            $path = $entry['name'];
            if ($prefix !== '' && strpos($path, $prefix . '/') === 0) $path = substr($path, strlen($prefix) + 1);
            if ($path === '' || strcasecmp($path, 'theme.json') === 0) continue;
            if (preg_match('~^(?:MVC|Admin|Drawers|Controllers|Api|Middlewares)(?:/|$)~i', $path)) {
                throw new \RuntimeException('Theme ZIP cannot write outside the theme view structure.');
            }
            $isPreview = (bool) preg_match('~^(?:preview|screenshot)(?:-(?:light|dark))?\.(?:png|jpe?g|webp|avif)$~i', $path);
            if (!$isPreview && !preg_match('~^(?:Pages|Navigations|Scripts|Styles|Icons|AdminCP|Runtime)(?:/|$)~', $path)) {
                throw new \RuntimeException('Unexpected theme path: ' . $path);
            }

            $content = (string) $entry['content'];
            $externalPath = PathGuard::normalizeRelative($path);
            $externalExtension = strtolower((string) pathinfo($externalPath, PATHINFO_EXTENSION));

            if ($externalExtension === 'tpl' && preg_match('~^(?:Pages|Navigations|Scripts|Styles|AdminCP|Runtime)(?:/|$)~i', $externalPath)) {
                $path = preg_replace('/\.tpl$/i', '.php', $externalPath);
                $content = $this->stripLegacySectionMarkers($content);
            } else {
                $path = $externalPath;
            }

            $key = strtolower($path);
            if (isset($normalizedSeen[$key])) {
                throw new \RuntimeException('Theme ZIP contains duplicate template paths after SFTP conversion: ' . $path);
            }
            $normalizedSeen[$key] = true;

            $extension = strtolower((string) pathinfo($path, PATHINFO_EXTENSION));
            if ($extension === 'svg'
                && preg_match('~<(?:script|iframe|object|embed|foreignObject)\b|\bon[a-z]+\s*=|javascript\s*:|data\s*:\s*text/html~i', $content)) {
                throw new \RuntimeException('Unsafe SVG content detected: ' . $path);
            }
            if (preg_match('~^(?:Pages|Navigations|Scripts|Styles|AdminCP|Runtime)(?:/|$)~i', $path)) {
                PathGuard::assertSafeUploadContent($path, $content, 'theme');
            }
            if (preg_match('~^(?:Pages|Navigations|Scripts|Styles)(?:/|$)~', $path)) {
                $themeContentFiles++;
            }
            $normalized[] = array('name' => $path, 'content' => $content);
        }
        if (empty($normalized)) {
            throw new \RuntimeException('Theme ZIP does not contain any theme files.');
        }
        if ($themeContentFiles < 1) {
            throw new \RuntimeException('Theme ZIP must contain at least one Pages/Navigations/Scripts/Styles file; theme.json, previews or icons alone are not a theme.');
        }

        $roots = array();
        foreach ($normalized as $entry) {
            $first = explode('/', $entry['name'], 2);
            $roots[$first[0]] = true;
        }
        if (empty($manifest)) {
            foreach (array('Pages', 'Scripts', 'Styles') as $requiredRoot) {
                if (empty($roots[$requiredRoot])) throw new \RuntimeException('Theme ZIP is missing required directory: ' . $requiredRoot);
            }
        }

        $stagingRoot = PrivateStorage::ensure('workspace/theme-staging/' . $this->domain);
        $staging = $stagingRoot . '/' . $slug . '-' . bin2hex(random_bytes(6));
        if (!@mkdir($staging, 0770, true)) throw new \RuntimeException('Theme staging directory could not be created.');

        try {
            foreach (array('Pages', 'Navigations', 'Scripts', 'Styles', 'Icons', 'AdminCP', 'Runtime') as $directory) {
                if (!is_dir($staging . '/' . $directory)) @mkdir($staging . '/' . $directory, 0770, true);
            }
            foreach ($normalized as $entry) {
                $target = PathGuard::joinInside($staging, $entry['name']);
                $dir = dirname($target);
                if (!is_dir($dir) && !@mkdir($dir, 0770, true) && !is_dir($dir)) throw new \RuntimeException('Theme directory could not be created.');
                if (@file_put_contents($target, $entry['content'], LOCK_EX) === false) throw new \RuntimeException('Theme file could not be written: ' . $entry['name']);
            }

            $isPublic = $isPublicRequested;
            if ($isPublic && $this->isSharedCoreTheme($slug)) throw new \RuntimeException('A platform theme with this name already exists.');
            if ($isPublic && $this->isPublishedSharedTheme($slug) && !$updatingOwnedShared) throw new \RuntimeException('A public theme with this name already exists.');
            $destination = ($isPublic ? $this->sharedThemesRoot : $this->domainThemesRoot) . '/' . $slug;
            if (($updatingOwnedShared || $updatingOwnedPrivate) && is_dir($destination)) {
                $this->removeTree($destination);
            }
            if (!is_dir(dirname($destination)) && !@mkdir(dirname($destination), 0775, true) && !is_dir(dirname($destination))) {
                throw new \RuntimeException('Theme directory could not be created.');
            }
            if (!@rename($staging, $destination)) {
                $this->copyTree($staging, $destination);
                $this->removeTree($staging);
            }

            $version = trim((string) (isset($meta['version']) ? $meta['version'] : ''));
            $author = trim((string) (isset($meta['author']) ? $meta['author'] : ''));
            $description = trim((string) (isset($meta['description']) ? $meta['description'] : ''));
            $manifestSupports = isset($manifest['supports']) && is_array($manifest['supports']) ? $manifest['supports'] : array();
            $themeMeta = array_merge($manifest, array(
                'id' => $slug,
                'name' => trim((string) (isset($manifest['name']) ? $manifest['name'] : $requestedName)),
                'version' => $version !== '' ? $version : trim((string) (isset($manifest['version']) ? $manifest['version'] : '1.0.0')),
                'author' => $author !== '' ? $author : trim((string) (isset($manifest['author']) ? $manifest['author'] : '')),
                'description' => $description !== '' ? $description : trim((string) (isset($manifest['description']) ? $manifest['description'] : '')),
                'public' => $isPublic,
                'visibility' => $isPublic ? 'public' : 'private',
                'supports' => array(
                    'light' => array_key_exists('supports_light', $meta) ? (bool) $meta['supports_light'] : (bool) (isset($manifestSupports['light']) ? $manifestSupports['light'] : true),
                    'dark' => array_key_exists('supports_dark', $meta) ? (bool) $meta['supports_dark'] : (bool) (isset($manifestSupports['dark']) ? $manifestSupports['dark'] : true),
                ),
                'extends' => $isManagedArchive ? '' : PathGuard::sanitizeSlug((string) (isset($manifest['extends']) ? $manifest['extends'] : ''), ''),
                'source' => $isManagedArchive ? 'managed' : 'zip',
                'storageMode' => $isManagedArchive ? (!empty($manifest['managed']['remoteAssets']) ? 'managed-remote' : 'standalone') : (trim((string) (isset($manifest['extends']) ? $manifest['extends'] : '')) !== '' ? 'overlay' : 'standalone'),
                'assetMode' => strtolower(trim((string)($manifest['assetMode'] ?? ''))) === 'inline' ? 'inline' : 'php-static',
                'domain' => $this->domain,
                'ownerDomain' => $isManagedArchive
                    ? (string)($manifest['managed']['ownerDomain'] ?? $manifest['ownerDomain'] ?? '')
                    : $this->domain,
                'shared' => $isPublic,
                'managedMarketplace' => $isManagedArchive,
                'sourceVisible' => $isManagedArchive ? false : (array_key_exists('sourceVisible', $manifest) ? (bool)$manifest['sourceVisible'] : true),
                'createdAt' => date('c'),
                'updatedAt' => date('c'),
            ));
            $this->writeThemeManifest($slug, $themeMeta, $isPublic ? 'shared' : 'domain');
            $this->writeMeta($slug, $themeMeta);
            if ($isPublic) $this->writeSharedMeta($slug, $themeMeta);
        } catch (\Throwable $e) {
            if (is_dir($staging)) $this->removeTree($staging);
            throw $e;
        }
        return array('theme' => $slug, 'files' => count($normalized), 'domain' => $this->domain, 'public' => $isPublic);
    }

    public function exportZip($theme)
    {
        $theme = PathGuard::sanitizeSlug($theme, '');
        if ($theme === '' || strcasecmp($theme, 'Drawers') === 0 || !$this->themeExists($theme)) {
            throw new \RuntimeException('Theme not found.');
        }
        $downloadAllowed = false;
        foreach ((array)($this->listThemes()['themes'] ?? array()) as $themeRow) {
            if (!is_array($themeRow) || strcasecmp((string)($themeRow['id'] ?? ''), $theme) !== 0) continue;
            $downloadAllowed = !empty($themeRow['platformTheme']) || !empty($themeRow['canManage']);
            break;
        }
        if (!$downloadAllowed) throw new \RuntimeException(\mvc_i18n_label('ui_e711602169f9f0a2'));
        if (!class_exists('ZipArchive')) throw new \RuntimeException('ZIP support is not available.');

        $exportRoot = PrivateStorage::ensure('workspace/theme-exports/' . $this->domain);
        foreach ((array) @glob($exportRoot . '/*.zip') as $oldExport) {
            if (is_file($oldExport) && (int) @filemtime($oldExport) < time() - 3600) @unlink($oldExport);
        }
        $lockRoot = PrivateStorage::ensure('workspace/archive-locks');
        $lock = @fopen($lockRoot . '/theme-' . hash('sha256', $this->domain . '|' . $theme) . '.lock', 'c+');
        if (!is_resource($lock)) throw new \RuntimeException('Theme ZIP lock could not be created.');
        if (!@flock($lock, LOCK_EX | LOCK_NB)) {
            @fclose($lock);
            throw new \RuntimeException('A ZIP is already being prepared for this theme.');
        }

        $zipPath = $exportRoot . '/' . $theme . '-' . bin2hex(random_bytes(6)) . '.zip';
        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            @flock($lock, LOCK_UN);
            @fclose($lock);
            throw new \RuntimeException('Theme ZIP could not be created.');
        }

        try {
            try {
                if (class_exists('ZonelyTemplateManager')) {
                    $manager = new \ZonelyTemplateManager(Runtime::root());
                    if (method_exists($manager, 'syncChangedMirrorTemplates')) {
                        $manager->syncChangedMirrorTemplates($this->domain, $theme, 'site', 2000);
                    }
                }
            } catch (\Throwable $ignore) {
            }

            $files = $this->effectiveThemeFiles($theme);
            $totalBytes = 0;
            $fileCount = 0;
            foreach ($files as $relative => $filePath) {
                if (strcasecmp($relative, 'theme.json') === 0 || !is_file($filePath) || is_link($filePath)) continue;
                $totalBytes += (int) @filesize($filePath);
                $fileCount++;
                if ($fileCount > 5000 || $totalBytes > 30 * 1024 * 1024) throw new \RuntimeException('Theme ZIP is limited to 30 MB and 5000 files.');

                $archive = $this->themeArchiveEntry($theme, $relative, $filePath);
                $entryName = $theme . '/' . $archive['name'];
                if (array_key_exists('content', $archive)) {
                    if (!$zip->addFromString($entryName, (string)$archive['content'])) {
                        throw new \RuntimeException('A theme template could not be added to the ZIP.');
                    }
                } else {
                    if (!$zip->addFile($filePath, $entryName)) {
                        throw new \RuntimeException('A theme file could not be added to the ZIP.');
                    }
                }
            }

            $meta = array_merge($this->themeMeta($theme), array('id' => $theme, 'domain' => $this->domain, 'exportedAt' => date('c')));
            $zip->addFromString($theme . '/theme.json', json_encode($meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
            $zip->close();
            $zip = null;
            if (!is_file($zipPath) || (int) @filesize($zipPath) > 30 * 1024 * 1024) throw new \RuntimeException('Generated theme ZIP cannot exceed 30 MB.');
        } catch (\Throwable $e) {
            if ($zip instanceof \ZipArchive) @$zip->close();
            @unlink($zipPath);
            @flock($lock, LOCK_UN);
            @fclose($lock);
            throw $e;
        } finally {
            if ($zip instanceof \ZipArchive) @$zip->close();
        }
        return array('path' => $zipPath, 'name' => $theme . '-' . date('Ymd-His') . '.zip', 'lock' => $lock);
    }

    public function removeCreatorPreview($theme, $mode, $expected)
    {
        $theme = PathGuard::sanitizeSlug($theme, '');
        $mode = $mode === 'dark' ? 'dark' : 'light';
        $key = $mode === 'dark' ? 'previewDark' : 'previewLight';
        $flag = $key . 'Removed';
        $row = null;
        foreach ((array) ($this->listThemes()['themes'] ?? array()) as $item) {
            if (is_array($item) && ($item['id'] ?? '') === $theme) { $row = $item; break; }
        }
        if (!$row || empty($row['canManage']) || !empty($row['platformTheme'])) throw new \RuntimeException('Tema sahibi yetkisi gereklidir.', 403);
        $meta = $this->themeMeta($theme);
        if (!empty($meta[$flag]) && empty($row[$key])) return;
        if ($expected === '' || (string) ($row[$key] ?? '') !== (string) $expected) throw new \RuntimeException(\mvc_i18n_label('ui_338cdaa767f07199'), 409);
        $patch = array($key => '', $flag => true, 'updatedAt' => date('c'));
        $local = $this->domainThemesRoot . '/' . $theme;
        if (is_dir($local)) {
            $this->writeThemeManifest($theme, array_merge($this->readThemeManifest($local), $patch), 'domain');
            $this->writeMeta($theme, array_merge($meta, $patch));
        }
        $shared = $this->readSharedRegistry();
        if (isset($shared[$theme]) && strcasecmp((string) ($shared[$theme]['ownerDomain'] ?? ''), $this->domain) === 0) {
            $sharedRoot = $this->sharedThemesRoot . '/' . $theme;
            if (is_dir($sharedRoot)) $this->writeThemeManifest($theme, array_merge($this->readThemeManifest($sharedRoot), $patch), 'shared');
            $shared[$theme] = array_merge($shared[$theme], $patch);
            $this->writeSharedRegistry($shared);
        }
    }

    public function updateCreatorTheme($theme, array $changes, array $uploads = array())
    {
        $theme = PathGuard::sanitizeSlug($theme, '');
        if ($theme === '') throw new \RuntimeException(\mvc_i18n_label('ui_dc8c0592f1f36fe8'));
        $row = null;
        foreach ((array)($this->listThemes()['themes'] ?? array()) as $item) {
            if (is_array($item) && strcasecmp((string)($item['id'] ?? ''), $theme) === 0) { $row = $item; break; }
        }
        if (!$row || empty($row['canManage']) || !empty($row['platformTheme'])) {
            throw new \RuntimeException(\mvc_i18n_label('ui_f70eab2288d0ebdb'));
        }

        $domainRoot = $this->domainThemesRoot . '/' . $theme;
        if (!is_dir($domainRoot)) {
            $source = $this->sourceRootForVisibleTheme($theme);
            if ($source === '' || !is_dir($source)) throw new \RuntimeException(\mvc_i18n_label('ui_da876cf543f150dd'));
            if (!@mkdir($domainRoot, 0775, true) && !is_dir($domainRoot)) throw new \RuntimeException(\mvc_i18n_label('ui_9091d14966d7eaaa'));
            $this->copyTree($source, $domainRoot);
        }

        $this->migrateLegacyPreviewFiles($domainRoot);
        $manifest = array_merge($this->readThemeManifest($domainRoot), $this->themeMeta($theme));
        $actualLightPreview = $this->previewRelativeAtRoot($domainRoot, 'light');
        $actualDarkPreview = $this->previewRelativeAtRoot($domainRoot, 'dark');
        if ($actualLightPreview !== '' && empty($manifest['previewLightRemoved'])) $manifest['previewLight'] = $actualLightPreview;
        if ($actualDarkPreview !== '' && empty($manifest['previewDarkRemoved'])) $manifest['previewDark'] = $actualDarkPreview;
        $name = trim((string)($changes['name'] ?? $manifest['name'] ?? $theme));
        $author = trim((string)($changes['author'] ?? $manifest['author'] ?? ''));
        $description = trim((string)($changes['description'] ?? $manifest['description'] ?? ''));
        $version = trim((string)($changes['version'] ?? $manifest['version'] ?? '1.0.0'));
        if ($name === '') $name = $theme;
        if ($version === '') $version = '1.0.0';
        $categories = isset($changes['categories']) && is_array($changes['categories']) ? array_values($changes['categories']) : array((string)($changes['category'] ?? $manifest['category'] ?? 'digital'));
        $categories = array_values(array_filter(array_unique(array_map('strval', $categories))));
        if (!$categories) $categories = array('digital');
        $supportsLight = array_key_exists('supports_light', $changes) ? (bool)$changes['supports_light'] : (bool)($manifest['supports']['light'] ?? true);
        $supportsDark = array_key_exists('supports_dark', $changes) ? (bool)$changes['supports_dark'] : (bool)($manifest['supports']['dark'] ?? true);
        $isPublic = !empty($changes['public']);
        $preserveShared = !empty($changes['_preserve_shared']);

        foreach (array('light' => 'preview_light', 'dark' => 'preview_dark') as $mode => $key) {
            if (empty($uploads[$key]) || !is_array($uploads[$key]) || (int)($uploads[$key]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) continue;
            $manifest[$mode === 'light' ? 'previewLight' : 'previewDark'] = $this->saveThemePreviewUpload($domainRoot, $mode, $uploads[$key]);
            unset($manifest[$mode === 'light' ? 'previewLightRemoved' : 'previewDarkRemoved']);
        }

        $manifest = array_merge($manifest, array(
            'id' => $theme,
            'name' => $name,
            'author' => $author,
            'description' => $description,
            'version' => $version,
            'category' => $categories[0],
            'categories' => $categories,
            'public' => $isPublic,
            'visibility' => $isPublic ? 'public' : 'private',
            'supports' => array('light' => $supportsLight, 'dark' => $supportsDark),
            'source' => (string)($manifest['source'] ?? 'created'),
            'storageMode' => 'standalone',
            'assetMode' => (string)($manifest['assetMode'] ?? 'php-static'),
            'domain' => $this->domain,
            'ownerDomain' => $this->domain,
            'shared' => $isPublic,
            'updatedAt' => date('c'),
        ));
        if (empty($manifest['createdAt'])) $manifest['createdAt'] = date('c');
        $this->writeThemeManifest($theme, $manifest, 'domain');
        $this->writeMeta($theme, $manifest);

        if ($isPublic) {
            $this->publishDomainThemeSnapshot($theme, $manifest);
        } elseif (!$preserveShared) {
            $this->unpublishOwnedSharedTheme($theme);
        }

        return array(
            'theme' => $theme,
            'public' => $isPublic,
            'previewLight' => (string)($manifest['previewLight'] ?? ''),
            'previewDark' => (string)($manifest['previewDark'] ?? ''),
            'version' => $version,
        );
    }

    public function syncPublishedTheme($theme)
    {
        $theme = PathGuard::sanitizeSlug($theme, '');
        if ($theme === '') throw new \RuntimeException(\mvc_i18n_label('ui_dc8c0592f1f36fe8'));
        $row = null;
        foreach ((array)($this->listThemes()['themes'] ?? array()) as $item) {
            if (is_array($item) && strcasecmp((string)($item['id'] ?? ''), $theme) === 0) { $row = $item; break; }
        }
        if (!$row || empty($row['canManage']) || !empty($row['platformTheme'])) throw new \RuntimeException('Tema sahibi yetkisi gereklidir.');
        $domainRoot = $this->domainThemesRoot . '/' . $theme;
        if (!is_dir($domainRoot)) throw new \RuntimeException(\mvc_i18n_label('ui_0c300a1ebc972016'));
        $manifest = array_merge($this->readThemeManifest($domainRoot), $this->themeMeta($theme));
        $manifest['public'] = true;
        $manifest['visibility'] = 'public';
        $manifest['shared'] = true;
        $manifest['ownerDomain'] = $this->domain;
        $manifest['domain'] = $this->domain;
        $manifest['updatedAt'] = date('c');
        $this->writeThemeManifest($theme, $manifest, 'domain');
        $this->writeMeta($theme, $manifest);
        $this->publishDomainThemeSnapshot($theme, $manifest);
        return array('theme' => $theme, 'public' => true, 'version' => (string)($manifest['version'] ?? '1.0.0'));
    }

    private function publishDomainThemeSnapshot($theme, array $manifest)
    {
        $source = $this->domainThemesRoot . '/' . $theme;
        if (!is_dir($source)) throw new \RuntimeException(\mvc_i18n_label('ui_0c300a1ebc972016'));
        $target = $this->sharedThemesRoot . '/' . $theme;
        if (is_dir($target)) $this->removeTree($target);
        $this->copyTree($source, $target);
        $manifest['public'] = true;
        $manifest['visibility'] = 'public';
        $manifest['shared'] = true;
        $manifest['ownerDomain'] = $this->domain;
        $manifest['domain'] = $this->domain;
        $this->writeThemeManifest($theme, $manifest, 'shared');
        $this->writeSharedMeta($theme, $manifest);
    }

    private function unpublishOwnedSharedTheme($theme)
    {
        $sharedRegistry = $this->readSharedRegistry();
        if (empty($sharedRegistry[$theme]) || !is_array($sharedRegistry[$theme])) return;
        $owner = (string)($sharedRegistry[$theme]['ownerDomain'] ?? $sharedRegistry[$theme]['domain'] ?? '');
        if ($owner === '' || strcasecmp($owner, $this->domain) !== 0) return;
        $path = $this->sharedThemesRoot . '/' . $theme;
        if (is_dir($path)) $this->removeTree($path);
        unset($sharedRegistry[$theme]);
        $this->writeSharedRegistry($sharedRegistry);
    }

    private function saveThemePreviewUpload($themeRoot, $mode, array $upload)
    {
        if ((int)($upload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) throw new \RuntimeException(\mvc_i18n_label('ui_0bd1d8ba727b576b'));
        $tmp = (string)($upload['tmp_name'] ?? '');
        if ($tmp === '' || !is_uploaded_file($tmp)) throw new \RuntimeException(\mvc_i18n_label('ui_7c5fdf8e3bb2b9e4'));
        $size = max((int)($upload['size'] ?? 0), (int)@filesize($tmp));
        if ($size < 1 || $size > 8 * 1024 * 1024) throw new \RuntimeException(\mvc_i18n_label('ui_6be21546af928e8b'));
        $mime = '';
        if (class_exists('finfo')) {
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mime = (string)$finfo->file($tmp);
        }
        $map = array('image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif', 'image/avif' => 'avif');
        if (!isset($map[$mime])) throw new \RuntimeException(\mvc_i18n_label('ui_6b546bae7b181ac5'));
        $relative = 'imgs/preview-' . ($mode === 'dark' ? 'dark' : 'light') . '.' . $map[$mime];
        $target = PathGuard::joinInside($themeRoot, $relative);
        $dir = dirname($target);
        if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) throw new \RuntimeException(\mvc_i18n_label('ui_507ac2a9d6704625'));
        foreach ((array)@glob($dir . '/preview-' . ($mode === 'dark' ? 'dark' : 'light') . '.*') as $old) if (is_file($old)) @unlink($old);
        if (!@move_uploaded_file($tmp, $target)) throw new \RuntimeException(\mvc_i18n_label('ui_71506f07d6ebce8e'));
        @chmod($target, 0664);
        $this->removeLegacyPreviewFiles($themeRoot, $mode);
        return $relative;
    }

    private function stripLegacySectionMarkers($content)
    {
        $content = (string)$content;
        if ($content === '' || stripos($content, 'ZONELY:SECTION') === false) return $content;
        $clean = preg_replace(
            '/[ \t]*<!--\s*ZONELY:SECTION\s+(?:BEGIN|END|BLOCK)\b[^\r\n>]*-->[ \t]*(?:\r\n|\r|\n)?/i',
            '',
            $content
        );
        return is_string($clean) ? $clean : $content;
    }

    private function themeArchiveEntry($theme, $relative, $filePath)
    {
        $relative = PathGuard::normalizeRelative($relative);
        if (!preg_match('/\.php$/i', $relative)) {
            return array('name' => $relative);
        }

        $entry = preg_replace('/\.php$/i', '.tpl', $relative);
        $content = @file_get_contents($filePath);
        if ($content === false) {
            throw new \RuntimeException('Theme template could not be read: ' . $relative);
        }

        try {
            if (class_exists('ZonelyTemplateManager')) {
                $manager = new \ZonelyTemplateManager(Runtime::root());
                $logical = 'Views/Themes/' . $theme . '/' . $relative;
                if (method_exists($manager, 'syncTemplateToMirror')) {
                    $manager->syncTemplateToMirror($this->domain, $logical, $theme);
                    $mirror = $this->root . '/Files/Templates/.sftp-converted/' . $this->domain
                        . '/Themes/' . $theme . '/' . preg_replace('/\.php$/i', '.tpl', $relative);
                    if (is_file($mirror)) {
                        $mirrorContent = @file_get_contents($mirror);
                        if ($mirrorContent !== false) $content = $mirrorContent;
                    }
                } elseif (method_exists($manager, 'convertForDisplay')) {
                    $content = $manager->convertForDisplay((string)$content, $logical);
                }
            }
        } catch (\Throwable $ignore) {
        }

        $content = $this->stripLegacySectionMarkers((string)$content);
        PathGuard::assertUploadExtension($entry, 'theme');
        PathGuard::assertSafeUploadContent($entry, $content, 'theme');
        return array('name' => $entry, 'content' => $content);
    }

    public function delete($theme, bool $privateOnly = false)
    {
        $theme = PathGuard::sanitizeSlug($theme, '');
        if ($theme === '') throw new \RuntimeException('Theme name is required.');
        if (strcasecmp($theme, $this->activeTheme()) === 0) throw new \RuntimeException('Active theme cannot be deleted.');
        if ($this->isSharedCoreTheme($theme)) throw new \RuntimeException('Platform themes cannot be deleted from a tenant site.');

        $registry = $this->readRegistry();
        $sharedRegistry = $this->readSharedRegistry();

        $localPath = $this->domainThemesRoot . '/' . $theme;
        if (is_dir($localPath)) {
            $localMeta = isset($registry[$theme]) && is_array($registry[$theme])
                ? $registry[$theme]
                : $this->readThemeManifest($localPath);
            $localManaged = !empty($localMeta['managedMarketplace']) || strtolower(trim((string)($localMeta['source'] ?? ''))) === 'managed';
            if ($privateOnly && ($localManaged || is_link($localPath))) {
                throw new \RuntimeException(\mvc_i18n_label('ui_a6c3e8627f4a54fc'));
            }
            if ($localManaged) {
                $backupRoot = PrivateStorage::ensure('workspace/theme-backups/' . $this->domain . '/managed');
                $backup = $backupRoot . '/' . $theme . '-' . date('Ymd-His');
                if (!@rename($localPath, $backup)) { $this->copyTree($localPath, $backup); $this->removeTree($localPath); }
                unset($registry[$theme]);
                $this->writeRegistry($registry);
                return array('deleted' => $theme, 'domain' => $this->domain, 'public' => false, 'managed' => true);
            }
        }

        if (!$privateOnly && $this->isPublishedSharedTheme($theme, $sharedRegistry)) {
            $meta = isset($sharedRegistry[$theme]) && is_array($sharedRegistry[$theme]) ? $sharedRegistry[$theme] : $this->readThemeManifest($this->sharedThemesRoot . '/' . $theme);
            $owner = (string)($meta['ownerDomain'] ?? $meta['domain'] ?? '');
            if ($owner === '' || strcasecmp($owner, $this->domain) !== 0) {
                throw new \RuntimeException('Public themes can only be removed by their owner.');
            }
            $path = $this->sharedThemesRoot . '/' . $theme;
            $backupRoot = PrivateStorage::ensure('workspace/theme-backups/' . $this->domain . '/public');
            $backup = $backupRoot . '/' . $theme . '-' . date('Ymd-His');
            if (!@rename($path, $backup)) { $this->copyTree($path, $backup); $this->removeTree($path); }
            unset($sharedRegistry[$theme]);
            $this->writeSharedRegistry($sharedRegistry);
            unset($registry[$theme]);
            $this->writeRegistry($registry);
            return array('deleted' => $theme, 'domain' => $this->domain, 'public' => true);
        }

        if (!$this->isPrivateDomainTheme($theme, $registry)) throw new \RuntimeException('Theme not found or not owned by this site.');
        $path = $this->domainThemesRoot . '/' . $theme;
        if (!is_dir($path)) throw new \RuntimeException('Theme not found.');
        $backupRoot = PrivateStorage::ensure('workspace/theme-backups/' . $this->domain . '/private');
        $backup = $backupRoot . '/' . $theme . '-' . date('Ymd-His');
        if (!@rename($path, $backup)) { $this->copyTree($path, $backup); $this->removeTree($path); }
        unset($registry[$theme]);
        $this->writeRegistry($registry);
        return array('deleted' => $theme, 'domain' => $this->domain, 'public' => false);
    }

    private function detectCoreThemesRoot()
    {
        return $this->locator ? $this->locator->coreThemesRoot() : (new ThemeLocator($this->root, $this->domain))->coreThemesRoot();
    }

    private function isSharedCoreTheme($slug)
    {
        $slug = PathGuard::sanitizeSlug($slug, '');
        if ($slug === '') return false;
        $root = $this->themesRoot . '/' . $slug;
        if (!is_dir($root)) return false;
        $meta = $this->readThemeManifest($root);
        $source = strtolower(trim((string) (isset($meta['source']) ? $meta['source'] : '')));
        return !in_array($source, array('created', 'zip', 'domain', 'custom', 'managed'), true);
    }

    private function themeExists($slug)
    {
        $slug = PathGuard::sanitizeSlug($slug, '');
        if ($slug === '' || strcasecmp($slug, 'Drawers') === 0) return false;
        $registry = $this->readRegistry();
        if ($this->isPrivateDomainTheme($slug, $registry)) return true;
        if ($this->isSharedCoreTheme($slug)) return true;
        return $this->isPublishedSharedTheme($slug);
    }

    private function isDomainTheme($slug, array $registry = null)
    {
        return $this->isPrivateDomainTheme($slug, $registry);
    }

    private function isPrivateDomainTheme($slug, array $registry = null)
    {
        if ($registry === null) $registry = $this->readRegistry();
        $slug = PathGuard::sanitizeSlug($slug, '');
        if ($slug === '') return false;
        $domainRoot = $this->domainThemesRoot . '/' . $slug;
        if (!is_dir($domainRoot)) return false;
        if (isset($registry[$slug]) && is_array($registry[$slug])) {
            $isPublic = !empty($registry[$slug]['public']) || strtolower((string)($registry[$slug]['visibility'] ?? '')) === 'public';
            $owner = (string)($registry[$slug]['ownerDomain'] ?? $registry[$slug]['domain'] ?? '');
            $source = strtolower(trim((string)($registry[$slug]['source'] ?? '')));
            $ownedCustom = ($owner !== '' && strcasecmp($owner, $this->domain) === 0)
                || in_array($source, array('created', 'zip', 'domain', 'custom', 'managed'), true);
            if (!$isPublic && $ownedCustom) return true;
        }
        $manifest = $this->readThemeManifest($domainRoot);
        if (!empty($manifest)) {
            $isPublic = !empty($manifest['public']) || strtolower((string)($manifest['visibility'] ?? '')) === 'public';
            $owner = (string)($manifest['ownerDomain'] ?? $manifest['domain'] ?? '');
            $source = strtolower(trim((string)($manifest['source'] ?? '')));
            $ownedCustom = ($owner !== '' && strcasecmp($owner, $this->domain) === 0)
                || in_array($source, array('created', 'zip', 'domain', 'custom', 'managed'), true);
            if (!$isPublic && $ownedCustom) return true;
        }

        if (!$this->isSharedCoreTheme($slug) && !$this->isPublishedSharedTheme($slug)) {
            return true;
        }

        return false;
    }

    private function isPublishedSharedTheme($slug, array $registry = null)
    {
        $slug = PathGuard::sanitizeSlug($slug, '');
        if ($slug === '') return false;
        $root = $this->sharedThemesRoot . '/' . $slug;
        if (!is_dir($root)) return false;
        if ($registry === null) $registry = $this->readSharedRegistry();
        $meta = isset($registry[$slug]) && is_array($registry[$slug]) ? $registry[$slug] : $this->readThemeManifest($root);
        return !empty($meta) && (!empty($meta['public']) || strtolower((string)($meta['visibility'] ?? '')) === 'public');
    }

    private function registryPath()
    {
        return PrivateStorage::path('workspace/domains/' . $this->domain . '/themes-registry.json');
    }

    private function readRegistry()
    {
        $path = $this->registryPath();
        if (!is_file($path)) return array();
        $data = json_decode((string) @file_get_contents($path), true);
        return is_array($data) ? $data : array();
    }

    private function writeRegistry(array $registry)
    {
        PrivateStorage::ensure('workspace/domains/' . $this->domain);
        if (@file_put_contents($this->registryPath(), json_encode($registry, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX) === false) {
            throw new \RuntimeException('Theme registry could not be written.');
        }
    }

    private function sharedRegistryPath()
    {
        return PrivateStorage::path('workspace/shared/themes-registry.json');
    }

    private function readSharedRegistry()
    {
        $path = $this->sharedRegistryPath();
        if (!is_file($path)) return array();
        $data = json_decode((string) @file_get_contents($path), true);
        return is_array($data) ? $data : array();
    }

    private function writeSharedRegistry(array $registry)
    {
        PrivateStorage::ensure('workspace/shared');
        if (@file_put_contents($this->sharedRegistryPath(), json_encode($registry, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX) === false) {
            throw new \RuntimeException('Shared theme registry could not be written.');
        }
    }

    private function writeSharedMeta($slug, array $meta)
    {
        $registry = $this->readSharedRegistry();
        $registry[$slug] = array_merge(isset($registry[$slug]) && is_array($registry[$slug]) ? $registry[$slug] : array(), $meta, array(
            'id' => $slug,
            'public' => true,
            'visibility' => 'public',
            'shared' => true,
            'ownerDomain' => $this->domain,
        ));
        $this->writeSharedRegistry($registry);
    }


    private function writeMeta($slug, array $meta)
    {
        $registry = $this->readRegistry();
        $existing = isset($registry[$slug]) && is_array($registry[$slug]) ? $registry[$slug] : array();
        $registry[$slug] = array_merge($existing, $meta, array('id' => $slug, 'domain' => $this->domain));
        $this->writeRegistry($registry);
    }

    private function themeMeta($slug)
    {
        $registry = $this->readRegistry();
        if ($this->isPrivateDomainTheme($slug, $registry)) {
            $root = $this->domainThemesRoot . '/' . $slug;
            return array_merge($this->readThemeManifest($root), isset($registry[$slug]) && is_array($registry[$slug]) ? $registry[$slug] : array());
        }
        if ($this->isPublishedSharedTheme($slug)) {
            $sharedRegistry = $this->readSharedRegistry();
            $root = $this->sharedThemesRoot . '/' . $slug;
            return array_merge($this->readThemeManifest($root), isset($sharedRegistry[$slug]) && is_array($sharedRegistry[$slug]) ? $sharedRegistry[$slug] : array());
        }
        if ($this->isSharedCoreTheme($slug)) return $this->readThemeManifest($this->themesRoot . '/' . $slug);
        return array();
    }

    private function detectSingleRootPrefix(array $entries)
    {
        $roots = array();
        foreach ($entries as $entry) {
            $path = $entry['name'];
            $parts = explode('/', $path, 2);
            if (count($parts) < 2) return '';
            $roots[$parts[0]] = true;
        }
        return count($roots) === 1 ? (string) array_keys($roots)[0] : '';
    }

    private function readThemeManifest($root)
    {
        $path = rtrim((string) $root, '/\\') . '/theme.json';
        if (!is_file($path)) return array();
        $decoded = json_decode((string) @file_get_contents($path), true);
        return is_array($decoded) ? $decoded : array();
    }

    private function writeThemeManifest($slug, array $meta, $storage = 'domain')
    {
        $base = $storage === 'shared' ? $this->sharedThemesRoot : $this->domainThemesRoot;
        $root = PathGuard::joinInside($base, $slug);
        if (!is_dir($root) && !@mkdir($root, 0775, true) && !is_dir($root)) throw new \RuntimeException('Theme directory could not be created.');
        $path = PathGuard::joinInside($root, 'theme.json');
        if (@file_put_contents($path, json_encode($meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX) === false) {
            throw new \RuntimeException('theme.json could not be written.');
        }
    }

    private function themeRootsForRead($slug)
    {
        $slug = PathGuard::sanitizeSlug($slug, '');
        if ($slug === '') $slug = $this->activeTheme();
        return $this->locator->readRoots($slug);
    }

    public function managedSourceThemeRoot($theme)
    {
        $theme = PathGuard::sanitizeSlug((string)$theme, '');
        if ($theme === '') return '';
        $shared = $this->sharedThemesRoot . '/' . $theme;
        if ($this->isPublishedSharedTheme($theme) && is_dir($shared)) return $shared;
        return $this->locator->sourceRoot($theme);
    }

    public function managedRemoteSourceRoot($theme)
    {
        $theme = PathGuard::sanitizeSlug((string)$theme, '');
        if ($theme === '') return '';

        $local = $this->domainThemesRoot . '/' . $theme;
        if (!is_dir($local)) return '';
        $manifest = $this->readThemeManifest($local);
        $source = strtolower(trim((string)($manifest['source'] ?? '')));
        $managed = isset($manifest['managed']) && is_array($manifest['managed']) ? $manifest['managed'] : array();
        if (empty($manifest['managedMarketplace']) || $source !== 'managed' || empty($managed['remoteAssets'])) return '';

        $shared = $this->sharedThemesRoot . '/' . $theme;
        return $this->isPublishedSharedTheme($theme) && is_dir($shared) ? $shared : '';
    }

    public function managedExportEntries($theme)
    {
        $theme = PathGuard::sanitizeSlug((string)$theme, '');
        $root = $this->managedSourceThemeRoot($theme);
        if ($theme === '' || $root === '' || !is_dir($root)) return array();

        $entries = array();
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS));
        foreach ($iterator as $item) {
            if (!$item->isFile() || $item->isLink()) continue;
            $relative = str_replace('\\', '/', substr($item->getPathname(), strlen($root) + 1));
            if ($relative === '' || strpos($relative, '../') !== false || strcasecmp($relative, 'theme.json') === 0) continue;
            $filePath = $item->getPathname();
            $archive = $this->themeArchiveEntry($theme, $relative, $filePath);
            $row = array(
                'source' => $relative,
                'name' => (string)$archive['name'],
                'path' => $filePath,
            );
            if (array_key_exists('content', $archive)) $row['content'] = (string)$archive['content'];
            $entries[] = $row;
        }
        return $entries;
    }

    public function sourceThemeManifest($theme)
    {
        $theme = PathGuard::sanitizeSlug((string)$theme, '');
        if ($theme === '') return array();
        $root = $this->managedSourceThemeRoot($theme);
        return $root !== '' ? $this->readThemeManifest($root) : array();
    }

    public function sourceThemeRoot($slug)
    {
        $slug = PathGuard::sanitizeSlug($slug, '');
        return $this->locator->sourceRoot($slug);
    }

    public function sharedThemesRoot()
    {
        return $this->sharedThemesRoot;
    }

    public function isVisibleTheme($slug)
    {
        $slug = PathGuard::sanitizeSlug($slug, '');
        if ($slug === '' || strcasecmp($slug, 'Drawers') === 0) return false;
        return $this->themeExists($slug);
    }

    private function sourceRootForVisibleTheme($slug)
    {
        if ($this->isSharedCoreTheme($slug)) return $this->themesRoot . '/' . $slug;
        if ($this->isPublishedSharedTheme($slug)) return $this->sharedThemesRoot . '/' . $slug;
        return '';
    }

    private function effectiveThemeFiles($slug)
    {
        $files = array();
        foreach ($this->themeRootsForRead($slug) as $root) {
            if (!is_dir($root) || is_link($root)) continue;
            $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root, \FilesystemIterator::SKIP_DOTS));
            foreach ($iterator as $item) {
                if (!$item->isFile() || $item->isLink()) continue;
                $relative = str_replace('\\', '/', substr($item->getPathname(), strlen($root) + 1));
                if ($relative === '' || strpos($relative, '../') !== false) continue;
                $files[$relative] = $item->getPathname();
            }
        }
        return $files;
    }

    private function copyEffectiveTheme($slug, $destination)
    {
        if (!is_dir($destination) && !@mkdir($destination, 0775, true) && !is_dir($destination)) {
            throw new \RuntimeException('Directory could not be created: ' . $destination);
        }
        foreach ($this->effectiveThemeFiles($slug) as $relative => $source) {
            if (strcasecmp($relative, 'theme.json') === 0) continue;
            $target = PathGuard::joinInside($destination, $relative);
            $dir = dirname($target);
            if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) throw new \RuntimeException('Directory could not be copied.');
            if (!@copy($source, $target)) throw new \RuntimeException('Theme file could not be copied.');
        }
    }

    public function previewFile($theme, $mode = 'light')
    {
        $theme = PathGuard::sanitizeSlug($theme, '');
        $mode = strtolower(trim((string)$mode)) === 'dark' ? 'dark' : 'light';
        if ($theme === '' || !$this->themeExists($theme)) throw new \RuntimeException(\mvc_i18n_label('ui_dc8c0592f1f36fe8'));
        $meta = $this->themeMeta($theme);
        $roots = array_reverse($this->themeRootsForRead($theme));
        foreach ($this->previewCandidates($meta, $mode) as $candidate) {
            $candidate = trim((string)$candidate);
            if ($candidate === '' || preg_match('~^(?:https?:)?/~', $candidate)) continue;
            $candidate = PathGuard::normalizeRelative($candidate);
            if ($candidate === '') continue;
            foreach ($roots as $root) {
                $path = PathGuard::joinInside($root, $candidate);
                if (!is_file($path) || is_link($path)) continue;
                $size = (int)@filesize($path);
                if ($size < 1 || $size > 8 * 1024 * 1024) continue;
                $mime = '';
                if (class_exists('finfo')) {
                    try { $mime = (string)(new \finfo(FILEINFO_MIME_TYPE))->file($path); } catch (\Throwable $ignore) {}
                }
                $allowed = array('image/jpeg','image/png','image/webp','image/gif','image/avif','image/svg+xml');
                if (!in_array($mime, $allowed, true)) {
                    $ext = strtolower((string)pathinfo($path, PATHINFO_EXTENSION));
                    $map = array('jpg'=>'image/jpeg','jpeg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp','gif'=>'image/gif','avif'=>'image/avif','svg'=>'image/svg+xml');
                    $mime = isset($map[$ext]) ? $map[$ext] : '';
                }
                if ($mime === '') continue;
                return array('path' => $path, 'mime' => $mime, 'size' => $size, 'mtime' => (int)@filemtime($path));
            }
        }
        throw new \RuntimeException(\mvc_i18n_label('ui_522d392188cfbb5f'));
    }

    private function previewCandidates(array $meta, $mode)
    {
        $mode = $mode === 'dark' ? 'dark' : 'light';
        $key = $mode === 'dark' ? 'previewDark' : 'previewLight';
        if (!empty($meta[$key . 'Removed'])) return array();
        $name = $mode === 'dark' ? 'preview-dark' : 'preview-light';
        $shared = array(
            'imgs/preview.webp', 'imgs/preview.png', 'imgs/preview.jpg',
            'preview.webp', 'preview.png', 'preview.jpg',
            'screenshot.webp', 'screenshot.png',
            'Assets/preview.webp', 'Assets/preview.png', 'Assets/preview.jpg'
        );
        $modeCandidates = array(
            'imgs/' . $name . '.webp', 'imgs/' . $name . '.png', 'imgs/' . $name . '.jpg', 'imgs/' . $name . '.jpeg', 'imgs/' . $name . '.gif', 'imgs/' . $name . '.avif',
            'Assets/Marketplace/' . $name . '.webp', 'Assets/Marketplace/' . $name . '.png', 'Assets/Marketplace/' . $name . '.jpg', 'Assets/Marketplace/' . $name . '.jpeg', 'Assets/Marketplace/' . $name . '.gif', 'Assets/Marketplace/' . $name . '.avif',
            $name . '.webp', $name . '.png', $name . '.jpg', $name . '.jpeg'
        );
        return array_values(array_filter(array_unique(array_merge(array((string)($meta[$key] ?? '')), $modeCandidates, $shared))));
    }

    private function previewUrl($slug, $mode, $mtime = 0)
    {
        $query = '/Files/Src/MVC/Workspace/Http/themes_list.php?market_action=preview&theme=' . rawurlencode((string)$slug) . '&mode=' . rawurlencode((string)$mode);
        if ((int)$mtime > 0) $query .= '&v=' . (int)$mtime;
        return $query;
    }

    private function discoverPreviews($slug, array $meta, $isCustom)
    {
        $result = array('light' => '', 'dark' => '');
        $roots = array_reverse($this->themeRootsForRead($slug));
        foreach (array('light','dark') as $mode) {
            foreach ($this->previewCandidates($meta, $mode) as $candidate) {
                $candidate = trim((string)$candidate);
                if ($candidate !== '' && preg_match('~^(?:https?:)?/~', $candidate)) {
                    $result[$mode] = $candidate;
                    break;
                }
                $candidate = PathGuard::normalizeRelative($candidate);
                if ($candidate === '') continue;
                foreach ($roots as $root) {
                    $path = PathGuard::joinInside($root, $candidate);
                    if (is_file($path) && !is_link($path)) {
                        $result[$mode] = $this->previewUrl($slug, $mode, (int)@filemtime($path));
                        break 2;
                    }
                }
            }
        }
        return $result;
    }

    private function previewRelativeAtRoot($themeRoot, $mode)
    {
        $themeRoot = rtrim((string)$themeRoot, '/\\');
        $name = 'preview-' . ($mode === 'dark' ? 'dark' : 'light');
        foreach ((array)@glob($themeRoot . '/imgs/' . $name . '.*') as $file) {
            if (!is_file($file) || is_link($file)) continue;
            $ext = strtolower((string)pathinfo($file, PATHINFO_EXTENSION));
            if (in_array($ext, array('jpg','jpeg','png','webp','gif','avif'), true)) return 'imgs/' . basename($file);
        }
        return '';
    }

    private function migrateLegacyPreviewFiles($themeRoot)
    {
        $themeRoot = rtrim((string)$themeRoot, '/\\');
        if ($themeRoot === '' || !is_dir($themeRoot)) return;
        $targetDir = $themeRoot . '/imgs';
        foreach (array('light','dark') as $mode) {
            $name = 'preview-' . $mode;
            $existing = (array)@glob($targetDir . '/' . $name . '.*');
            if ($existing) {
                $this->removeLegacyPreviewFiles($themeRoot, $mode);
                continue;
            }
            $legacy = array();
            foreach (array($themeRoot . '/Assets/Marketplace/' . $name . '.*', $themeRoot . '/Assets/marketplace/' . $name . '.*') as $pattern) {
                foreach ((array)@glob($pattern) as $file) if (is_file($file) && !is_link($file)) $legacy[] = $file;
            }
            if (!$legacy) continue;
            if (!is_dir($targetDir) && !@mkdir($targetDir, 0775, true) && !is_dir($targetDir)) continue;
            $source = (string)$legacy[0];
            $ext = strtolower((string)pathinfo($source, PATHINFO_EXTENSION));
            if (!in_array($ext, array('jpg','jpeg','png','webp','gif','avif'), true)) continue;
            $target = $targetDir . '/' . $name . '.' . $ext;
            if (!@rename($source, $target)) {
                if (@copy($source, $target)) @unlink($source);
            }
            if (is_file($target)) @chmod($target, 0664);
            $this->removeLegacyPreviewFiles($themeRoot, $mode);
        }
        $legacyDir = $themeRoot . '/Assets/Marketplace';
        if (is_dir($legacyDir) && count((array)@scandir($legacyDir)) <= 2) @rmdir($legacyDir);
        $assetsDir = $themeRoot . '/Assets';
        if (is_dir($assetsDir) && count((array)@scandir($assetsDir)) <= 2) @rmdir($assetsDir);
    }

    private function removeLegacyPreviewFiles($themeRoot, $mode)
    {
        $name = 'preview-' . ($mode === 'dark' ? 'dark' : 'light');
        foreach (array($themeRoot . '/Assets/Marketplace/' . $name . '.*', $themeRoot . '/Assets/marketplace/' . $name . '.*') as $pattern) {
            foreach ((array)@glob($pattern) as $old) if (is_file($old) && !is_link($old)) @unlink($old);
        }
    }

    private function extractUnifiedAsset($file, $relative)
    {
        if (!is_file($file)) return null;
        $source = @file_get_contents($file);
        if ($source === false) return null;
        $relative = ltrim(str_replace('\\', '/', (string)$relative), '/');
        $begin = '/*@@ZONELY_ASSET:' . $relative . '@@*/';
        $end = '/*@@END_ZONELY_ASSET@@*/';
        $start = strpos($source, $begin);
        if ($start === false) return null;
        $start += strlen($begin);
        if (isset($source[$start]) && $source[$start] === "\r") $start++;
        if (isset($source[$start]) && $source[$start] === "\n") $start++;
        $finish = strpos($source, $end, $start);
        if ($finish === false) return null;
        return rtrim((string)substr($source, $start, $finish - $start), "\r\n") . "\n";
    }

    private function appendUnifiedAsset($file, $relative, $payload)
    {
        $dir = dirname($file);
        if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) throw new \RuntimeException(\mvc_i18n_label('ui_18619081024b7b79'));
        $current = is_file($file) ? (string)@file_get_contents($file) : '';
        if ($this->extractUnifiedAsset($file, $relative) !== null) return;
        $block = ($current !== '' && substr($current, -1) !== "\n" ? "\n" : '')
            . '/*@@ZONELY_ASSET:' . $relative . "@@*/\n"
            . rtrim((string)$payload, "\r\n") . "\n"
            . "/*@@END_ZONELY_ASSET@@*/\n";
        if (@file_put_contents($file, $block, FILE_APPEND | LOCK_EX) === false) throw new \RuntimeException(\mvc_i18n_label('ui_be5526999c12f2b6') . $relative);
    }

    private function ensureStandaloneAssetSnapshot($destination, $baseTheme)
    {
        $effective = $this->effectiveThemeFiles($baseTheme);
        foreach (array('Styles/theme.php','Scripts/theme.php','Icons/theme.php') as $assetFile) {
            $target = PathGuard::joinInside($destination, $assetFile);
            $empty = !is_file($target) || trim((string)@file_get_contents($target)) === '';
            if ($empty && isset($effective[$assetFile]) && is_file($effective[$assetFile])) {
                $dir = dirname($target);
                if (!is_dir($dir)) @mkdir($dir, 0775, true);
                if (!@copy($effective[$assetFile], $target)) throw new \RuntimeException(\mvc_i18n_label('ui_f289cdff41fe1064') . $assetFile);
            }
        }

        $references = array();
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($destination, \FilesystemIterator::SKIP_DOTS));
        foreach ($iterator as $item) {
            if (!$item->isFile() || $item->isLink() || strtolower((string)$item->getExtension()) !== 'php') continue;
            $content = @file_get_contents($item->getPathname());
            if ($content === false) continue;
            if (preg_match_all('/\[%\s*(style|script)\s+"([^"]+)"/i', $content, $matches, PREG_SET_ORDER)) {
                foreach ($matches as $match) {
                    $kind = strtolower((string)$match[1]);
                    $relative = ltrim(str_replace('\\', '/', (string)$match[2]), '/');
                    if (($kind === 'style' && strpos($relative, 'Styles/') !== 0) || ($kind === 'script' && strpos($relative, 'Scripts/') !== 0)) continue;
                    $references[$kind . '|' . $relative] = array($kind, $relative);
                }
            }
        }

        foreach ($references as $ref) {
            list($kind, $relative) = $ref;
            $prefix = $kind === 'script' ? 'Scripts/' : 'Styles/';
            $exact = PathGuard::joinInside($destination, $relative);
            if (is_file($exact)) continue;
            $container = PathGuard::joinInside($destination, $prefix . 'theme.php');
            if ($this->extractUnifiedAsset($container, $relative) !== null) continue;
            $starterContainer = isset($effective[$prefix . 'theme.php']) ? $effective[$prefix . 'theme.php'] : '';
            $payload = $starterContainer !== '' ? $this->extractUnifiedAsset($starterContainer, $relative) : null;
            if ($payload === null) throw new \RuntimeException(\mvc_i18n_label('ui_c99a081dfdefa9d5') . $relative);
            $this->appendUnifiedAsset($container, $relative, $payload);
        }
    }

    private function effectiveDirectoryStats($slug, $isCustom)
    {
        $files = $this->effectiveThemeFiles($slug);
        $size = 0;
        foreach ($files as $file) $size += (int) @filesize($file);
        return array('files' => count($files), 'size' => $size);
    }

    private function copyTree($source, $destination)
    {
        if (!is_dir($destination) && !@mkdir($destination, 0775, true) && !is_dir($destination)) throw new \RuntimeException('Directory could not be created: ' . $destination);
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($source, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::SELF_FIRST);
        foreach ($iterator as $item) {
            if ($item->isLink()) continue;
            $target = $destination . '/' . substr($item->getPathname(), strlen($source) + 1);
            if ($item->isDir()) {
                if (!is_dir($target) && !@mkdir($target, 0775, true) && !is_dir($target)) throw new \RuntimeException('Directory could not be copied.');
            } else {
                $dir = dirname($target);
                if (!is_dir($dir)) @mkdir($dir, 0775, true);
                if (!@copy($item->getPathname(), $target)) throw new \RuntimeException('Theme file could not be copied.');
            }
        }
    }

    private function removeTree($path)
    {
        if (!file_exists($path)) return;
        if (is_file($path) || is_link($path)) { @unlink($path); return; }
        $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($iterator as $item) {
            if ($item->isDir() && !$item->isLink()) @rmdir($item->getPathname()); else @unlink($item->getPathname());
        }
        @rmdir($path);
    }
}
