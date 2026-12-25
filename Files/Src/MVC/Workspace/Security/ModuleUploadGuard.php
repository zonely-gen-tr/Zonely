<?php

namespace Zonely\MVC\Workspace\Security;

if (!class_exists(PathGuard::class, false))
    require_once __DIR__ . '/PathGuard.php';
if (!class_exists(ZipGuard::class, false))
    require_once __DIR__ . '/ZipGuard.php';

final class ModuleUploadGuard
{
    public static function accepts(array $server, array $query, array $file): bool
    {
        if (($server['REQUEST_METHOD'] ?? '') !== 'POST' || ($file['index'] ?? null) !== null)
            return false;
        $main = $query['main'] ?? '';
        $container = $query['container'] ?? '';
        $field = $file['field'] ?? '';
        if ($main === 'Templates' && $container === 'TemplatesModulesUploadController')
            return $field === 'archive';
        if ($main === 'Workspace' && $container === 'WorkspaceModuleUploadController')
            return $field === 'module_zip';
        $path = (string) parse_url($server['REQUEST_URI'] ?? '', PHP_URL_PATH);
        return $field === 'module_zip' && in_array($path, [
            '/Files/Src/MVC/Workspace/Http/module_upload.php',
            '/Files/Src/MVC/Http/Endpoints/workspace-module-upload.php'
        ], true);
    }

    public static function inspect(string $archive, ?string &$addonKind = null): array
    {
        $addonKind = null;
        $guard = new ZipGuard(1500, 30 * 1024 * 1024, 4 * 1024 * 1024, 30 * 1024 * 1024);
        $entries = $guard->inspect($archive, ['php', 'tpl', 'js', 'css', 'json', 'txt', 'md', 'svg', 'png', 'jpg', 'jpeg', 'webp', 'gif', 'avif', 'po', 'pot'], false);
        $names = [];
        foreach ($entries as $entry)
            $names[] = $entry['name'];
        $prefix = '';
        if ($names) {
            $first = explode('/', $names[0])[0] . '/';
            $single = true;
            foreach ($names as $name)
                if (strpos($name, $first) !== 0)
                    $single = false;
            if ($single)
                $prefix = $first;
        }
        $manifest = null;
        foreach ($entries as $entry) {
            $name = $prefix !== '' ? substr($entry['name'], strlen($prefix)) : $entry['name'];
            if (in_array(strtolower($name), ['config.json', 'module.json', 'manifest.json', 'manifest/config.json'], true)) {
                if (strlen($entry['content']) > 128 * 1024)
                    throw new \RuntimeException('Module manifest exceeds 128 KiB.');
                $value = json_decode($entry['content'], true, 32);
                if (!is_array($value) || empty($value['id']) && empty($value['name']))
                    throw new \RuntimeException('Invalid module manifest.');
                if ($manifest !== null)
                    throw new \RuntimeException('Module ZIP contains multiple manifests.');
                $manifest = $value;
                $manifestName = strtolower($name);
            }
            $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if ($extension === 'php') {
                if (preg_match('~^(?:site|admin|drawers)/~i', $name)) {
                    PathGuard::assertNoExecutablePhp($entry['content']);
                } elseif (preg_match('~^(?:api|module_api|apis)/[a-zA-Z0-9_/-]+\.php$~D', $name)) {
                    if (strlen($entry['content']) > 256 * 1024)
                        throw new \RuntimeException('Module API file exceeds 256 KiB.');
                    PathGuard::assertSafeUntrustedPhp($entry['content']);
                } else {
                    throw new \RuntimeException('Executable PHP is restricted to module API files.');
                }
            } else {
                PathGuard::assertNoExecutablePhp($entry['content']);
            }
            if ($extension === 'svg' && preg_match('~<(?:script|iframe|object|embed|foreignObject)\b|\bon[a-z]+\s*=|javascript\s*:~i', $entry['content'])) {
                throw new \RuntimeException('Unsafe module SVG.');
            }
        }
        if ($manifest === null)
            throw new \RuntimeException('Module manifest is required.');
        $addonKind = 'legacy';
        if ($manifestName === 'module.json') {
            $private = ($manifest['public'] ?? null) === false &&
                in_array($manifest['visibility'] ?? 'hidden', ['hidden', 'private'], true);
            $addonKind = $private ? 'private' : 'workspace';
        }
        return $entries;
    }
}
