<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

require_once __DIR__ . '/../I18n/Runtime.php';

final class DiscordWidgetService
{
    public const SHOWCASE_GUILD = '1055897618032623656';
    public const SHOWCASE_INVITE = 'https://discord.gg/5GYcPGEkhG';

    public static function isShowcaseHost(): bool
    {
        $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
        return $host === 'themes.zonely.gen.tr' || (function_exists('zonely_demo_domain') && in_array($host, [\zonely_demo_domain(), 'www.' . \zonely_demo_domain()], true));
    }

    public static function allowed(string $guild): bool
    {
        if (!preg_match('/^[0-9]{15,22}$/D', $guild))
            return false;
        $settings = $GLOBALS['getSettings'] ?? [];
        $addons = $settings['addons'] ?? [];
        if (is_string($addons))
            $addons = json_decode($addons, true) ?: [];
        return !empty($addons['discord-widget']) && (string) ($settings['discordIDwidget'] ?? '') === $guild;
    }

    private static function directory(): string
    {
        $dir = sys_get_temp_dir() . '/zonely-discord-' . substr(hash('sha256', __ROOT__), 0, 20);
        if (!is_dir($dir) && !@mkdir($dir, 0700, true) && !is_dir($dir))
            throw new \RuntimeException(\mvc_i18n_label('ui_1cea9a433c720288'));
        return $dir;
    }

    private static function request(string $url, int $limit): array
    {
        $ch = curl_init($url);
        $body = '';
        curl_setopt_array($ch, [CURLOPT_FOLLOWLOCATION => false, CURLOPT_CONNECTTIMEOUT => 2, CURLOPT_TIMEOUT => 5, CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2, CURLOPT_PROTOCOLS => CURLPROTO_HTTPS, CURLOPT_USERAGENT => 'Zonely Discord Widget', CURLOPT_WRITEFUNCTION => static function ($ch, $chunk) use (&$body, $limit) {
            if (strlen($body) + strlen($chunk) > $limit)
                return 0;
            $body .= $chunk;
            return strlen($chunk);
        }]);
        if (PHP_OS_FAMILY === 'Windows' && defined('CURLSSLOPT_NATIVE_CA'))
            curl_setopt($ch, CURLOPT_SSL_OPTIONS, CURLSSLOPT_NATIVE_CA);
        $ok = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
        if ($ok === false || $status !== 200)
            throw new \RuntimeException(\mvc_i18n_label('ui_bf43a9412851557c'));
        return ['body' => $body];
    }

    private static function avatarUrl(string $url): bool
    {
        $p = parse_url($url);
        return is_array($p) && ($p['scheme'] ?? '') === 'https' && in_array($p['host'] ?? '', ['cdn.discordapp.com', 'cdn.discordapp.net'], true) && !isset($p['user']) && !isset($p['pass']) && !isset($p['port']) && preg_match('~^/(?:widget-avatars|embed/avatars)/[A-Za-z0-9_./-]+$~D', $p['path'] ?? '') && !str_contains(rawurldecode($p['path'] ?? ''), '..');
    }

    public static function normalize(array $d): array
    {
        $text = fn($v, $len) => mb_substr(trim(strip_tags(is_scalar($v) ? (string) $v : '')), 0, $len);
        $invite = (string) ($d['instant_invite'] ?? '');
        if (!preg_match('~^https://(?:discord\.gg/[A-Za-z0-9-]+|discord\.com/invite/[A-Za-z0-9-]+)/?$~D', $invite))
            $invite = '';
        $members = [];
        foreach (array_slice(is_array($d['members'] ?? null) ? $d['members'] : [], 0, 100) as $m) {
            if (!is_array($m))
                continue;
            $avatar = (string) ($m['avatar_url'] ?? '');
            $members[] = ['name' => $text($m['username'] ?? \mvc_i18n_label('ui_a32d5e4424ca21f5'), 80), 'status' => in_array($m['status'] ?? '', ['online', 'idle', 'dnd'], true) ? $m['status'] : 'online', 'avatar' => self::avatarUrl($avatar) ? $avatar : ''];
        }
        return ['name' => $text($d['name'] ?? 'Discord', 100), 'online' => max(0, min(100000000, (int) ($d['presence_count'] ?? count($members)))), 'invite' => $invite, 'members' => $members];
    }

