<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

require_once __DIR__ . '/../I18n/Runtime.php';

final class XFeedService
{
    public static function account(string $value): string
    {
        if (!preg_match('/^[A-Za-z0-9_]{1,15}$/D', $value))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_3ef9015c68c78fb5'));
        return strtolower($value);
    }

    public static function allowed(string $account): bool
    {
        try {
            $account = self::account($account);
            if (!empty($GLOBALS['__ZONELY_LOCAL_PREVIEW__'])) {
                $rows = [];
                foreach ($GLOBALS['demoData']['widgets'] ?? [] as $row)
                    $rows[(int) $row['id']] = $row;
                $file = __ROOT__ . '/demo/community-state.json';
                $state = is_file($file) ? json_decode((string) file_get_contents($file), true) : [];
                foreach ($state['widget_records'] ?? [] as $id => $row)
                    $rows[$id] = $row;
            } else {
                $rows = $GLOBALS['db']->query('SELECT widget_type,custom_html,is_passive FROM widgets')->fetchAll(\PDO::FETCH_ASSOC);
            }
            foreach ($rows as $row) {
                if (!empty($row['is_passive']))
                    continue;
                $data = json_decode((string) ($row['custom_html'] ?? ''), true);
                if (!is_array($data))
                    continue;
                $type = $row['widget_type'] ?? '';
                if ($type !== 'x' && !($type === 'social' && ($data['platform'] ?? '') === 'x'))
                    continue;
                $configured = trim((string) ($data['account'] ?? ''));
                if (preg_match('~^https://(?:www\.)?(?:x|twitter)\.com/([A-Za-z0-9_]{1,15})/?$~D', $configured, $match))
                    $configured = $match[1];
                if (strtolower(ltrim($configured, '@')) === $account)
                    return true;
            }
        } catch (\Throwable $e) {
        }
        return false;
    }

    private static function image($value): string
    {
        if (!is_string($value) || strlen($value) > 2048)
            return '';
        $url = parse_url($value);
        if (!$url || ($url['scheme'] ?? '') !== 'https' || ($url['host'] ?? '') !== 'pbs.twimg.com' || isset($url['user']) || isset($url['pass']) || isset($url['port']) || str_contains(rawurldecode($url['path'] ?? ''), '..'))
            return '';
        return preg_match('~^/(?:profile_images|media)/[A-Za-z0-9_./%\~-]+$~D', $url['path'] ?? '') ? $value : '';
    }

    public static function normalize(array $response): array
    {
        if ((int) ($response['code'] ?? 0) !== 200 || !is_array($response['results'] ?? null))
            throw new \RuntimeException(\mvc_i18n_label('ui_d99ec63c44f4d922'));
        $posts = [];
        $seen = [];
        foreach (array_slice($response['results'], 0, 100) as $row) {
            if (!is_array($row) || !preg_match('/^[0-9]{1,25}$/D', (string) ($row['id'] ?? '')))
                continue;
            if (!empty($row['author']['protected']) || isset($seen[$row['id']]))
                continue;
            $seen[$row['id']] = true;
            try {
                $handle = self::account((string) ($row['author']['screen_name'] ?? ''));
            } catch (\InvalidArgumentException $e) {
                continue;
            }
            $text = is_string($row['text'] ?? null) ? mb_substr($row['text'], 0, 12000) : '';
            $photos = [];
            foreach (array_slice(is_array($row['media']['photos'] ?? null) ? $row['media']['photos'] : [], 0, 2) as $photo) {
                $url = self::image(is_array($photo) ? ($photo['url'] ?? '') : '');
                if ($url !== '')
                    $photos[] = $url;
            }
            if ($text === '' && !$photos)
                continue;
            $timestamp = max(0, min(time() + 86400, (int) ($row['created_timestamp'] ?? 0)));
            $posts[] = ['id' => (string) $row['id'], 'url' => 'https://x.com/' . $handle . '/status/' . $row['id'], 'text' => $text,
                'author' => ['name' => mb_substr(is_string($row['author']['name'] ?? null) ? $row['author']['name'] : $handle, 0, 100), 'account' => $handle, 'avatar' => self::image($row['author']['avatar_url'] ?? '')],
                'created_at' => $timestamp ? gmdate('c', $timestamp) : '', 'photos' => $photos];
            if (count($posts) === 5)
                break;
        }
        return $posts;
    }

