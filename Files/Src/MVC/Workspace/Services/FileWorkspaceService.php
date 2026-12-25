<?php

namespace Zonely\MVC\Workspace\Services;

require_once __DIR__ . '/../../I18n/Runtime.php';

use Zonely\MVC\Workspace\Core\Runtime;
use Zonely\MVC\Workspace\Security\PathGuard;
use Zonely\MVC\Workspace\Security\PrivateStorage;
use Zonely\MVC\Workspace\Security\ZipGuard;

final class FileWorkspaceService
{
    private $themeService;
    private $themeAccessMap = null;

    public function __construct()
    {
        $this->themeService = new ThemeService();
    }

    public function roots($theme = null)
    {
        $active = $this->themeService->activeTheme();
        return array(
            array('id' => 'theme', 'label' => $active, 'theme' => $active, 'icon' => 'folder'),
            array('id' => 'themes', 'label' => 'Themes', 'theme' => $active, 'icon' => 'folder'),
            array('id' => 'modules', 'label' => 'Modules', 'icon' => 'package'),
            array('id' => 'admin', 'label' => 'Admin', 'icon' => 'shield'),
            array('id' => 'languages', 'label' => 'Languages', 'icon' => 'globe'),
        );
    }

    public function listDirectory($rootId, $relative = '', $theme = null)
    {
        $root = $this->resolveRoot($rootId);
        $relative = $this->storageRelative($root, $relative);
        $this->assertThemePathVisible($root, $relative);
        if (!$this->isThemePathReadOnly($root, $relative) && !(($root['id'] ?? '') === 'themes' && $relative === '')) {
            $this->pullPresentationDirectoryChangesFromSftp($root, $relative);
        }
        $locations = $this->directoryLocations($root, $relative);
        if (!$this->anyDirectory($locations)) {
            throw new \RuntimeException('Directory not found.');
        }

        $names = array();
        foreach ($locations as $location) {
            if (!is_dir($location))
                continue;
            foreach ((array) @scandir($location) as $entry) {
                if ($entry !== '.' && $entry !== '..' && !$this->shouldHide($root['id'], $relative, $entry)) {
                    $names[$entry] = true;
                }
            }
        }

        $items = array();
        foreach (array_keys($names) as $entry) {
            $itemRelative = ltrim($relative . '/' . $entry, '/');
            $effective = $this->effectivePath($root, $itemRelative);
            if ($effective === '' || !file_exists($effective))
                continue;
            $isDir = is_dir($effective);
            $override = $this->pathFor($root, 'overridePath', $itemRelative);
            $source = $this->pathFor($root, 'path', $itemRelative);
            $fallback = $this->pathFor($root, 'fallbackPath', $itemRelative);
            $readOnly = $this->isThemePathReadOnly($root, $itemRelative);
            $items[] = array(
                'name' => $entry,
                'displayName' => $this->displayName($root, $itemRelative, $entry),
                'path' => $itemRelative,
                'type' => $isDir ? 'directory' : 'file',
                'extension' => $isDir ? '' : strtolower((string) pathinfo($entry, PATHINFO_EXTENSION)),
                'displayExtension' => $isDir ? '' : $this->displayExtension($root, $itemRelative),
                'size' => $isDir ? null : (int) @filesize($effective),
                'modified' => @filemtime($effective) ?: null,
                'editable' => !$isDir && !$readOnly && $this->isEditable($effective),
                'readable' => !$isDir,
                'readOnly' => $readOnly,
                'overridden' => $override !== '' && file_exists($override),
                'revertable' => !$readOnly &&
                    !$isDir &&
                    $root['overrides'] &&
                    $override !== '' &&
                    is_file($override) &&
                    ($this->basePath($root, $itemRelative) !== '' && is_file($this->basePath($root, $itemRelative))),
                'inherited' => !file_exists($source) && $fallback !== '' && file_exists($fallback),
                'deletable' => !$readOnly && ($root['overrides'] ? ($override !== '' && file_exists($override)) : true),
            );
        }
        usort($items, function ($a, $b) {
            if ($a['type'] !== $b['type'])
                return $a['type'] === 'directory' ? -1 : 1;
            return strcasecmp($a['displayName'], $b['displayName']);
        });

        return array('root' => $root['id'], 'rootLabel' => $root['label'], 'theme' => $root['theme'] ?? null, 'path' => $relative, 'breadcrumbs' => $this->breadcrumbs($relative), 'items' => $items);
    }

    public function readFile($rootId, $relative, $theme = null)
    {
        $root = $this->resolveRoot($rootId);
        $relative = $this->storageRelative($root, $relative);
        $this->assertThemePathVisible($root, $relative);
        if (!$this->isThemePathReadOnly($root, $relative)) {
            $this->pullPresentationFileFromSftp($root, $relative);
        }
        $file = $this->effectivePath($root, $relative);
        if ($file === '' || !is_file($file))
            throw new \RuntimeException('File not found.');
        PathGuard::assertReadableExtension($file);
        if ((int) @filesize($file) > 2 * 1024 * 1024)
            throw new \RuntimeException('File is too large for browser editor.');
        $rawContent = @file_get_contents($file);
        if ($rawContent === false)
            throw new \RuntimeException('File could not be read.');
        if ($this->isPresentationRoot($root['id'])) {
            $rawContent = $this->stripLegacySectionMarkers($rawContent);
        }
        $extension = strtolower((string) pathinfo($file, PATHINFO_EXTENSION));
        $readOnly = $this->isThemePathReadOnly($root, $relative);
        $isMo = $extension === 'mo';
        $isEditable = !$isMo && !$readOnly;
        $content = $isMo ? "MO binary file (base64 preview)\n\n" . base64_encode($rawContent) : $rawContent;
        $override = $this->pathFor($root, 'overridePath', $relative);
        $source = $this->basePath($root, $relative);
        return array(
            'root' => $root['id'],
            'path' => $relative,
            'displayPath' => $this->displayRelativePath($root, $relative),
            'name' => $this->displayName($root, $relative, basename($file)),
            'content' => $content,
            'extension' => $this->displayExtension($root, $relative),
            'size' => strlen($rawContent),
            'editable' => $isEditable,
            'readOnly' => $readOnly,
            'modified' => @filemtime($file) ?: null,
            'hash' => hash('sha256', $rawContent),
            'overridden' => $override !== '' && is_file($override),
            'inherited' => $source !== '' && $source !== $this->pathFor($root, 'path', $relative),
            'sftpRelative' => $this->sftpRelative($root, $relative),
        );
    }