    public static function data(string $guild): array
    {
        if (!preg_match('/^[0-9]{15,22}$/D', $guild))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_1640be9926cb3364'));
        $file = self::directory() . '/' . $guild . '.json';
        $cached = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;
        if (is_array($cached) && ($cached['checked'] ?? 0) > time() - 60) {
            if (isset($cached['data']))
                return $cached['data'];
            throw new \RuntimeException(\mvc_i18n_label('ui_bf43a9412851557c'));
        }
        $lock = fopen($file . '.lock', 'c');
        if (!$lock)
            throw new \RuntimeException(\mvc_i18n_label('ui_1cea9a433c720288'));
        if (!flock($lock, LOCK_EX | LOCK_NB)) {
            fclose($lock);
            if (isset($cached['data']))
                return $cached['data'];
            throw new \RuntimeException(\mvc_i18n_label('ui_aa1e9111ade203ed'));
        }
        try {
            try {
                $response = self::request('https://discord.com/api/v10/guilds/' . $guild . '/widget.json', 524288);
                $raw = json_decode($response['body'], true, 32, JSON_THROW_ON_ERROR);
                if (!is_array($raw) || !isset($raw['name'], $raw['members']))
                    throw new \RuntimeException(\mvc_i18n_label('ui_e43bfcdfdb68f981'));
                $data = self::normalize($raw);
                $next = ['checked' => time(), 'saved' => time(), 'data' => $data];
            } catch (\Throwable $e) {
                $next = ['checked' => time(), 'saved' => $cached['saved'] ?? 0];
                if (isset($cached['data']) && ($cached['saved'] ?? 0) > time() - 3600)
                    $next['data'] = $cached['data'];
            }
            $tmp = tempnam(dirname($file), 'discord-');
            file_put_contents($tmp, json_encode($next, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
            if (!@rename($tmp, $file)) {
                @unlink($tmp);
            }
            if (!isset($next['data']))
                throw new \RuntimeException(\mvc_i18n_label('ui_bf43a9412851557c'));
            return $next['data'];
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }

    public static function publicData(string $guild): array
    {
        $d = self::data($guild);
        foreach ($d['members'] as &$member) {
            $member['avatar'] = $member['avatar'] !== '' ? '/Files/Src/MVC/Http/Endpoints/discord-widget.php?guild=' . $guild . '&avatar=' . hash('sha256', $member['avatar']) : '';
        }
        unset($member);
        return $d;
    }

    public static function avatar(string $guild, string $key): array
    {
        if (!preg_match('/^[a-f0-9]{64}$/D', $key))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_701f251f9023d169'));
        $url = null;
        foreach (self::data($guild)['members'] as $m)
            if ($m['avatar'] !== '' && hash_equals(hash('sha256', $m['avatar']), $key))
                $url = $m['avatar'];
        if (!$url)
            throw new \OutOfBoundsException(\mvc_i18n_label('ui_701f251f9023d169'));
        $file = self::directory() . '/' . $key . '.img';
        if (is_file($file) && filemtime($file) > time() - 3600)
            $body = (string) file_get_contents($file);
        else {
            $body = self::request($url, 131072)['body'];
            $info = @getimagesizefromstring($body);
            if (!$info || !in_array($info['mime'], ['image/png', 'image/jpeg', 'image/webp', 'image/gif'], true) || $info[0] > 512 || $info[1] > 512)
                throw new \RuntimeException(\mvc_i18n_label('ui_04e07af49aee2eb4'));
            file_put_contents($file, $body, LOCK_EX);
        }
        $info = @getimagesizefromstring($body);
        if (!$info)
            throw new \RuntimeException(\mvc_i18n_label('ui_04e07af49aee2eb4'));
        return ['body' => $body, 'type' => $info['mime']];
    }
}
