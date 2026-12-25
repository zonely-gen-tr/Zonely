<?php

namespace Zonely\MVC\Workspace\Services;

use Zonely\MVC\Workspace\Core\Runtime;
use Zonely\MVC\Workspace\Security\PathGuard;
use Zonely\MVC\Workspace\Security\PrivateStorage;

final class PresentationRollbackService
{
    public static function stage($rootId, $relative, $target)
    {
        $rootId = self::safeRootId($rootId);
        $relative = PathGuard::normalizeRelative((string) $relative);
        $target = (string) $target;
        if ($rootId === '' || $relative === '' || $target === '')
            return false;

        $hadTarget = is_file($target);
        $content = $hadTarget ? @file_get_contents($target) : '';
        if ($hadTarget && $content === false) {
            throw new \RuntimeException('Previous working template could not be read for rollback.');
        }
        if (is_string($content) && strlen($content) > 2 * 1024 * 1024) {
            throw new \RuntimeException('Previous working template is too large for rollback.');
        }

        $record = array(
            'version' => 1,
            'domain' => Runtime::domain(),
            'root' => $rootId,
            'relative' => $relative,
            'hadTarget' => $hadTarget,
            'content' => $hadTarget ? base64_encode((string) $content) : '',
            'createdAt' => time(),
        );
        $path = self::recordPath($rootId, $relative, true);
        $tmp = $path . '.tmp-' . getmypid() . '-' . substr(sha1(uniqid('', true)), 0, 8);
        $json = json_encode($record, JSON_UNESCAPED_SLASHES);
        if (!is_string($json) || @file_put_contents($tmp, $json, LOCK_EX) === false) {
            @unlink($tmp);
            throw new \RuntimeException('Template rollback snapshot could not be written.');
        }
        if (!@rename($tmp, $path)) {
            @unlink($tmp);
            throw new \RuntimeException('Template rollback snapshot could not be activated.');
        }
        return true;
    }

    public static function restore($rootId, $relative, $target)
    {
        $rootId = self::safeRootId($rootId);
        $relative = PathGuard::normalizeRelative((string) $relative);
        $target = (string) $target;
        if ($rootId === '' || $relative === '' || $target === '')
            return false;

        $path = self::recordPath($rootId, $relative, false);
        if ($path === '' || !is_file($path))
            return false;
        $decoded = json_decode((string) @file_get_contents($path), true);
        if (!is_array($decoded) ||
                (string) ($decoded['domain'] ?? '') !== Runtime::domain() ||
                (string) ($decoded['root'] ?? '') !== $rootId ||
                (string) ($decoded['relative'] ?? '') !== $relative) {
            return false;
        }

        self::archiveBrokenTarget($rootId, $relative, $target);
        $hadTarget = !empty($decoded['hadTarget']);
        if ($hadTarget) {
            $content = base64_decode((string) ($decoded['content'] ?? ''), true);
            if (!is_string($content))
                return false;
            $dir = dirname($target);
            if (!is_dir($dir) && !@mkdir($dir, 0775, true) && !is_dir($dir))
                return false;
            if (@file_put_contents($target, $content, LOCK_EX) === false)
                return false;
        } else {
            if (is_file($target) && !@unlink($target))
                return false;
        }
        clearstatcache(true, $target);
        return true;
    }

    public static function clear($rootId, $relative)
    {
        $rootId = self::safeRootId($rootId);
        $relative = PathGuard::normalizeRelative((string) $relative);
        if ($rootId === '' || $relative === '')
            return;
        $path = self::recordPath($rootId, $relative, false);
        if ($path !== '' && is_file($path))
            @unlink($path);
    }

    private static function recordPath($rootId, $relative, $createDirectory)
    {
        $domain = Runtime::domain();
        $dirRelative = 'workspace/runtime-fallbacks/' . $domain . '/' . $rootId;
        try {
            $dir = $createDirectory ? PrivateStorage::ensure($dirRelative) : PrivateStorage::path($dirRelative);
        } catch (\Throwable $error) {
            if ($createDirectory)
                throw $error;
            return '';
        }
        if (!$createDirectory && !is_dir($dir))
            return '';
        return rtrim($dir, '/\\') . '/' . hash('sha256', $relative) . '.json';
    }

    private static function archiveBrokenTarget($rootId, $relative, $target)
    {
        if (!is_file($target))
            return;
        try {
            $dir = PrivateStorage::ensure('workspace/runtime-failures/' . date('Y-m-d') . '/' . Runtime::domain());
            $name = preg_replace('/[^A-Za-z0-9._-]+/', '_', $rootId . '__' . $relative);
            @copy($target, $dir . '/' . date('His') . '-' . substr(hash_file('sha256', $target), 0, 12) . '-' . $name);
        } catch (\Throwable $ignore) {
        }
    }

    private static function safeRootId($rootId)
    {
        $rootId = strtolower(trim((string) $rootId));
        return preg_match('/^[a-z0-9_-]+$/', $rootId) ? $rootId : '';
    }
}
