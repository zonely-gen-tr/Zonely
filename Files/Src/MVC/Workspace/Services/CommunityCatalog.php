<?php

declare(strict_types=1);

namespace Zonely\MVC\Workspace\Services;

use RuntimeException;
use Zonely\MVC\Workspace\Core\Runtime;
use Zonely\MVC\Workspace\Security\PrivateStorage;
use Zonely\MVC\Workspace\Security\RequestGuard;

final class CommunityCatalog
{
    private static function path(string $type): string
    {
        return PrivateStorage::ensure('catalog/' . Runtime::domain()) . '/' . $type . '.json';
    }

    private static function verified(string $type, array $signed): array
    {
        \p2_load_PremiumCenter();
        $data = \PremiumCenter::verify($signed, 'start.catalog');
        if (($data['type'] ?? null) !== $type ||
            $data['until'] < time() ||
            $data['issued'] > time() + 120 ||
            ($data['domain'] ?? null) !== \PremiumLocal::host($_SERVER['HTTP_HOST'] ?? ''))
            throw new RuntimeException('Katalog geçersiz.');
        return $data;
    }

    public static function rows(string $type): array
    {
        try {
            $raw = @file_get_contents(self::path($type));
            if (!$raw)
                return [];
            return self::verified($type, json_decode($raw, true, 8, JSON_THROW_ON_ERROR))['items'];
        } catch (\Throwable $e) {
            return [];
        }
    }

    private static function exchange(string $type, string $op, array $fields = []): array
    {
        try {
            if (defined('ZONELY_PANEL_PREVIEW'))
                throw new RuntimeException();
            \p2_load_PremiumCenter();
            $nonce = bin2hex(random_bytes(16));
            $signed = \PremiumCenter::request('catalog', ['type' => $type, 'nonce' => $nonce, 'operation' => $op] + $fields);
            $data = self::verified($type, $signed);
            if (!hash_equals($nonce, $data['nonce']))
                throw new RuntimeException();
            \PremiumCenter::write(self::path($type), json_encode($signed, JSON_THROW_ON_ERROR));
            return $data['items'];
        } catch (\Throwable $e) {
            if ($e->getMessage() === 'hub_400')
                throw new RuntimeException('Paket adını, sürümü ve depo bilgilerini kontrol edin. Aynı sürüm tekrar gönderilemez.');
            throw new RuntimeException('Zonely kataloğuna bağlanılamadı.');
        }
    }

    public static function approved(string $type): array
    {
        $items = [];
        foreach (self::rows($type) as $item) {
            if ($item['status'] !== 'approved')
                continue;
            $slug = $item['slug'];
            $url = 'https://github.com/' . $item['repo'] . '/releases/download/v' . $item['version'] . '/';
            $items[$slug] = ['id' => $slug, 'name' => $slug, 'version' => $item['version'], 'repo' => $item['repo'],
                'author' => explode('/', $item['repo'])[0], 'sha256' => $item['digest'], 'url' => $url . $slug . '.zip',
                'light' => !empty($item['has_preview']) ? $url . 'preview-light.webp' : '',
                'dark' => !empty($item['has_preview']) ? $url . 'preview-dark.webp' : ''];
        }
        return $items;
    }

    public static function route(string $type, string $op, ThemeService $themes, ModuleService $modules): array
    {
        if (!in_array($type, ['module', 'theme'], true))
            throw new RuntimeException('Tür geçersiz.');
        if ($op === 'state') {
            $result = ['csrf' => RequestGuard::token('workspace'), 'items' => self::rows($type)];
            if ($type === 'module') {
                $result['installed'] = array_map(static fn($v) => ['id' => $v['id'], 'version' => $v['version'] ?? '', 'active' => !empty($v['applied'])], $modules->listModules()['modules']);
            }
            return $result;
        }
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST')
            throw new RuntimeException('POST gerekli.');
        if ($op === 'submit') {
            if (($_POST['public'] ?? '') !== '1')
                throw new RuntimeException('Paylaşım onayı gerekli.');
            $entry = [];
            foreach (['slug', 'version', 'repo', 'digest'] as $field)
                $entry[$field] = trim((string) ($_POST[$field] ?? ''));
            $entry['digest'] = strtolower($entry['digest']);
            $entry['has_preview'] = ($_POST['preview'] ?? '') === '1';
            return ['items' => self::exchange($type, 'submit', ['public' => true, 'entry' => $entry])];
        }
        if ($op === 'withdraw')
            return ['items' => self::exchange($type, 'withdraw', ['review' => (int) ($_POST['review'] ?? 0)])];
        $official = new OfficialThemeService();
        if ($op === 'install' && $type === 'module') {
            $id = (string) ($_POST['slug'] ?? '');
            $row = self::approved($type)[$id] ?? null;
            if (!$row)
                throw new RuntimeException('Onaylı sürüm bulunamadı.');
            return $modules->installCatalogRelease($row, $official, false);
        }
        if ($op !== 'refresh')
            throw new RuntimeException('Geçersiz işlem.');
        $folder = dirname(self::path($type));
        $lock = fopen($folder . '/' . $type . '.lock', 'c+');
        if (!$lock || !flock($lock, LOCK_EX | LOCK_NB))
            return ['busy' => true];
        try {
            $next = (int) stream_get_contents($lock);
            if ($next > time())
                return ['cached' => true];
            $ok = true;
            try {
                self::exchange($type, 'list');
            } catch (\Throwable $e) {
                $ok = false;
            }
            $completed = 0;
            $failed = 0;
            $releases = $type === 'theme' ? $official->available() : self::approved('module');
            foreach ($releases as $row) {
                try {
                    $changed = $type === 'theme' ? $official->upgrade($row) : $modules->installCatalogRelease($row, $official, true);
                    if ($changed)
                        $completed++;
                } catch (\Throwable $e) {
                    $failed++;
                    error_log('Zonely catalog ' . $type . ' ' . $row['id'] . ' ' . $row['version'] . ' ' . get_class($e));
                }
            }
            rewind($lock);
            ftruncate($lock, 0);
            fwrite($lock, (string) (time() + (($failed || !$ok) ? 300 : 3000)));
            return ['updated' => $completed, 'failed' => $failed, 'connected' => $ok];
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }
}
