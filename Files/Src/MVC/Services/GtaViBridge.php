<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

use InvalidArgumentException;
use PDO;
use Throwable;

final class GtaViBridge
{
    public const PLUGIN_ID = 6;

    public static function selected(array $settings): bool
    {
        $addons = json_decode((string) ($settings['addons'] ?? ''), true);
        $game = $addons['game'] ?? $settings['game'] ?? '';
        return is_string($game) && strtolower(trim($game)) === 'gtavi';
    }

    public static function fields($host, $port, $token): array
    {
        if (!is_string($host) || !is_scalar($port) || !is_string($token)) {
            throw new InvalidArgumentException(_('Köprü adresi, HTTPS portu ve token gereklidir.'));
        }
        $host = strtolower(rtrim(trim($host), '.'));
        $port = (string) $port;
        $token = trim($token);
        if (!preg_match('/^(?=.{1,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z][a-z0-9-]{0,62}$/D', $host) ||
                $port !== '443' ||
                !preg_match('/^[A-Za-z0-9_-]{32,128}$/D', $token)) {
            throw new InvalidArgumentException(_('Köprü için alan adı, HTTPS portu 443 ve 32–128 karakterlik bir token girin.'));
        }
        return [$host, $port, $token];
    }

    private static function isPublicIPv4(string $address): bool
    {
        if (filter_var($address, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) === false) {
            return false;
        }
        $ip = ip2long($address);
        foreach ([
            ['0.0.0.0', 8],
            ['10.0.0.0', 8],
            ['100.64.0.0', 10],
            ['127.0.0.0', 8],
            ['169.254.0.0', 16],
            ['172.16.0.0', 12],
            ['192.0.0.0', 24],
            ['192.0.2.0', 24],
            ['192.88.99.0', 24],
            ['192.168.0.0', 16],
            ['198.18.0.0', 15],
            ['198.51.100.0', 24],
            ['203.0.113.0', 24],
            ['224.0.0.0', 3],
        ] as [$network, $prefix]) {
            $mask = -1 << (32 - $prefix);
            if (($ip & $mask) === (ip2long($network) & $mask)) {
                return false;
            }
        }
        return true;
    }

    public static function status($host, $port, $token): ?int
    {
        [$host, $port, $token] = self::fields($host, $port, $token);
        $addresses = gethostbynamel($host);
        $address = null;
        foreach (($addresses ?: []) as $candidate) {
            if (self::isPublicIPv4($candidate)) {
                $address = $candidate;
                break;
            }
        }
        if ($address === null) {
            return null;
        }

        $id = bin2hex(random_bytes(16));
        $body = '';
        $curl = curl_init('https://' . $host . '/v1/actions');
        if ($curl === false) {
            return null;
        }
        curl_setopt_array($curl, [
            CURLOPT_CONNECTTIMEOUT_MS => 1500,
            CURLOPT_TIMEOUT_MS => 5200,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_PROXY => '',
            CURLOPT_RESOLVE => [$host . ':' . $port . ':' . $address],
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Authorization: Bearer ' . $token],
            CURLOPT_POSTFIELDS => json_encode(['requestId' => $id, 'action' => 'status', 'payload' => (object) []]),
            CURLOPT_WRITEFUNCTION => static function ($handle, string $chunk) use (&$body): int {
                if (strlen($body) + strlen($chunk) > 4096) {
                    return 0;
                }
                $body .= $chunk;
                return strlen($chunk);
            },
        ]);
        try {
            if (curl_exec($curl) !== true || curl_getinfo($curl, CURLINFO_HTTP_CODE) !== 200) {
                return null;
            }
        } finally {
            curl_close($curl);
        }

        $response = json_decode($body, true);
        $players = $response['result']['players'] ?? null;
        if (($response['requestId'] ?? null) !== $id ||
                ($response['action'] ?? null) !== 'status' ||
                ($response['mode'] ?? null) !== 'dedicated-server' ||
                !is_int($players) ||
                $players < 0 ||
                $players > 999999) {
            return null;
        }
        return $players;
    }

    public static function websiteCount(PDO $db, array $settings): ?int
    {
        if (!self::selected($settings)) {
            return null;
        }
        static $results = [];
        if (isset($results[spl_object_id($db)])) {
            return $results[spl_object_id($db)]['players'];
        }
        $players = null;
        try {
            $server = $db
                ->query('SELECT ip, port, password FROM plugin_servers WHERE plugin_id = 6 ORDER BY row_order IS NULL, row_order, id LIMIT 1')
                ->fetch(PDO::FETCH_ASSOC);
            if ($server) {
                $cacheKey = 'zonely:gtavi:players:' . hash('sha256', implode('|', $server));
                $cached = function_exists('apcu_fetch') ? apcu_fetch($cacheKey) : false;
                if (is_int($cached)) {
                    $players = $cached >= 0 ? $cached : null;
                } else {
                    $players = self::status($server['ip'], $server['port'], $server['password']);
                    if (function_exists('apcu_store')) {
                        apcu_store($cacheKey, $players ?? -1, 20);
                    }
                }
            }
        } catch (Throwable $error) {
        }
        $results[spl_object_id($db)] = ['players' => $players];
        return $players;
    }
}
