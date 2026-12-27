<?php
declare(strict_types=1);

namespace Zonely\MVC\Admin\BootstrapPanel;

use PremiumCenter;
use PremiumLocal;
use PremiumUpdate;
use RuntimeException;
use Throwable;

final class StreamInstall
{
    public static function path(string $name): string
    {
        return PremiumUpdate::path(dirname(__DIR__, 5), $name);
    }

    private static function digest(string $path): ?string
    {
        clearstatcache(true, $path);
        if (is_link($path)) throw new RuntimeException('modified');
        if (!file_exists($path)) return null;
        if (!is_file($path) || !($hash = hash_file('sha256', $path))) throw new RuntimeException('disk');
        return $hash;
    }

    public static function clear(string $stage): void
    {
        if (is_link($stage)) throw new RuntimeException('disk');
        foreach (scandir($stage) ?: [] as $item) {
            if (preg_match('/^(?:[a-f0-9]{64}|piece\.tmp|progress\.json)$/D', $item)) @unlink($stage.'/'.$item);
        }
    }

    public static function preflight(array $pkg, string $stage, bool $download = true): void
    {
        $bytes = $download ? $pkg['total'] : 0;
        $largest = 0;
        foreach ($pkg['files'] as $name => $info) {
            $target = self::path($name);
            if (self::digest($target) !== $info['before']) throw new RuntimeException('modified');
            if (!is_writable(dirname($target))) throw new RuntimeException('disk');
            $old = is_file($target) ? filesize($target) : 0;
            $bytes += $old;
            $largest = max($largest, $info['bytes'], $old);
        }
        if (function_exists('disk_free_space')) {
            $free = @disk_free_space($stage);
            $dest = @disk_free_space(dirname(__DIR__, 5));
            if (($free !== false && $free < $bytes + $largest + 8388608)
                || ($dest !== false && $dest < $largest + 8388608)) throw new RuntimeException('disk');
        }
    }

    private static function replace(string $name, string $source, ?string $before, ?string $after): void
    {
        $target = self::path($name);
        $mode = is_file($target) ? fileperms($target) & 0777 : 0644;
        if ($after === null) {
            if (self::digest($target) !== $before || !unlink($target)) throw new RuntimeException('modified');
        } else {
            $tmp = dirname($target).'/.zs-'.bin2hex(random_bytes(16)).'.tmp';
            $mask = umask(0077);
            try {
                if (!copy($source, $tmp) || self::digest($tmp) !== $after || !chmod($tmp, $mode)) throw new RuntimeException('disk');
                if (self::digest(self::path($name)) !== $before) throw new RuntimeException('modified');
                if (!rename($tmp, $target)) throw new RuntimeException('disk');
            } finally {
                umask($mask);
                if (is_file($tmp)) @unlink($tmp);
            }
        }
        if (function_exists('opcache_invalidate')) @opcache_invalidate($target, true);
        if (self::digest($target) !== $after) throw new RuntimeException('integrity');
    }

    /** Retain the controller's backup layout and pending journal for automatic crash recovery. */
    public static function commit(string $stage, array $pkg, array $state): void
    {
        self::preflight($pkg, $stage, false);
        $private = PremiumLocal::dir();
        if (PremiumUpdate::state() !== $state || $pkg['until'] <= time()) throw new RuntimeException('changed');
        $id = bin2hex(random_bytes(12));
        $backup = $private.'/backup-'.$id;
        $journal = $private.'/update-pending.json';
        $files = $pkg['files'];
        // The new entry point may load SecureCore immediately. Publish it last.
        $entry = 'Files/Controllers/ControllersAll.php';
        if (isset($files[$entry])) {
            $main = $files[$entry];
            unset($files[$entry]);
            $files[$entry] = $main;
        }
        foreach ($files as $name => $info) {
            $source = $stage.'/'.hash('sha256', $name);
            if (!$info['bytes'] && !file_exists($source)) PremiumCenter::write($source, '');
            if (self::digest($source) !== $info['after'] || filesize($source) !== $info['bytes']) throw new RuntimeException('integrity');
        }
        if (!mkdir($backup, 0700)) throw new RuntimeException('disk');
        $record = ['state' => $state, 'files' => []];
        try {
            foreach ($files as $name => $info) {
                $old = $backup.'/'.hash('sha256', $name);
                if ($info['before'] !== null && (!copy(self::path($name), $old) || self::digest($old) !== $info['before'])) {
                    throw new RuntimeException('modified');
                }
                $record['files'][$name] = ['before' => $info['before'], 'after' => $info['after']];
            }
            PremiumCenter::write($backup.'/backup.json', json_encode($record, JSON_THROW_ON_ERROR));
            PremiumCenter::write($journal, $id);
        } catch (Throwable $error) {
            self::clear($backup);
            if (is_file($backup.'/backup.json')) @unlink($backup.'/backup.json');
            @rmdir($backup);
            throw $error;
        }
        try {
            foreach ($files as $name => $info) {
                self::replace($name, $stage.'/'.hash('sha256', $name), $info['before'], $info['after']);
            }
            $next = ['version' => $pkg['to'], 'applied' => time(), 'backup' => $id, 'schemaCount' => 0];
            PremiumCenter::write($private.'/release.json', json_encode($next, JSON_THROW_ON_ERROR));
            if (!unlink($journal)) throw new RuntimeException('disk');
        } catch (Throwable $error) {
            foreach (array_reverse($files, true) as $name => $info) {
                $hash = self::digest(self::path($name));
                if ($hash === $info['before']) continue;
                if ($hash !== $info['after']) throw new RuntimeException('modified');
                self::replace($name, $backup.'/'.hash('sha256', $name), $hash, $info['before']);
            }
            PremiumCenter::write($private.'/release.json', json_encode($state, JSON_THROW_ON_ERROR));
            PremiumCenter::write($private.'/update-paused', 'recovered');
            if (!unlink($journal)) throw new RuntimeException('disk');
            throw $error;
        }
        try {
            PremiumCenter::write($private.'/update-result.json', json_encode(['at' => time(), 'result' => 'updated']));
        } catch (Throwable) { error_log('Zonely update result could not be recorded'); }
    }
}
