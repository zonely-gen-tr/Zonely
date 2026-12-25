<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

require_once __DIR__ . '/DiscordMirrorStore.php';
require_once __DIR__ . '/DiscordMirrorI18n.php';

final class DiscordMirrorError extends \RuntimeException
{
    public function __construct(
        string $key,
        int $status,
        public readonly int $retryAfter = 0
    ) {
        parent::__construct(DiscordMirrorI18n::text($key), $status);
    }
}

final class DiscordMirrorApi
{
    public function __construct(
        private DiscordMirrorStore $store,
        private ?\Closure $transport = null
    ) {}

    public function request(string $token, string $path, ?array $body = null): array
    {
        $method = $body === null ? 'GET' : 'POST';
        $route = explode('?', $path, 2)[0];
        $shape = preg_replace('~^(/webhooks/\d+)/[^/]+$~', '$1/{token}', $route);
        $shape = preg_replace('~(/(?:members|thread-members)/)\d+$~', '$1{id}', $shape);
        $key = hash('sha256', $method . ' ' . $shape);
        $limits = $this->store->read('limits');
        $bucket = $limits['routes'][$key] ?? $key;
        $now = microtime(true);
        $remaining = (int) ceil(max($limits['until']['global'] ?? 0, $limits['until'][$bucket] ?? 0) - $now);
        if ($remaining > 0)
            throw new DiscordMirrorError('wait_discord', 429, $remaining);

        [$status, $headers, $response] = $this->transport === null
            ? self::send($token, $path, $body)
            : ($this->transport)($token, $path, $body);

        $major = preg_replace('~^(/(?:guilds|channels|webhooks)/\d+).*~', '$1', $route);
        $bucket = isset($headers['x-ratelimit-bucket'])
            ? hash('sha256', $headers['x-ratelimit-bucket'] . ' ' . $major)
            : $bucket;
        $delay = 0.0;
        if ($status === 429) {
            $delay = max(1.0, (float) ($response['retry_after'] ?? 0), (float) ($headers['retry-after'] ?? 0));
        } elseif (($headers['x-ratelimit-remaining'] ?? null) === '0') {
            $delay = max(0.0, (float) ($headers['x-ratelimit-reset-after'] ?? 0));
        }
        $global = !empty($response['global']) || ($headers['x-ratelimit-global'] ?? '') === 'true';
        if ($delay > 0 || ($limits['routes'][$key] ?? $key) !== $bucket) {
            $this->store->locked('limits', function () use ($key, $bucket, $delay, $global) {
                $limits = $this->store->read('limits');
                $now = microtime(true);
                $limits['until'] = array_filter($limits['until'] ?? [], static fn($until) => $until > $now);
                if ($delay > 0) {
                    $limit = $global ? 'global' : $bucket;
                    $limits['until'][$limit] = max($limits['until'][$limit] ?? 0, $now + $delay);
                }
                $limits['routes'][$key] = $bucket;
                $limits['routes'] = array_slice($limits['routes'], -4096, null, true);
                $this->store->write('limits', $limits);
            });
        }
        if ($status === 429)
            throw new DiscordMirrorError('wait_discord', 429, (int) ceil($delay));
        if ($status === 401)
            throw new DiscordMirrorError('invalid_token', 422);
        if ($status === 403 || $status === 404)
            throw new DiscordMirrorError('discord_access', $status);
        if ($status === 400)
            throw new DiscordMirrorError('discord_rejected', 422);
        if ($status < 200 || $status >= 300)
            throw new DiscordMirrorError('discord_offline', 502);
        return $response;
    }

    private static function send(string $token, string $path, ?array $body): array
    {
        $curl = curl_init('https://discord.com/api/v10' . $path);
        $raw = '';
        $headers = [];
        $requestHeaders = ['Accept: application/json'];
        if ($token !== '')
            $requestHeaders[] = 'Authorization: Bot ' . $token;
        if ($body !== null)
            $requestHeaders[] = 'Content-Type: application/json';
        curl_setopt_array($curl, [
            CURLOPT_HTTPHEADER => $requestHeaders,
            CURLOPT_USERAGENT => 'DiscordBot (https://zonely.gen.tr, 1.0)',
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
            CURLOPT_CONNECTTIMEOUT => 2,
            CURLOPT_TIMEOUT => 5,
            CURLOPT_HEADERFUNCTION => static function ($curl, $line) use (&$headers) {
                $parts = explode(':', $line, 2);
                if (count($parts) === 2)
                    $headers[strtolower($parts[0])] = trim($parts[1]);
                return strlen($line);
            },
            CURLOPT_WRITEFUNCTION => static function ($curl, $chunk) use (&$raw) {
                if (strlen($raw) + strlen($chunk) > 4 * 1024 * 1024)
                    return 0;
                $raw .= $chunk;
                return strlen($chunk);
            },
        ]);
        if (PHP_OS_FAMILY === 'Windows' && defined('CURLSSLOPT_NATIVE_CA')) {
            curl_setopt($curl, CURLOPT_SSL_OPTIONS, CURLSSLOPT_NATIVE_CA);
        }
        if ($body !== null)
            curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($body, JSON_THROW_ON_ERROR));
        try {
            $ok = curl_exec($curl);
            $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
            $response = json_decode($raw, true);
            if ($ok === false || ($status >= 200 && $status < 300 && $status !== 204 && !is_array($response))) {
                throw new DiscordMirrorError('connect_error', 502);
            }
            return [$status, $headers, is_array($response) ? $response : []];
        } finally {
            curl_close($curl);
        }
    }
}
