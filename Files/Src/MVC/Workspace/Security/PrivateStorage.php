<?php

namespace Zonely\MVC\Workspace\Security;

use Zonely\MVC\Workspace\Core\Runtime;

final class PrivateStorage
{
    public static function root()
    {
        $configured = '';
        foreach (array('ZONELY_PRIVATE_STORAGE', 'ZONELY_WORKSPACE_PRIVATE_STORAGE') as $key) {
            if (defined($key)) {
                $configured = (string) constant($key);
                break;
            }
            if (isset($_ENV[$key]) && $_ENV[$key] !== '') {
                $configured = (string) $_ENV[$key];
                break;
            }
            if (function_exists('getenv')) {
                $value = getenv($key);
                if ($value !== false && $value !== '') {
                    $configured = (string) $value;
                    break;
                }
            }
        }

        if ($configured === '') {
            $configured = dirname(Runtime::root()) . '/zonely-private';
            if (!file_exists($configured) && !is_writable(dirname($configured)) && class_exists('PremiumLocal', false)) {
                $configured = \PremiumLocal::dir() . '/workspace-storage';
            }
        }

        $configured = rtrim(str_replace('\\', '/', $configured), '/');
        if ($configured === '') {
            throw new \RuntimeException('Private storage path is empty.');
        }

        if (!is_dir($configured) && !@mkdir($configured, 0770, true) && !is_dir($configured)) {
            throw new \RuntimeException('Private storage is not writable: ' . $configured);
        }
        if (!is_writable($configured)) {
            throw new \RuntimeException('Private storage is not writable: ' . $configured);
        }

        return $configured;
    }

    public static function path($relative)
    {
        $relative = PathGuard::normalizeRelative($relative);
        $root = self::root();
        $path = $root . ($relative !== '' ? '/' . $relative : '');
        return $path;
    }

    public static function ensure($relative)
    {
        $path = self::path($relative);
        if (!is_dir($path) && !@mkdir($path, 0770, true) && !is_dir($path)) {
            throw new \RuntimeException('Private directory could not be created.');
        }
        return $path;
    }
}