    public function saveFile($rootId, $relative, $content, $expectedHash = '', $theme = null)
    {
        $root = $this->resolveRoot($rootId);
        $relative = $this->storageRelative($root, $relative);
        $this->assertThemePathVisible($root, $relative);
        $this->assertThemePathWritable($root, $relative);
        if ($relative === '')
            throw new \RuntimeException('File path is required.');
        $current = $this->effectivePath($root, $relative);
        $checkPath = $current !== '' && is_file($current) ? $current : $this->writePath($root, $relative);
        PathGuard::assertEditableExtension($checkPath);
        $content = (string) $content;
        if ($this->isPresentationRoot($root['id'])) {
            $content = $this->stripLegacySectionMarkers($content);
        }
        if (strlen($content) > 2 * 1024 * 1024)
            throw new \RuntimeException('File is too large.');
        if ($this->isPresentationRoot($root['id']))
            PathGuard::assertNoExecutablePhp($content);
        if ($current !== '' && is_file($current) && $expectedHash !== '') {
            $currentHash = (string) hash_file('sha256', $current);
            if (!hash_equals((string) $expectedHash, $currentHash)) {
                $contentHash = hash('sha256', $content);
                if (hash_equals($contentHash, $currentHash)) {
                    $override = $this->pathFor($root, 'overridePath', $relative);
                    return array(
                        'path' => $relative,
                        'hash' => $currentHash,
                        'size' => (int) @filesize($current),
                        'modified' => @filemtime($current) ?: time(),
                        'overridden' => $override !== '' && is_file($override),
                        'sftpRelative' => $this->sftpRelative($root, $relative),
                    );
                }

                if (!$this->isPresentationRoot($root['id'])) {
                    throw new \RuntimeException('File changed after it was opened. Reload it before saving.');
                }
            }
        }

        $target = $this->writePath($root, $relative);
        $base = $this->basePath($root, $relative);
        if ($root['overrides'] && $base !== '' && is_file($base) && hash_equals(hash('sha256', $content), hash_file('sha256', $base))) {
            if (is_file($target)) {
                $this->backupFile($root['id'], $relative, $target);
                @unlink($target);
            }
            $this->syncPresentationMirrorAfterBrowserSave($root, $relative);
            return array('path' => $relative, 'hash' => hash_file('sha256', $base), 'size' => (int) filesize($base), 'modified' => @filemtime($base) ?: time(), 'overridden' => false, 'sftpRelative' => $this->sftpRelative($root, $relative));
        }
        $dir = dirname($target);
        if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir))
            throw new \RuntimeException('Directory could not be created.');
        $hadTarget = is_file($target);
        $previousTargetContent = $hadTarget ? @file_get_contents($target) : null;
        if ($hadTarget)
            $this->backupFile($root['id'], $relative, $target);
        $runtimeRollbackStaged = false;
        if ($this->isPresentationRoot($root['id'])) {
            $runtimeRollbackStaged = PresentationRollbackService::stage($root['id'], $relative, $target);
        }
        if (@file_put_contents($target, $content, LOCK_EX) === false) {
            if ($runtimeRollbackStaged)
                PresentationRollbackService::clear($root['id'], $relative);
            throw new \RuntimeException('File could not be saved.');
        }
        if (function_exists('opcache_invalidate')) {
            @opcache_invalidate($target, true);
        }
        clearstatcache(true, $target);
        try {
            $this->validatePresentationWrite($root, $relative);
        } catch (\Throwable $validationError) {
            $restored = $runtimeRollbackStaged
                ? PresentationRollbackService::restore($root['id'], $relative, $target)
                : false;
            if (!$restored) {
                if ($hadTarget && is_string($previousTargetContent)) {
                    @file_put_contents($target, $previousTargetContent, LOCK_EX);
                } else {
                    @unlink($target);
                }
            }
            if ($runtimeRollbackStaged)
                PresentationRollbackService::clear($root['id'], $relative);
            clearstatcache(true, $target);
            throw new \RuntimeException('Template validation failed; the previous working template was restored: ' . $validationError->getMessage(), 0, $validationError);
        }
        if ($runtimeRollbackStaged) {
            PresentationRollbackService::clear($root['id'], $relative);
        }

        $this->syncPresentationMirrorAfterBrowserSave($root, $relative);
        clearstatcache(true, $target);
        $savedHash = is_file($target) ? (string) hash_file('sha256', $target) : hash('sha256', $content);
        return array('path' => $relative, 'hash' => $savedHash, 'size' => is_file($target) ? (int) @filesize($target) : strlen($content), 'modified' => @filemtime($target) ?: time(), 'overridden' => $root['overrides'] && is_file($target), 'sftpRelative' => $this->sftpRelative($root, $relative));
    }

    public function createEntry($rootId, $relative, $type, $theme = null)
    {
        $root = $this->resolveRoot($rootId);
        $relative = $this->storageRelative($root, $relative);
        $this->assertThemePathVisible($root, $relative);
        $this->assertThemePathWritable($root, $relative);
        if ($relative === '')
            throw new \RuntimeException('Path is required.');
        if ($type !== 'directory' && $this->isPresentationRoot($root['id']) && pathinfo($relative, PATHINFO_EXTENSION) === '') {
            $relative .= '.php';
        }
        if ($this->effectivePath($root, $relative) !== '')
            throw new \RuntimeException('Path already exists.');
        $path = $this->writePath($root, $relative);
        if ($type === 'directory') {
            if (!@mkdir($path, 0775, true) && !is_dir($path))
                throw new \RuntimeException('Directory could not be created.');
        } else {
            if ($root['id'] === 'languages' && strtolower((string) pathinfo($path, PATHINFO_EXTENSION)) === 'mo') {
                PathGuard::assertUploadExtension($path, $root['id']);
            } else {
                PathGuard::assertEditableExtension($path);
            }
            $dir = dirname($path);
            if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir))
                throw new \RuntimeException('Directory could not be created.');
            if (@file_put_contents($path, '', LOCK_EX) === false)
                throw new \RuntimeException('File could not be created.');
        }
        return array('path' => $relative, 'type' => $type === 'directory' ? 'directory' : 'file');
    }

    public function uploadFile($rootId, $directory, array $upload, $theme = null)
    {
        $root = $this->resolveRoot($rootId);
        $directory = PathGuard::normalizeRelative($directory);
        $error = isset($upload['error']) ? (int) $upload['error'] : UPLOAD_ERR_NO_FILE;
        if ($error !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('File upload failed.');
        }
        $name = basename(str_replace('\\', '/', (string) ($upload['name'] ?? '')));
        if ($name === '' || $name === '.' || $name === '..') {
            throw new \RuntimeException('Uploaded file name is invalid.');
        }
        $displayRelative = PathGuard::normalizeRelative(($directory !== '' ? $directory . '/' : '') . $name);
        $this->assertThemePathVisible($root, $displayRelative);
        $this->assertThemePathWritable($root, $displayRelative);
        PathGuard::assertUploadExtension($displayRelative, $root['id']);

        $temporary = (string) ($upload['tmp_name'] ?? '');
        if ($temporary === '' || !is_file($temporary)) {
            throw new \RuntimeException('Uploaded temporary file was not found.');
        }
        $size = isset($upload['size']) ? (int) $upload['size'] : (int) @filesize($temporary);
        if ($size < 0 || $size > 10 * 1024 * 1024) {
            throw new \RuntimeException('Uploaded file is larger than 10 MB.');
        }
        $content = @file_get_contents($temporary);
        if ($content === false || strlen($content) > 10 * 1024 * 1024) {
            throw new \RuntimeException('Uploaded file could not be read.');
        }
        PathGuard::assertSafeUploadContent($displayRelative, $content, $root['id']);

        $relative = $this->storageRelative($root, $displayRelative);
        $target = $this->writePath($root, $relative);
        $dir = dirname($target);
        if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new \RuntimeException('Upload directory could not be created.');
        }
        $hadTarget = is_file($target);
        $previousTargetContent = $hadTarget ? @file_get_contents($target) : null;
        if ($hadTarget) {
            $this->backupFile($root['id'], $relative, $target);
        }
        $runtimeRollbackStaged = false;
        if ($this->isPresentationRoot($root['id'])) {
            $runtimeRollbackStaged = PresentationRollbackService::stage($root['id'], $relative, $target);
        }
        if (@file_put_contents($target, $content, LOCK_EX) === false) {
            if ($runtimeRollbackStaged)
                PresentationRollbackService::clear($root['id'], $relative);
            throw new \RuntimeException('Uploaded file could not be stored.');
        }
        try {
            $this->validatePresentationWrite($root, $relative);
        } catch (\Throwable $validationError) {
            $restored = $runtimeRollbackStaged
                ? PresentationRollbackService::restore($root['id'], $relative, $target)
                : false;
            if (!$restored) {
                if ($hadTarget && is_string($previousTargetContent))
                    @file_put_contents($target, $previousTargetContent, LOCK_EX);
                else
                    @unlink($target);
            }
            if ($runtimeRollbackStaged)
                PresentationRollbackService::clear($root['id'], $relative);
            clearstatcache(true, $target);
            throw new \RuntimeException('Uploaded template validation failed; the previous working template was restored: ' . $validationError->getMessage(), 0, $validationError);
        }
        $this->syncPresentationMirrorAfterBrowserSave($root, $relative);
        return array(
            'path' => $relative,
            'name' => $name,
            'size' => strlen($content),
            'overridden' => (bool) $root['overrides'],
        );
    }

    public function importArchive($rootId, $directory, array $upload, $theme = null)
    {
        $root = $this->resolveRoot($rootId);
        if (!$this->isPresentationRoot($root['id'])) {
            throw new \RuntimeException('ZIP workspace import is available only for theme/admin presentation files.');
        }

        $directory = $this->storageRelative($root, $directory);
        $this->assertThemePathVisible($root, $directory);
        $this->assertThemePathWritable($root, $directory);

        $error = isset($upload['error']) ? (int) $upload['error'] : UPLOAD_ERR_NO_FILE;
        if ($error !== UPLOAD_ERR_OK) {
            throw new \RuntimeException('ZIP upload failed.');
        }
        $name = basename(str_replace('\\', '/', (string) ($upload['name'] ?? '')));
        if ($name === '' || strtolower((string) pathinfo($name, PATHINFO_EXTENSION)) !== 'zip') {
            throw new \RuntimeException('A ZIP file is required.');
        }
        $temporary = (string) ($upload['tmp_name'] ?? '');
        if ($temporary === '' || !is_file($temporary)) {
            throw new \RuntimeException('Uploaded ZIP temporary file was not found.');
        }
        $size = max((int) ($upload['size'] ?? 0), (int) @filesize($temporary));
        if ($size < 1 || $size > 30 * 1024 * 1024) {
            throw new \RuntimeException('ZIP file cannot exceed 30 MB.');
        }

        $guard = new ZipGuard(3000, 30 * 1024 * 1024, 12 * 1024 * 1024, 30 * 1024 * 1024);
        $allowed = array(
            'php', 'tpl', 'css', 'js', 'json', 'txt', 'md', 'svg', 'xml', 'yml', 'yaml',
            'png', 'jpg', 'jpeg', 'webp', 'gif', 'avif', 'ico',
            'woff', 'woff2', 'ttf', 'otf', 'eot'
        );
        $entries = $guard->inspect($temporary, $allowed, true);
        if (empty($entries)) {
            throw new \RuntimeException('ZIP is empty.');
        }

        $prefix = $this->archiveImportPrefix($root, $directory, $entries);
        $plan = array();
        $seen = array();

        foreach ($entries as $entry) {
            $entryPath = PathGuard::normalizeRelative((string) ($entry['name'] ?? ''));
            if ($entryPath === '')
                continue;

            if ($prefix !== '' && ($entryPath === $prefix || strpos($entryPath, $prefix . '/') === 0)) {
                $entryPath = ltrim(substr($entryPath, strlen($prefix)), '/');
            }
            if ($entryPath === '')
                continue;

            if (strcasecmp((string) basename($entryPath), 'theme.json') === 0) {
                continue;
            }

            $combined = PathGuard::normalizeRelative(($directory !== '' ? $directory . '/' : '') . $entryPath);
            $relative = $this->archiveStorageRelative($root, $combined);
            if ($relative === '')
                continue;

            $this->assertThemePathVisible($root, $relative);
            PathGuard::assertUploadExtension($relative, $root['id']);
            $content = (string) ($entry['content'] ?? '');
            PathGuard::assertSafeUploadContent($relative, $content, $root['id']);

            $lower = strtolower($relative);
            if (isset($seen[$lower])) {
                throw new \RuntimeException('ZIP resolves multiple files to the same workspace path: ' . $relative);
            }
            $seen[$lower] = true;

            $target = $this->writePath($root, $relative);
            if ($target === '' || is_link($target)) {
                throw new \RuntimeException('Unsafe ZIP target detected: ' . $relative);
            }
            if (is_dir($target)) {
                throw new \RuntimeException('ZIP file conflicts with an existing directory: ' . $relative);
            }

            $plan[] = array(
                'relative' => $relative,
                'target' => $target,
                'content' => $content,
            );
        }

        if (empty($plan)) {
            throw new \RuntimeException('ZIP does not contain importable template files.');
        }
        if (count($plan) > 3000) {
            throw new \RuntimeException(\mvc_i18n_label('ui_21adab60338af646'));
        }

        $snapshots = array();
        $written = array();
        try {
            foreach ($plan as $item) {
                $relative = $item['relative'];
                $target = $item['target'];
                $content = $item['content'];

                $hadTarget = is_file($target);
                $previous = $hadTarget ? @file_get_contents($target) : null;
                if ($hadTarget && $previous === false) {
                    throw new \RuntimeException('Existing template could not be read before ZIP import: ' . $relative);
                }
                $snapshots[$relative] = array(
                    'target' => $target,
                    'hadTarget' => $hadTarget,
                    'content' => $hadTarget ? (string) $previous : '',
                );

                $dir = dirname($target);
                if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir)) {
                    throw new \RuntimeException('ZIP target directory could not be created.');
                }
                if ($hadTarget) {
                    $this->backupFile($root['id'], $relative, $target);
                }

                if (strtolower((string) pathinfo($target, PATHINFO_EXTENSION)) === 'php' &&
                        strlen($content) <= 2 * 1024 * 1024) {
                    PresentationRollbackService::stage($root['id'], $relative, $target);
                }

                if (@file_put_contents($target, $content, LOCK_EX) === false) {
                    throw new \RuntimeException('ZIP file could not be written: ' . $relative);
                }
                $written[] = $relative;

                $this->validatePresentationWrite($root, $relative);
            }

            foreach ($plan as $item) {
                $this->syncPresentationMirrorAfterBrowserSave($root, $item['relative']);
            }
        } catch (\Throwable $error) {
            foreach (array_reverse($written) as $relative) {
                if (!isset($snapshots[$relative]))
                    continue;
                $snapshot = $snapshots[$relative];
                $target = $snapshot['target'];
                if (!empty($snapshot['hadTarget'])) {
                    $dir = dirname($target);
                    if (!is_dir($dir))
                        @mkdir($dir, 0775, true);
                    @file_put_contents($target, (string) $snapshot['content'], LOCK_EX);
                } else {
                    if (is_file($target))
                        @unlink($target);
                }
                PresentationRollbackService::clear($root['id'], $relative);
                clearstatcache(true, $target);
                try {
                    $this->syncPresentationMirrorAfterBrowserSave($root, $relative);
                } catch (\Throwable $ignore) {
                }
            }
            throw new \RuntimeException('ZIP import failed; previous working templates were restored: ' . $error->getMessage(), 0, $error);
        }

        return array(
            'count' => count($plan),
            'root' => $root['id'],
            'path' => $directory,
            'theme' => isset($root['theme']) ? $root['theme'] : $theme,
            'sftpSynced' => false,
        );
    }

    public function deleteEntry($rootId, $relative, $theme = null)
    {
        $root = $this->resolveRoot($rootId);
        $relative = $this->storageRelative($root, $relative);
        $this->assertThemePathVisible($root, $relative);
        $this->assertThemePathWritable($root, $relative);
        if ($relative === '')
            throw new \RuntimeException('Workspace root cannot be deleted.');
        $path = $this->writePath($root, $relative);
        if (!file_exists($path)) {
            if ($root['overrides'])
                throw new \RuntimeException('Base file cannot be deleted; only site-specific changes can be reverted.');
            throw new \RuntimeException('Path not found.');
        }
        $wasFile = is_file($path);
        $this->backupEntry($root['id'], $relative, $path);
        $this->removeTree($path);

        if ($root['overrides'] && $wasFile && $this->isPresentationRoot($root['id'])) {
            $this->clearPresentationMirrorAfterRevert($root, $relative);
            PresentationRollbackService::clear($root['id'], $relative);
        }
        clearstatcache(true, $path);
        return array('deleted' => $relative, 'reverted' => $root['overrides'], 'overridden' => false);
    }

    public function syncSftp($rootId, $relative, $direction, $theme = null)
    {
        return ['status' => 'skipped', 'reason' => 'browser-only', 'synced' => 0];
    }

    public function exportArchive($rootId, $relative = '', $theme = null)
    {
        if (!class_exists('ZipArchive')) {
            throw new \RuntimeException('ZIP support is not available.');
        }
        $root = $this->resolveRoot($rootId);
        $relative = $this->storageRelative($root, $relative);
        $this->assertThemePathVisible($root, $relative);

        $marketTheme = '';
        if (($root['id'] ?? '') === 'theme' && $relative === '') {
            $marketTheme = PathGuard::sanitizeSlug((string) ($root['theme'] ?? ''), '');
        } elseif (($root['id'] ?? '') === 'themes' && $relative !== '' && strpos($relative, '/') === false) {
            $marketTheme = PathGuard::sanitizeSlug($relative, '');
        }
        if ($marketTheme !== '') {
            $access = $this->themeMarketplaceAccess($marketTheme);
            if (!empty($access['marketplaceNonOwner']) && !empty($access['licensed'])) {
                return (new ThemeMarketplaceService())->downloadTheme($marketTheme, $this->themeService);
            }
        }

        $this->pullPresentationArchiveChangesFromSftp($root, $relative);
        $lock = $this->acquireArchiveLock($root, $relative);
        $zipPath = '';
        $zip = null;
        try {
            $files = array();
            $totalBytes = 0;
            if ($relative !== '') {
                $selected = $this->effectivePath($root, $relative);
                if ($selected === '' || !file_exists($selected)) {
                    throw new \RuntimeException('Archive source was not found.');
                }
                if (is_file($selected)) {
                    if (is_link($selected))
                        throw new \RuntimeException('Linked files cannot be archived.');
                    $files[$relative] = $selected;
                    $totalBytes = (int) @filesize($selected);
                } else {
                    $this->collectArchiveFiles($root, $relative, $files, $totalBytes);
                }
            } else {
                if (!$this->anyDirectory($this->directoryLocations($root, ''))) {
                    throw new \RuntimeException('Archive source was not found.');
                }
                $this->collectArchiveFiles($root, '', $files, $totalBytes);
            }
            if (empty($files)) {
                throw new \RuntimeException('There are no files to archive.');
            }
            if ($totalBytes > 30 * 1024 * 1024) {
                throw new \RuntimeException('ZIP archive is limited to 30 MB of source files.');
            }

            $exportRoot = PrivateStorage::ensure('workspace/file-exports');
            $this->cleanupArchiveExports($exportRoot);
            $zipPath = $exportRoot . '/workspace-' . bin2hex(random_bytes(8)) . '.zip';
            $zip = new \ZipArchive();
            if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
                throw new \RuntimeException('ZIP archive could not be created.');
            }
            $baseParent = $relative === '' ? '' : dirname($relative);
            if ($baseParent === '.')
                $baseParent = '';
            foreach ($files as $fileRelative => $filePath) {
                $exportFull = $this->archiveExportRelativePath($root, $fileRelative);
                $exportParent = $this->archiveExportRelativePath($root, $baseParent);
                $entry = $exportParent !== '' && strpos($exportFull, $exportParent . '/') === 0
                    ? substr($exportFull, strlen($exportParent) + 1)
                    : $exportFull;
                $entry = PathGuard::normalizeRelative($entry);
                if ($entry === '') {
                    throw new \RuntimeException('A file could not be added to the ZIP archive.');
                }

                if ($this->isPresentationRoot($root['id']) && preg_match('/\.php$/i', $fileRelative)) {
                    $exportContent = $this->archiveExportPresentationContent($root, $fileRelative, $filePath);
                    PathGuard::assertUploadExtension($entry, $root['id']);
                    PathGuard::assertSafeUploadContent($entry, $exportContent, $root['id']);
                    if (!$zip->addFromString($entry, $exportContent)) {
                        throw new \RuntimeException('A template could not be added to the ZIP archive.');
                    }
                } else {
                    if ($this->isPresentationRoot($root['id'])) {
                        PathGuard::assertUploadExtension($entry, $root['id']);
                        $extension = strtolower((string) pathinfo($entry, PATHINFO_EXTENSION));
                        if (in_array($extension, array('tpl', 'css', 'js', 'json', 'txt', 'md', 'svg', 'xml', 'yml', 'yaml'), true)) {
                            $exportContent = @file_get_contents($filePath);
                            if ($exportContent === false) {
                                throw new \RuntimeException('Archive source could not be security-checked: ' . $fileRelative);
                            }
                            PathGuard::assertSafeUploadContent($entry, (string) $exportContent, $root['id']);
                        }
                    }
                    if (!$zip->addFile($filePath, $entry)) {
                        throw new \RuntimeException('A file could not be added to the ZIP archive.');
                    }
                }
            }
            $zip->close();
            $zip = null;
            if (!is_file($zipPath) || (int) @filesize($zipPath) > 30 * 1024 * 1024) {
                throw new \RuntimeException('Generated ZIP cannot exceed 30 MB.');
            }

            $label = $relative !== '' ? basename($this->displayRelativePath($root, $relative)) : ($root['theme'] ?? $root['id']);
            $label = PathGuard::sanitizeSlug((string) pathinfo($label, PATHINFO_FILENAME), 'workspace');
            return array(
                'path' => $zipPath,
                'name' => $label . '-' . date('Ymd-His') . '.zip',
                'files' => count($files),
                'size' => $totalBytes,
                'lock' => $lock,
            );
        } catch (\Throwable $e) {
            if ($zip instanceof \ZipArchive)
                @$zip->close();
            if ($zipPath !== '')
                @unlink($zipPath);
            if (is_resource($lock)) {
                @flock($lock, LOCK_UN);
                @fclose($lock);
            }
            throw $e;
        }
    }

    private function acquireArchiveLock(array $root, $relative)
    {
        $lockRoot = PrivateStorage::ensure('workspace/archive-locks');
        $key = hash('sha256', (Runtime::domain() ?: 'localhost') . '|' . $root['id'] . '|' . ($root['theme'] ?? '') . '|' . $relative);
        $handle = @fopen($lockRoot . '/' . $key . '.lock', 'c+');
        if (!is_resource($handle)) {
            throw new \RuntimeException('ZIP lock could not be created.');
        }
        if (!@flock($handle, LOCK_EX | LOCK_NB)) {
            @fclose($handle);
            throw new \RuntimeException('A ZIP is already being prepared for this directory.');
        }
        @ftruncate($handle, 0);
        @fwrite($handle, (string) time());
        @fflush($handle);
        return $handle;
    }

    private function cleanupArchiveExports($directory)
    {
        $threshold = time() - 3600;
        foreach ((array) @glob(rtrim($directory, '/\\') . '/workspace-*.zip') as $file) {
            if (is_file($file) && (int) @filemtime($file) < $threshold)
                @unlink($file);
        }
    }

    private function resolveRoot($rootId)
    {
        $rootId = strtolower(trim((string) $rootId));
        if ($rootId === 'admincp')
            $rootId = 'admin';
        $siteRoot = Runtime::root();
        $themesBase = $this->sourceDirectory($siteRoot, 'Files/Src/Views/Themes', 'Files/Views/Themes');
        $sharedThemesBase = $this->themeService->sharedThemesRoot();
        $adminBase = $this->sourceDirectory($siteRoot, 'Files/Src/Admin', 'Files/Admin');
        $overrideBase = $siteRoot . '/Files/Templates/' . (Runtime::domain() !== '' ? Runtime::domain() : 'localhost');
        if (!is_dir($overrideBase))
            @mkdir($overrideBase, 0775, true);
        if ($rootId === 'theme') {
            $theme = $this->themeService->activeTheme();
            $overridePath = $overrideBase . '/Views/Themes/' . $theme;
            if (!is_dir($overridePath))
                @mkdir($overridePath, 0775, true);

            $themeBasePath = $this->themeService->sourceThemeRoot($theme);
            $fallbackPath = '';
            $managedRemoteSource = $this->themeService->managedRemoteSourceRoot($theme);
            if ($managedRemoteSource !== '') {
                $fallbackPath = $managedRemoteSource;
            }
            if ($themeBasePath === '' && $managedRemoteSource === '') {
                $manifest = array();
                $manifestPath = $overridePath . '/theme.json';
                if (is_file($manifestPath)) {
                    $decoded = json_decode((string) @file_get_contents($manifestPath), true);
                    if (is_array($decoded))
                        $manifest = $decoded;
                }
                $baseTheme = $this->themeService->baseTheme();
                $parent = isset($manifest['extends']) ? PathGuard::sanitizeSlug((string) $manifest['extends'], $baseTheme) : $baseTheme;
                if ($parent === '' || strcasecmp($parent, $theme) === 0)
                    $parent = $baseTheme;
                $fallbackPath = $this->themeService->sourceThemeRoot($parent);
                $themeBasePath = '';
            } elseif ($managedRemoteSource === '' && strcasecmp($theme, $this->themeService->baseTheme()) !== 0) {
                $manifest = array();
                if (is_file($themeBasePath . '/theme.json')) {
                    $decoded = json_decode((string) @file_get_contents($themeBasePath . '/theme.json'), true);
                    if (is_array($decoded))
                        $manifest = $decoded;
                }
                $baseTheme = $this->themeService->baseTheme();
                $parent = isset($manifest['extends']) ? PathGuard::sanitizeSlug((string) $manifest['extends'], $baseTheme) : $baseTheme;
                if ($parent === '' || strcasecmp($parent, $theme) === 0)
                    $parent = $baseTheme;
                $fallbackPath = $this->themeService->sourceThemeRoot($parent);
            }

            return array('id' => 'theme', 'label' => $theme, 'path' => $themeBasePath, 'fallbackPath' => $fallbackPath, 'overridePath' => $overridePath, 'theme' => $theme, 'overrides' => true);
        }
        if ($rootId === 'themes') {
            $overridePath = $overrideBase . '/Views/Themes';
            if (!is_dir($overridePath))
                @mkdir($overridePath, 0775, true);
            return array('id' => 'themes', 'label' => 'Themes', 'path' => $sharedThemesBase, 'fallbackPath' => $themesBase, 'overridePath' => $overridePath, 'theme' => '', 'overrides' => true);
        }
        if ($rootId === 'admin') {
            $overridePath = $overrideBase . '/Admin';
            if (!is_dir($overridePath))
                @mkdir($overridePath, 0775, true);
            return array('id' => 'admin', 'label' => 'Admin', 'path' => $adminBase, 'fallbackPath' => '', 'overridePath' => $overridePath, 'overrides' => true);
        }
        if ($rootId === 'drawers') {
            $overridePath = $overrideBase . '/Views/Themes/Drawers';
            if (!is_dir($overridePath))
                @mkdir($overridePath, 0775, true);
            return array('id' => 'drawers', 'label' => \mvc_i18n_label('ui_7020d1ad65657c50'), 'path' => $themesBase . '/Drawers', 'fallbackPath' => '', 'overridePath' => $overridePath, 'overrides' => true);
        }
        if ($rootId === 'languages') {
            $path = $this->sourceDirectory($siteRoot, 'Files/Lang', 'Lang');
            if (!is_dir($path))
                @mkdir($path, 0775, true);
            return array('id' => 'languages', 'label' => 'Languages', 'path' => $path, 'fallbackPath' => '', 'overridePath' => '', 'overrides' => false);
        }
        if ($rootId === 'modules') {
            $path = PrivateStorage::ensure('workspace/modules/' . (Runtime::domain() !== '' ? Runtime::domain() : 'localhost'));
            return array('id' => 'modules', 'label' => 'Modules', 'path' => $path, 'fallbackPath' => '', 'overridePath' => '', 'overrides' => false);
        }
        throw new \RuntimeException('Unknown workspace root.');
    }

    private function sourceDirectory($siteRoot, $primary, $fallback)
    {
        $primaryPath = rtrim($siteRoot, '/\\') . '/' . ltrim($primary, '/\\');
        $fallbackPath = rtrim($siteRoot, '/\\') . '/' . ltrim($fallback, '/\\');
        return is_dir($primaryPath) || !is_dir($fallbackPath) ? $primaryPath : $fallbackPath;
    }

    private function directoryLocations(array $root, $relative)
    {
        $result = array();
        foreach (array('fallbackPath', 'path', 'overridePath') as $key) {
            $path = $this->pathFor($root, $key, $relative);
            if ($path !== '')
                $result[] = $path;
        }
        return array_values(array_unique($result));
    }

    private function anyDirectory(array $paths)
    {
        foreach ($paths as $path)
            if (is_dir($path))
                return true;
        return false;
    }

    private function pathFor(array $root, $key, $relative)
    {
        if (empty($root[$key]))
            return '';
        return PathGuard::joinInside($root[$key], $relative);
    }

    private function effectivePath(array $root, $relative)
    {
        foreach (array('overridePath', 'path', 'fallbackPath') as $key) {
            $path = $this->pathFor($root, $key, $relative);
            if ($path !== '' && file_exists($path))
                return $path;
        }
        return '';
    }

    private function basePath(array $root, $relative)
    {
        foreach (array('path', 'fallbackPath') as $key) {
            $path = $this->pathFor($root, $key, $relative);
            if ($path !== '' && file_exists($path))
                return $path;
        }
        return '';
    }

    private function writePath(array $root, $relative)
    {
        return $root['overrides'] ? $this->pathFor($root, 'overridePath', $relative) : $this->pathFor($root, 'path', $relative);
    }

    private function isPresentationRoot($id)
    {
        return in_array($id, array('theme', 'themes', 'admin', 'admincp', 'drawers'), true);
    }

    private function storageRelative(array $root, $relative)
    {
        $relative = PathGuard::normalizeRelative($relative);
        if (!$this->isPresentationRoot($root['id']))
            return $relative;
        if (preg_match('~(^|/)Styles/(.+)\.css$~i', $relative))
            return preg_replace('/\.css$/i', '.php', $relative);
        if (preg_match('~(^|/)Scripts/(.+)\.js$~i', $relative))
            return preg_replace('/\.js$/i', '.php', $relative);
        return $relative;
    }

    private function displayExtension(array $root, $relative)
    {
        if ($this->isPresentationRoot($root['id']) && preg_match('~(^|/)Styles/~i', $relative))
            return 'css';
        if ($this->isPresentationRoot($root['id']) && preg_match('~(^|/)Scripts/~i', $relative))
            return 'js';
        return strtolower((string) pathinfo($relative, PATHINFO_EXTENSION));
    }

    private function displayName(array $root, $relative, $name)
    {
        $extension = $this->displayExtension($root, $relative);
        if (strtolower((string) pathinfo($name, PATHINFO_EXTENSION)) === 'php') {
            if (in_array($extension, array('css', 'js'), true))
                return preg_replace('/\.php$/i', '.' . $extension, $name);
            return preg_replace('/\.php$/i', '', $name);
        }
        return $name;
    }

    private function displayRelativePath(array $root, $relative)
    {
        $relative = PathGuard::normalizeRelative($relative);
        if (!$this->isPresentationRoot($root['id']))
            return $relative;
        if (preg_match('~(^|/)Styles/(.+)\.php$~i', $relative))
            return preg_replace('/\.php$/i', '.css', $relative);
        if (preg_match('~(^|/)Scripts/(.+)\.php$~i', $relative))
            return preg_replace('/\.php$/i', '.js', $relative);
        return preg_replace('/\.php$/i', '', $relative);
    }

    private function shouldHide($rootId, $relative, $entry)
    {
        if (in_array($entry, array('TemplateRuntime', 'Cache', 'Compiled', 'Runtime'), true))
            return true;
        $relative = PathGuard::normalizeRelative($relative);

        if ($rootId === 'themes' && $relative === '') {
            if (strcasecmp($entry, 'Drawers') === 0)
                return true;
            if (!$this->themeService->isVisibleTheme($entry))
                return true;
            $access = $this->themeMarketplaceAccess($entry);
            if (!empty($access['marketplaceNonOwner']) && empty($access['licensed']))
                return true;
        }

        $slug = '';
        $inside = '';
        if ($rootId === 'theme') {
            $slug = PathGuard::sanitizeSlug((string) $this->themeService->activeTheme(), '');
            $inside = ltrim($relative . '/' . $entry, '/');
        } elseif ($rootId === 'themes') {
            $candidate = ltrim($relative . '/' . $entry, '/');
            $parts = explode('/', $candidate, 2);
            $slug = PathGuard::sanitizeSlug((string) ($parts[0] ?? ''), '');
            $inside = isset($parts[1]) ? PathGuard::normalizeRelative($parts[1]) : '';
        }

        if ($slug !== '' && $inside !== '') {
            $access = $this->themeMarketplaceAccess($slug);
            if (!empty($access['protectedSource']) && $this->isProtectedCreatorSourceRelative($inside))
                return true;
        }
        return false;
    }

    private function assertThemePathVisible(array $root, $relative)
    {
        $rootId = (string) ($root['id'] ?? '');
        if (!in_array($rootId, array('theme', 'themes'), true))
            return;

        $relative = PathGuard::normalizeRelative($relative);
        $slug = '';
        $inside = $relative;
        if ($rootId === 'theme') {
            $slug = PathGuard::sanitizeSlug((string) ($root['theme'] ?? ''), '');
        } else {
            if ($relative === '')
                return;
            $parts = explode('/', $relative, 2);
            $slug = PathGuard::sanitizeSlug((string) ($parts[0] ?? ''), '');
            $inside = isset($parts[1]) ? PathGuard::normalizeRelative($parts[1]) : '';
            if ($slug === '' || !$this->themeService->isVisibleTheme($slug)) {
                throw new \RuntimeException('Theme not found or not available for this site.');
            }
        }
        if ($slug === '')
            return;

        $access = $this->themeMarketplaceAccess($slug);
        if (empty($access['marketplaceNonOwner']))
            return;
        if (empty($access['licensed'])) {
            throw new \RuntimeException(\mvc_i18n_label('ui_ed383fcc985b0bda'));
        }
        if (!empty($access['protectedSource']) && $inside !== '' && $this->isProtectedCreatorSourceRelative($inside)) {
            throw new \RuntimeException(\mvc_i18n_label('ui_c69d37c400c94519'));
        }
    }

    private function assertThemePathWritable(array $root, $relative)
    {
        if ($this->isThemePathReadOnly($root, $relative)) {
            throw new \RuntimeException(\mvc_i18n_label('ui_17d16703696f16f6'));
        }
    }

    private function isThemePathReadOnly(array $root, $relative)
    {
        $rootId = (string) ($root['id'] ?? '');
        if (!in_array($rootId, array('theme', 'themes'), true))
            return false;
        $relative = PathGuard::normalizeRelative($relative);
        $slug = '';
        if ($rootId === 'theme') {
            $slug = PathGuard::sanitizeSlug((string) ($root['theme'] ?? ''), '');
        } elseif ($relative !== '') {
            $parts = explode('/', $relative, 2);
            $slug = PathGuard::sanitizeSlug((string) ($parts[0] ?? ''), '');
        }
        if ($slug === '')
            return false;
        $access = $this->themeMarketplaceAccess($slug);
        return !empty($access['marketplaceNonOwner']) && !empty($access['licensed']);
    }

    private function isProtectedCreatorSourceRelative($relative)
    {
        $relative = PathGuard::normalizeRelative($relative);
        if ($relative === '')
            return false;
        if (preg_match('~^(Styles|Scripts)(/|$)~i', $relative))
            return true;
        return strcasecmp($relative, 'theme.json') === 0;
    }

    private function themeMarketplaceAccess($slug)
    {
        $slug = PathGuard::sanitizeSlug((string) $slug, '');
        $default = array(
            'marketplaceNonOwner' => false,
            'licensed' => false,
            'encrypted' => false,
            'protectedSource' => false,
        );
        if ($slug === '')
            return $default;
        $key = strtolower($slug);
        if ($this->themeAccessMap === null)
            $this->themeAccessMap = array();
        if (isset($this->themeAccessMap[$key]) && is_array($this->themeAccessMap[$key])) {
            return $this->themeAccessMap[$key];
        }

        $row = null;
        $payload = $this->themeService->listThemes();
        foreach ((array) ($payload['themes'] ?? array()) as $theme) {
            if (!is_array($theme))
                continue;
            $id = strtolower(PathGuard::sanitizeSlug((string) ($theme['id'] ?? ''), ''));
            if ($id === $key) {
                $row = $theme;
                break;
            }
        }
        if (!$row || !empty($row['platformTheme']) || !empty($row['canManage'])) {
            $this->themeAccessMap[$key] = $default;
            return $default;
        }

        $isMarketplace = !empty($row['sharedPublic']) || !empty($row['managedMarketplace']);
        if (!$isMarketplace) {
            $this->themeAccessMap[$key] = $default;
            return $default;
        }

        $policy = ThemeProtectionService::runtimePolicy($slug, Runtime::domain());
        $licensed = !empty($policy['licensed']) && !empty($policy['authorized']);
        $encrypted = !empty($policy['encryptionEnabled']);
        $result = array(
            'marketplaceNonOwner' => true,
            'licensed' => $licensed,
            'encrypted' => $encrypted,
            'protectedSource' => $licensed && $encrypted,
        );
        $this->themeAccessMap[$key] = $result;
        return $result;
    }

    private function archiveImportPrefix(array $root, $directory, array $entries)
    {
        $first = '';
        foreach ($entries as $entry) {
            $path = PathGuard::normalizeRelative((string) ($entry['name'] ?? ''));
            if ($path === '')
                continue;
            $parts = explode('/', $path, 2);
            $candidate = (string) $parts[0];
            if ($candidate === '')
                continue;
            if ($first === '')
                $first = $candidate;
            elseif (strcasecmp($first, $candidate) !== 0)
                return '';
        }
        if ($first === '')
            return '';

        $directory = PathGuard::normalizeRelative($directory);
        if ($directory !== '' && strcasecmp($first, basename($directory)) === 0) {
            return $first;
        }
        if (($root['id'] ?? '') === 'theme' &&
                !empty($root['theme']) &&
                strcasecmp($first, (string) $root['theme']) === 0) {
            return $first;
        }
        return '';
    }

    private function archiveStorageRelative(array $root, $relative)
    {
        $relative = PathGuard::normalizeRelative($relative);
        if ($relative === '')
            return '';

        if ($this->isPresentationRoot($root['id']) && preg_match('/\.tpl$/i', $relative)) {
            $relative = preg_replace('/\.tpl$/i', '.php', $relative);
        }
        $relative = $this->storageRelative($root, $relative);
        if ($this->isPresentationRoot($root['id'])) {
            $base = basename($relative);
            $extension = strtolower((string) pathinfo($base, PATHINFO_EXTENSION));
            if ($extension === '' && strcasecmp($base, 'theme.json') !== 0) {
                $relative .= '.php';
            }
        }
        return PathGuard::normalizeRelative($relative);
    }

    private function archiveExportRelativePath(array $root, $relative)
    {
        $relative = PathGuard::normalizeRelative($relative);
        if (!$this->isPresentationRoot($root['id']))
            return $relative;
        if (preg_match('/\.php$/i', $relative)) {
            return preg_replace('/\.php$/i', '.tpl', $relative);
        }
        return $relative;
    }

    private function archiveExportPresentationContent(array $root, $relative, $filePath)
    {
        $relative = PathGuard::normalizeRelative($relative);
        $content = @file_get_contents($filePath);
        if ($content === false) {
            throw new \RuntimeException('Archive source could not be read: ' . $relative);
        }
        if (!$this->isPresentationRoot($root['id']) || !preg_match('/\.php$/i', $relative)) {
            return (string) $content;
        }

        try {
            $logical = $this->sftpRelative($root, $relative);
            if ($logical !== '') {
                $theme = $root['theme'] ?? null;
                if (($theme === null || $theme === '') && preg_match('~^Views/Themes/([^/]+)/~i', $logical, $match)) {
                    $theme = $match[1];
                }
                (new SftpBridge())->push($logical, $theme);
                $mirrorPath = $this->presentationMirrorPath($root, $relative);
                if ($mirrorPath !== '' && is_file($mirrorPath)) {
                    $mirrorContent = @file_get_contents($mirrorPath);
                    if ($mirrorContent !== false)
                        $content = $mirrorContent;
                }
            }
        } catch (\Throwable $ignore) {
        }

        $content = $this->stripLegacySectionMarkers((string) $content);
        PathGuard::assertSafeUploadContent($this->archiveExportRelativePath($root, $relative), $content, $root['id']);
        return $content;
    }

    private function pullPresentationArchiveChangesFromSftp(array $root, $relative)
    {
        return;
    }

    private function stripLegacySectionMarkers($content)
    {
        $content = (string) $content;
        if ($content === '' || stripos($content, 'ZONELY:SECTION') === false)
            return $content;
        $clean = preg_replace(
            '/[ \t]*<!--\s*ZONELY:SECTION\s+(?:BEGIN|END|BLOCK)\b[^\r\n>]*-->[ \t]*(?:\r\n|\r|\n)?/i',
            '',
            $content
        );
        return is_string($clean) ? $clean : $content;
    }

    private function isEditable($file)
    {
        try {
            PathGuard::assertEditableExtension($file);
            return (int) @filesize($file) <= 2 * 1024 * 1024;
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function sftpRelative(array $root, $relative)
    {
        if ($root['id'] === 'theme')
            return 'Views/Themes/' . $root['theme'] . '/' . ltrim($relative, '/');
        if ($root['id'] === 'themes')
            return 'Views/Themes/' . ltrim($relative, '/');
        if ($root['id'] === 'drawers')
            return 'Views/Themes/Drawers/' . ltrim($relative, '/');
        if ($root['id'] === 'admin' || $root['id'] === 'admincp')
            return 'Admin/' . ltrim($relative, '/');
        return '';
    }

    private function syncPresentationMirrorAfterBrowserSave(array $root, $relative)
    {
        return;
    }

    private function rememberBrowserMirrorState($logical, $mirrorPath, $targetPath)
    {
        $domain = Runtime::domain() !== '' ? Runtime::domain() : 'localhost';
        $logical = PathGuard::normalizeRelative((string) $logical);
        if ($logical === '' || !is_file($mirrorPath))
            return;
        $stateDir = Runtime::root() . '/Files/Templates/.sftp-state/' . $domain;
        if (!is_dir($stateDir))
            @mkdir($stateDir, 0775, true);
        if (!is_dir($stateDir))
            return;
        $mirrorHash = @hash_file('sha256', $mirrorPath);
        if (!is_string($mirrorHash) || $mirrorHash === '')
            return;
        $overrideHash = is_file($targetPath) ? @hash_file('sha256', $targetPath) : '';
        $payload = array(
            'domain' => $domain,
            'path' => $logical,
            'mirrorHash' => $mirrorHash,
            'overrideHash' => is_string($overrideHash) ? $overrideHash : '',
            'origin' => 'browser-save',
            'updatedAt' => date('c')
        );
        @file_put_contents(
            $stateDir . '/' . sha1(strtolower($logical)) . '.json',
            json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            LOCK_EX
        );
    }

    private function presentationMirrorPath(array $root, $relative)
    {
        if (!$this->isPresentationRoot($root['id']))
            return '';
        $logical = $this->sftpRelative($root, $relative);
        if ($logical === '')
            return '';
        $mirrorRelative = preg_replace('/\.php$/i', '.tpl', (string) $logical);
        if (!is_string($mirrorRelative) || $mirrorRelative === '')
            return '';
        $mirrorRelative = preg_replace('~^Views/Themes/~i', 'Themes/', $mirrorRelative);
        $domain = Runtime::domain() !== '' ? Runtime::domain() : 'localhost';
        return Runtime::root() . '/Files/Templates/.sftp-converted/' . $domain . '/' . ltrim($mirrorRelative, '/');
    }

    private function clearPresentationMirrorAfterRevert(array $root, $relative)
    {
        return;
    }

    private function pullPresentationDirectoryChangesFromSftp(array $root, $relative)
    {
        return;
    }

    private function pullPresentationFileFromSftp(array $root, $relative)
    {
        return;
    }

    private function validatePresentationWrite(array $root, $relative)
    {
        if (!$this->isPresentationRoot($root['id']))
            return;
        $relative = PathGuard::normalizeRelative($relative);
        if ($relative === '' || strtolower((string) pathinfo($relative, PATHINFO_EXTENSION)) !== 'php')
            return;
        if (preg_match('~(^|/)(?:Styles|Scripts)/~i', $relative))
            return;
        if (strcasecmp((string) basename($relative), 'theme.json') === 0)
            return;

        $siteRoot = Runtime::root();
        if (!is_dir($siteRoot . '/Files/Src/MVC'))
            return;

        if ($root['id'] === 'admin' || $root['id'] === 'admincp') {
            if (!function_exists('mvc_admin_compiled_path')) {
                $adminBootstrap = $siteRoot . '/Files/Src/MVC/Admin/bootstrap.php';
                if (is_file($adminBootstrap))
                    require_once $adminBootstrap;
            }
            if (function_exists('mvc_admin_compiled_path')) {
                mvc_admin_compiled_path($siteRoot . '/Files/Src/Admin/' . ltrim($relative, '/'));
            }
            return;
        }

        $theme = isset($root['theme']) ? (string) $root['theme'] : '';
        $insideTheme = $relative;
        if ($root['id'] === 'themes' && preg_match('~^([^/]+)/(.*)$~', $relative, $match)) {
            $theme = PathGuard::sanitizeSlug((string) $match[1], '');
            $insideTheme = (string) $match[2];
        } elseif ($root['id'] === 'drawers') {
            $theme = 'Drawers';
        }
        if ($theme === '')
            $theme = $this->themeService->activeTheme();
        $mvcRoot = $siteRoot . '/Files/Src/MVC';
        if (!class_exists('\Zonely\MVC\TemplateRuntime\Renderer')) {
            $autoloader = $mvcRoot . '/Core/Autoloader.php';
            if (is_file($autoloader)) {
                require_once $autoloader;
                \Zonely\MVC\Core\Autoloader::register($mvcRoot);
            }
        }
        if (!function_exists('mvc_domain_template_override_path')) {
            $helpers = $mvcRoot . '/Support/helpers.php';
            if (is_file($helpers))
                require_once $helpers;
        }
        if (!class_exists('\Zonely\MVC\TemplateRuntime\Renderer')) {
            throw new \RuntimeException('Template compiler is not available for validation.');
        }
        $renderer = new \Zonely\MVC\TemplateRuntime\Renderer($mvcRoot);

        $guardKey = 'ZONELY_WORKSPACE_SKIP_SFTP_PULL';
        $hadGuard = array_key_exists($guardKey, $GLOBALS);
        $previousGuard = $hadGuard ? $GLOBALS[$guardKey] : null;
        $GLOBALS[$guardKey] = true;
        try {
            $renderer->validateLegacyPath($siteRoot . '/Files/Src/Views/Themes/' . $theme . '/' . ltrim($insideTheme, '/'));
        } finally {
            if ($hadGuard) {
                $GLOBALS[$guardKey] = $previousGuard;
            } else {
                unset($GLOBALS[$guardKey]);
            }
        }
    }

    private function breadcrumbs($relative)
    {
        $result = array(array('name' => '/', 'path' => ''));
        $current = array();
        foreach (array_filter(explode('/', $relative), 'strlen') as $part) {
            $current[] = $part;
            $result[] = array('name' => $part, 'path' => implode('/', $current));
        }
        return $result;
    }

    private function backupFile($rootId, $relative, $file)
    {
        $dir = PrivateStorage::ensure('workspace/file-backups/' . date('Y-m-d'));
        $name = preg_replace('/[^A-Za-z0-9._-]+/', '_', $rootId . '__' . $relative);
        @copy($file, $dir . '/' . date('His') . '-' . substr(hash_file('sha256', $file), 0, 12) . '-' . $name);
    }

    private function backupEntry($rootId, $relative, $path)
    {
        $dir = PrivateStorage::ensure('workspace/deleted/' . date('Y-m-d'));
        $name = preg_replace('/[^A-Za-z0-9._-]+/', '_', $rootId . '__' . $relative);
        $target = $dir . '/' . date('His') . '-' . $name;
        if (is_dir($path))
            $this->copyTree($path, $target);
        else
            @copy($path, $target);
    }

    private function collectArchiveFiles(array $root, $relative, array &$files, &$totalBytes)
    {
        $names = array();
        foreach ($this->directoryLocations($root, $relative) as $location) {
            if (!is_dir($location) || is_link($location))
                continue;
            foreach ((array) @scandir($location) as $entry) {
                if ($entry !== '.' && $entry !== '..' && !$this->shouldHide($root['id'], $relative, $entry))
                    $names[$entry] = true;
            }
        }
        foreach (array_keys($names) as $entry) {
            $itemRelative = ltrim($relative . '/' . $entry, '/');
            $effective = $this->effectivePath($root, $itemRelative);
            if ($effective === '' || !file_exists($effective) || is_link($effective))
                continue;
            if (is_dir($effective)) {
                $this->collectArchiveFiles($root, $itemRelative, $files, $totalBytes);
                continue;
            }
            $size = (int) @filesize($effective);
            $totalBytes += $size;
            if (count($files) >= 5000)
                throw new \RuntimeException('ZIP archive is limited to 5000 files.');
            if ($totalBytes > 30 * 1024 * 1024)
                throw new \RuntimeException('ZIP archive is limited to 30 MB of source files.');
            $files[$itemRelative] = $effective;
        }
    }

    private function copyTree($source, $destination)
    {
        if (!is_dir($destination))
            @mkdir($destination, 0770, true);
        $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($source, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::SELF_FIRST);
        foreach ($it as $item) {
            $target = $destination . '/' . substr($item->getPathname(), strlen($source) + 1);
            if ($item->isDir()) {
                if (!is_dir($target))
                    @mkdir($target, 0770, true);
            } else {
                $dir = dirname($target);
                if (!is_dir($dir))
                    @mkdir($dir, 0770, true);
                @copy($item->getPathname(), $target);
            }
        }
    }

    private function removeTree($path)
    {
        if (is_file($path) || is_link($path)) {
            if (!@unlink($path))
                throw new \RuntimeException('File could not be deleted.');
            return;
        }
        $it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS), \RecursiveIteratorIterator::CHILD_FIRST);
        foreach ($it as $item) {
            if ($item->isDir() && !$item->isLink())
                @rmdir($item->getPathname());
            else
                @unlink($item->getPathname());
        }
        if (!@rmdir($path))
            throw new \RuntimeException('Directory could not be deleted.');
    }
}