    private static function directory(): string
    {
        $directory = sys_get_temp_dir() . '/zonely-x-feed-' . substr(hash('sha256', __ROOT__), 0, 20);
        if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory))
            throw new \RuntimeException(\mvc_i18n_label('ui_b96caf23f3111a81'));
        return $directory;
    }

    private static function request(string $account): array
    {
        $ch = curl_init('https://api.fxtwitter.com/2/profile/' . rawurlencode($account) . '/statuses?count=20');
        $body = '';
        $retry = 0;
        curl_setopt_array($ch, [CURLOPT_FOLLOWLOCATION => false, CURLOPT_CONNECTTIMEOUT => 2, CURLOPT_TIMEOUT => 8,
            CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2, CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
            CURLOPT_USERAGENT => 'Zonely Public Feed/1.0', CURLOPT_HTTPHEADER => ['Accept: application/json'],
            CURLOPT_HEADERFUNCTION => static function ($ch, $line) use (&$retry) {
                if (preg_match('/^Retry-After:\s*([0-9]+)/i', $line, $m))
                    $retry = min(3600, (int) $m[1]);
                return strlen($line);
            },
            CURLOPT_WRITEFUNCTION => static function ($ch, $chunk) use (&$body) {
                if (strlen($body) + strlen($chunk) > 2097152)
                    return 0;
                $body .= $chunk;
                return strlen($chunk);
            }]);
        if (PHP_OS_FAMILY === 'Windows' && defined('CURLSSLOPT_NATIVE_CA'))
            curl_setopt($ch, CURLOPT_SSL_OPTIONS, CURLSSLOPT_NATIVE_CA);
        $ok = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
        $data = $ok !== false ? json_decode($body, true, 64) : null;
        return ['status' => $status, 'code' => (int) ($data['code'] ?? $status), 'data' => $data, 'retry' => $retry];
    }

    public static function data(string $account): array
    {
        $account = self::account($account);
        $file = self::directory() . '/' . $account . '.json';
        $cached = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;
        $now = time();
        if (is_array($cached) && ($cached['next'] ?? 0) > $now) {
            if (isset($cached['posts']))
                return ['account' => $account, 'posts' => $cached['posts'], 'stale' => !empty($cached['stale'])];
            throw new \RuntimeException(\mvc_i18n_label('ui_462e7aed938f8452'));
        }
        $lock = fopen($file . '.lock', 'c');
        if (!$lock)
            throw new \RuntimeException(\mvc_i18n_label('ui_b96caf23f3111a81'));
        if (!flock($lock, LOCK_EX | LOCK_NB)) {
            fclose($lock);
            if (isset($cached['posts']) && ($cached['saved'] ?? 0) > $now - 86400)
                return ['account' => $account, 'posts' => $cached['posts'], 'stale' => true];
            throw new \RuntimeException(\mvc_i18n_label('ui_f555ad5340f6cc6d'));
        }
        try {
            $latest = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;
            if (is_array($latest) && ($latest['next'] ?? 0) > time()) {
                if (isset($latest['posts']))
                    return ['account' => $account, 'posts' => $latest['posts'], 'stale' => !empty($latest['stale'])];
                throw new \RuntimeException(\mvc_i18n_label('ui_462e7aed938f8452'));
            }
            if (is_array($latest))
                $cached = $latest;
            $result = self::request($account);
            $next = ['next' => $now + 60, 'saved' => 0];
            if ($result['status'] === 200 && $result['code'] === 200 && is_array($result['data'])) {
                try {
                    $next = ['next' => $now + 600, 'saved' => $now, 'posts' => self::normalize($result['data'])];
                } catch (\RuntimeException $e) {
                }
            }
            if (!isset($next['posts'])) {
                if ($result['status'] === 429 || $result['code'] === 429)
                    $next['next'] = $now + max(900, $result['retry']);
                $permanent = in_array($result['status'], [401, 403, 404], true) || in_array($result['code'], [401, 403, 404], true);
                if (!$permanent && isset($cached['posts']) && ($cached['saved'] ?? 0) > $now - 86400) {
                    $next['posts'] = $cached['posts'];
                    $next['saved'] = $cached['saved'];
                    $next['stale'] = true;
                }
            }
            $temporary = tempnam(dirname($file), 'x-feed-');
            if ($temporary === false)
                throw new \RuntimeException(\mvc_i18n_label('ui_b96caf23f3111a81'));
            try {
                @chmod($temporary, 0600);
                if (file_put_contents($temporary, json_encode($next, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)) === false || !@rename($temporary, $file))
                    throw new \RuntimeException(\mvc_i18n_label('ui_df75c0bdecb1e179'));
            } finally {
                if (is_file($temporary))
                    @unlink($temporary);
            }
            if (!isset($next['posts']))
                throw new \RuntimeException(\mvc_i18n_label('ui_462e7aed938f8452'));
            return ['account' => $account, 'posts' => $next['posts'], 'stale' => !empty($next['stale'])];
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }
}
