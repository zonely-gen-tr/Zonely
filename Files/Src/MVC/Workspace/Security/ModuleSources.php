<?php

namespace Zonely\MVC\Workspace\Security;

require_once __DIR__ . '/ModuleUploadGuard.php';

final class ModuleSources
{
    public static function publish(string $siteRoot, string $domain, string $id, string $archive): array
    {
        if (!preg_match('/^[a-z0-9][a-z0-9.-]*$/D', $domain) ||
            strpos($domain, '..') !== false ||
            !preg_match('/^[A-Za-z0-9][A-Za-z0-9_-]*$/D', $id))
            throw new \RuntimeException('Invalid module source identity.');
        $entries = ModuleUploadGuard::inspect($archive);
        $root = rtrim($siteRoot, '/\\') . '/Files/Templates/.sftp-converted/' . $domain . '/Modules/' . $id;
        $base = rtrim($siteRoot, '/\\');
        if (is_link($base . '/Files') || is_link($base . '/Files/Templates'))
            throw new \RuntimeException('Module source root cannot be a symbolic link.');
        self::directory($root, $base);
        $statePath = $root . '/.source-state.json';
        if (is_link($statePath) || is_link($root . '/.htaccess'))
            throw new \RuntimeException('Module source metadata cannot be a symbolic link.');
        $old = is_file($statePath) ? json_decode((string) file_get_contents($statePath), true) : [];
        if (!is_array($old))
            $old = [];
        $files = ['package.zip' => (string) file_get_contents($archive)];
        foreach ($entries as $entry) {
            $name = $entry['name'];
            if (strtolower(pathinfo($name, PATHINFO_EXTENSION)) === 'php')
                $name .= '.txt';
            $files['source/' . $name] = $entry['content'];
        }
        $written = [];
        $conflicts = [];
        $state = $old;
        foreach ($files as $relative => $content) {
            $target = PathGuard::joinInside($root, $relative);
            self::directory(dirname($target), $base);
            if (is_link($target))
                throw new \RuntimeException('Module source cannot replace a symbolic link.');
            $hash = hash('sha256', $content);
            $current = is_file($target) ? hash_file('sha256', $target) : null;
            if ($current !== null && $current !== $hash && ($old[$relative] ?? null) !== $current) {
                $conflicts[] = $relative;
                continue;
            }
            if ($current !== $hash) {
                $temporary = tempnam(dirname($target), '.module-source-');
                if ($temporary === false)
                    throw new \RuntimeException('Cannot prepare module source.');
                try {
                    if (file_put_contents($temporary, $content, LOCK_EX) !== strlen($content) || !rename($temporary, $target)) {
                        throw new \RuntimeException('Cannot export module source.');
                    }
                    @chmod($target, 0660);
                } finally {
                    if (is_file($temporary))
                        @unlink($temporary);
                }
            }
            $state[$relative] = $hash;
            $written[] = $relative;
        }
        if (file_put_contents($statePath, json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX) === false ||
                file_put_contents($root . '/.htaccess', "Require all denied\nDeny from all\n", LOCK_EX) === false) {
            throw new \RuntimeException('Cannot protect module source directory.');
        }
        return ['path' => 'Modules/' . $id, 'written' => $written, 'conflicts' => $conflicts, 'activation' => 'explicit validated module import'];
    }

    private static function directory(string $path, string $base): void
    {
        $relative = substr(str_replace('\\', '/', $path), strlen(str_replace('\\', '/', $base)));
        $current = $base;
        foreach (explode('/', trim($relative, '/')) as $part) {
            $current .= '/' . $part;
            if (is_link($current))
                throw new \RuntimeException('Module source path contains a symbolic link.');
            if (!is_dir($current) && !mkdir($current, 0770))
                throw new \RuntimeException('Cannot create module source directory.');
        }
    }
}
