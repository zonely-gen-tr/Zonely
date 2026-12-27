<?php
declare(strict_types=1);

namespace Zonely\MVC\Admin\BootstrapPanel;

use PremiumCenter;
use PremiumLocal;
use PremiumUpdate;
use RuntimeException;
use Throwable;

require_once __DIR__ . '/StreamTransport.php';
require_once __DIR__ . '/StreamInstall.php';

final class StreamUpdate
{
    private const PIECE = 4194304;
    private const INDEX = 1048576;
    private const KIND = 'start.stream.v1';
    private string $dir;
    private string $cache;

    public function __construct(private readonly \Closure $fetch)
    {
        $this->dir = PremiumLocal::dir();
        $this->cache = $this->dir . '/stream-offer.json';
    }

    public static function respond(array $account, array $permissions): never
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: private, no-store');
        header('X-Content-Type-Options: nosniff');
        $mode = $_SERVER['HTTP_X_ZONELY_STREAM'] ?? '';
        $method = $_SERVER['REQUEST_METHOD'] ?? '';
        try {
            \p2_load_PremiumLocal();
            \p2_load_PremiumCenter();
            $uid = (int) ($account['id'] ?? 0);
            if (!PremiumLocal::secureTransport() || $uid <= 0 || empty($account['loginToken'])
                || !empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__']) || \ZonelyApiAccess::isPrincipal($uid)
                || !in_array('settings', $permissions, true) || !in_array('upgrades', $permissions, true)
                || \getMergedPermissionsCheck($uid, 'settings') !== 'true'
                || !in_array($mode, ['versions', 'panel'], true) || !in_array($method, ['GET','POST'], true)) {
                self::denied();
            }
            PremiumLocal::session();
            $digest = null;
            if ($method === 'POST') {
                $digest = $_POST['digest'] ?? '';
                if ($mode !== 'panel' || !PremiumLocal::post() || ($_POST['action'] ?? '') !== 'start_apply'
                    || !self::hashString($digest)) self::denied();
            }
            $csrf = $_SESSION['p2_form'];
            session_write_close();
            $license = PremiumLocal::license();
            if (($license['plan'] ?? '') !== 'start' || !str_starts_with((string) ($license['id'] ?? ''), 'start-')) self::denied();
            \p2_load_PremiumUpdate();
            $client = new self(StreamTransport::fetch(...));
            $result = $client->request($mode === 'versions', $digest);
            if ($digest === null) {
                $result['csrf'] = $csrf;
                $result['session'] = hash('sha256', 'start-notice:'.$uid.':'.$csrf);
            }
            echo json_encode($result, JSON_THROW_ON_ERROR);
        } catch (Throwable $error) {
            $message = self::message($error);
            if ($method === 'GET' && $mode === 'versions' && class_exists(PremiumUpdate::class, false)) {
                try {
                    echo json_encode(['error' => $message, 'versions' => PremiumUpdate::versions(), 'offer' => null], JSON_THROW_ON_ERROR);
                    exit;
                } catch (Throwable) {}
            }
            http_response_code(409);
            echo json_encode(['message' => $message]);
        }
        exit;
    }

    private static function denied(): never
    {
        http_response_code(403);
        exit('{}');
    }

    private static function message(Throwable $error): string
    {
        return match ($error->getMessage()) {
            'modified' => 'Yerel dosyalar değişmiş. Üzerine yazılmadı.',
            'busy' => 'Başka bir güncelleme sürüyor.',
            'changed' => 'Güncelleme değişti. Sayfayı yenileyin.',
            'disk' => 'Güncelleme için boş alanı ve yazma izinlerini kontrol edin.',
            'signature', 'integrity', 'kind' => 'Güncelleme doğrulanamadı. Kurulum durduruldu.',
            'transport' => 'Güncelleme indirilemedi. Bağlantıyı kontrol edip tekrar deneyin.',
            default => 'Güncelleme tamamlanamadı. Sunucu kaydını ve dosya izinlerini kontrol edin.',
        };
    }

    private static function hashString(mixed $value): bool
    {
        return is_string($value) && preg_match('/^[0-9a-f]{64}$/D', $value) === 1;
    }

    private static function check(array $envelope, int $from): array
    {
        $pkg = PremiumCenter::verify($envelope, self::KIND);
        if (($pkg['from'] ?? null) !== $from || !is_int($pkg['to'] ?? null) || $pkg['to'] <= $from
            || !is_int($pkg['until'] ?? null) || $pkg['until'] <= time() || !self::hashString($pkg['head'] ?? null)
            || empty($pkg['files']) || !is_array($pkg['files']) || count($pkg['files']) > 200
            || array_key_exists('schema', $pkg) || !is_string($pkg['notes'] ?? null) || strlen($pkg['notes']) > 1200) {
            throw new RuntimeException('changed');
        }
        $seen = [];
        $total = 0;
        foreach ($pkg['files'] as $path => $info) {
            if (!is_string($path) || isset($seen[strtolower($path)]) || !is_array($info)
                || !array_key_exists('before', $info) || ($info['before'] !== null && !self::hashString($info['before']))
                || !self::hashString($info['after'] ?? null) || !is_int($info['bytes'] ?? null)
                || $info['bytes'] < 0 || $info['bytes'] > PHP_INT_MAX - $total) throw new RuntimeException('integrity');
            StreamInstall::path($path);
            $seen[strtolower($path)] = true;
            $total += $info['bytes'];
        }
        if ($total < 1) throw new RuntimeException('integrity');
        $pkg['total'] = $total;
        $pkg['digest'] = hash('sha256', $envelope['payload']);
        return $pkg;
    }

    public function request(bool $versions, ?string $digest): array
    {
        if (!$versions && $digest === null && (is_file($this->dir.'/update-paused') || !(PremiumLocal::config()['auto_update'] ?? true))) {
            return ['offer' => null];
        }
        $lock = fopen($this->dir.'/update-check.lock', 'c+');
        if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) throw new RuntimeException('busy');
        try {
            if (is_file($this->dir.'/update-pending.json')) throw new RuntimeException('busy');
            $state = PremiumUpdate::state();
            $from = $state['version'];
            $saved = is_file($this->cache) ? json_decode((string) file_get_contents($this->cache), true) : null;
            if ($digest !== null) {
                if (($saved['from'] ?? null) !== $from || !isset($saved['release'])) throw new RuntimeException('changed');
                $pkg = self::check($saved['release'], $from);
                if (!hash_equals($pkg['digest'], $digest)) throw new RuntimeException('changed');
                return $this->advance($pkg, $state);
            }
            if ($versions || ($saved['from'] ?? null) !== $from || ($saved['expires'] ?? 0) <= time()) {
                $out = fopen('php://memory', 'w+b');
                try {
                    $pkg = $envelope = null;
                    if (($this->fetch)($from, "stream-$from.json", $out, self::INDEX)) {
                        $envelope = json_decode(stream_get_contents($out), true, 4, JSON_THROW_ON_ERROR);
                        $pkg = self::check($envelope, $from);
                    }
                    $saved = ['from' => $from, 'release' => $envelope, 'expires' => min(time() + 21600, $pkg['until'] ?? PHP_INT_MAX)];
                    PremiumCenter::write($this->cache, json_encode($saved, JSON_THROW_ON_ERROR));
                } catch (Throwable $e) {
                    if (($saved['from'] ?? null) !== $from || empty($saved['release'])) {
                        PremiumCenter::write($this->cache, json_encode(['from' => $from, 'expires' => time() + 60]));
                    }
                    throw $e;
                } finally { fclose($out); }
            } else {
                $pkg = isset($saved['release']) ? self::check($saved['release'], $from) : null;
            }
            $offer = $pkg ? array_intersect_key($pkg, array_flip(['from','to','published','notes','digest','total'])) : null;
            $result = ['offer' => $offer];
            if ($versions) $result['versions'] = PremiumUpdate::versions();
            return $result;
        } finally { fclose($lock); }
    }

    /** Each signed head authenticates the next 32-byte digest and up to 4 MiB of file data. */
    private function advance(array $pkg, array $state): array
    {
        $stage = $this->dir.'/stream-stage';
        if (is_link($stage) || (!is_dir($stage) && !mkdir($stage, 0700))) throw new RuntimeException('disk');
        $file = $stage.'/progress.json';
        $cursor = is_file($file) ? json_decode((string) file_get_contents($file), true) : [];
        if (($cursor['digest'] ?? '') !== $pkg['digest']) {
            StreamInstall::clear($stage);
            $cursor = ['digest' => $pkg['digest'], 'offset' => 0, 'next' => $pkg['head']];
            StreamInstall::preflight($pkg, $stage);
        }
        $offset = $cursor['offset'];
        $total = $pkg['total'];
        if (!is_int($offset) || $offset < 0 || $offset > $total || !self::hashString($cursor['next'])) throw new RuntimeException('integrity');
        if ($offset < $total) {
            $length = min(self::PIECE, $total - $offset);
            $part = $stage.'/piece.tmp';
            if (is_link($part) || !($fp = fopen($part, 'w+b'))) throw new RuntimeException('disk');
            try {
                $hash = $cursor['next'];
                if (!($this->fetch)($pkg['from'], "part-$hash.bin", $fp, $length + 32)
                    || fstat($fp)['size'] !== $length + 32 || hash_file('sha256', $part) !== $hash) throw new RuntimeException('integrity');
                $cursor['next'] = bin2hex(fread($fp, 32));
                if (($offset + $length === $total) !== ($cursor['next'] === str_repeat('0', 64))) throw new RuntimeException('integrity');
                self::append($stage, $pkg['files'], $fp, $offset, $length);
                $cursor['offset'] += $length;
                PremiumCenter::write($file, json_encode($cursor, JSON_THROW_ON_ERROR));
            } finally { fclose($fp); @unlink($part); }
            return ['result' => 'downloading', 'bytes' => $cursor['offset'], 'total' => $total];
        }
        try {
            StreamInstall::commit($stage, $pkg, $state);
        } catch (Throwable $error) {
            if ($error->getMessage() === 'integrity') StreamInstall::clear($stage);
            throw $error;
        }
        StreamInstall::clear($stage);
        foreach ([$this->cache, $this->dir.'/update-offer.json'] as $cache) if (is_file($cache)) @unlink($cache);
        return ['result' => 'updated'];
    }

    private static function append(string $stage, array $files, $input, int $offset, int $length): void
    {
        foreach ($files as $name => $info) {
            if ($offset >= $info['bytes']) { $offset -= $info['bytes']; continue; }
            $path = $stage.'/'.hash('sha256', $name);
            if (is_link($path) || !($out = fopen($path, 'c+b'))) throw new RuntimeException('disk');
            try {
                $n = min($length, $info['bytes'] - $offset);
                if (fstat($out)['size'] < $offset || !ftruncate($out, $offset) || fseek($out, $offset) !== 0
                    || stream_copy_to_stream($input, $out, $n) !== $n || !fflush($out)) throw new RuntimeException('disk');
                $offset = 0;
                $length -= $n;
                if (!$length) return;
            } finally { fclose($out); }
        }
        throw new RuntimeException('integrity');
    }
}
