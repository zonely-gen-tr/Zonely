<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

final class DiscordMirrorStore
{
    private ?string $directory;

    public function __construct(string $root, string $siteIdentity)
    {
        if (!function_exists("p2_load_PremiumLocal")) {
            $__p2Unit = "@boot";
            require dirname(__DIR__, 3) . "/Controllers/ControllersAll.php";
        }
        \p2_load_PremiumLocal();
        $this->directory = $siteIdentity === '' ? null : \PremiumLocal::dir() . '/DiscordMirror/' . hash('sha256', $siteIdentity);
    }

    public static function runtime(): self
    {
        if (defined('DB_NAME') && (string) DB_NAME !== '') {
            return new self(__ROOT__, implode("\0", ['database', (string) (defined('DB_HOST') ? DB_HOST : ''),
                (string) (defined('DB_PORT') ? DB_PORT : ''), (string) DB_NAME]));
        }
        $settings = $GLOBALS['getSettings'] ?? [];
        $url = trim((string) (($settings['siteURL'] ?? '') ?: ($settings['siteurl'] ?? '')));
        if ($url !== '' && !str_contains($url, '://'))
            $url = 'https://' . $url;
        $host = strtolower(rtrim((string) parse_url($url, PHP_URL_HOST), '.'));
        return new self(__ROOT__, $host);
    }

    public function read(string $name): array
    {
        if ($this->directory === null)
            return [];
        $path = $this->directory . '/' . $name . '.php';
        if (!is_file($path))
            return [];
        if (!defined('ZONELY_DISCORD_MIRROR_STORAGE'))
            define('ZONELY_DISCORD_MIRROR_STORAGE', true);
        return require $path;
    }

    public function write(string $name, array $data): void
    {
        $path = $this->directory . '/' . $name . '.php';
        $temporary = $this->directory . '/.pending-' . bin2hex(random_bytes(12)) . '.php';
        $source = '<?php if (!defined("ZONELY_DISCORD_MIRROR_STORAGE")) { http_response_code(404); exit; } return '
            . var_export($data, true) . ';';
        try {
            if (file_put_contents($temporary, $source) !== strlen($source) ||
                    !chmod($temporary, 0600) ||
                    !rename($temporary, $path)) {
                throw new \RuntimeException('Discord mirror storage write failed');
            }
            if (function_exists('opcache_invalidate'))
                @opcache_invalidate($path, true);
        } finally {
            if (is_file($temporary))
                unlink($temporary);
        }
    }

    public function locked(string $name, callable $operation): mixed
    {
        if ($this->directory === null)
            throw new \RuntimeException('Discord mirror site identity is unavailable');
        if (!is_dir($this->directory) && !@mkdir($this->directory, 0700, true) && !is_dir($this->directory)) {
            throw new \RuntimeException('Discord mirror storage is unavailable');
        }
        $lock = fopen($this->directory . '/' . $name . '.lock', 'c');
        if (!$lock)
            throw new \RuntimeException('Discord mirror lock is unavailable');
        try {
            if (!flock($lock, LOCK_EX))
                throw new \RuntimeException('Discord mirror lock failed');
            try {
                return $operation();
            } finally {
                flock($lock, LOCK_UN);
            }
        } finally {
            fclose($lock);
        }
    }

    private function key(bool $create = false): string
    {
        $environment = getenv('ZONELY_DISCORD_MIRROR_KEY');
        if (is_string($environment) && $environment !== '')
            return hash('sha256', $environment, true);
        $key = $this->read('key');
        if ($key === [] && $create) {
            $key = ['value' => base64_encode(random_bytes(32))];
            $this->write('key', $key);
        }
        $decoded = base64_decode($key['value'] ?? '', true);
        if (!is_string($decoded) || strlen($decoded) !== 32)
            throw new \RuntimeException('Discord mirror key is unavailable');
        return $decoded;
    }

    public function seal(string $secret): string
    {
        $iv = random_bytes(12);
        $cipher = openssl_encrypt($secret, 'aes-256-gcm', $this->key(true), OPENSSL_RAW_DATA, $iv, $tag);
        if ($cipher === false)
            throw new \RuntimeException('Discord mirror encryption failed');
        return base64_encode($iv . $tag . $cipher);
    }

    public function open(string $envelope): string
    {
        $raw = base64_decode($envelope, true);
        if ($raw === false || strlen($raw) < 29)
            throw new \RuntimeException('Invalid Discord mirror secret');
        $secret = openssl_decrypt(substr($raw, 28), 'aes-256-gcm', $this->key(), OPENSSL_RAW_DATA,
            substr($raw, 0, 12), substr($raw, 12, 16));
        if ($secret === false)
            throw new \RuntimeException('Discord mirror decryption failed');
        return $secret;
    }
}
