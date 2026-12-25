<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

require_once __DIR__ . '/../I18n/Runtime.php';

final class YouTubeChannelService
{
    public static function account(string $input): string
    {
        $input = trim($input);
        if (preg_match('/^UC[A-Za-z0-9_-]{22}$/D', $input))
            return $input;
        if (preg_match('~^(?:www\.)?youtube\.com/~i', $input))
            $input = 'https://' . $input;
        if (str_contains($input, '://')) {
            $url = parse_url($input);
            if (!$url || strtolower($url['scheme'] ?? '') !== 'https' || !in_array(strtolower($url['host'] ?? ''), ['youtube.com', 'www.youtube.com'], true) || isset($url['user'], $url['pass']) || isset($url['user']) || isset($url['port']))
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_6e2ace33de0f5969'));
            $path = rawurldecode($url['path'] ?? '');
            if (preg_match('~^/channel/(UC[A-Za-z0-9_-]{22})/?$~D', $path, $m))
                return $m[1];
            if (!preg_match('~^/(@[^/]+)(?:/(?:videos|shorts|streams|featured))?/?$~uD', $path, $m))
                throw new \InvalidArgumentException(\mvc_i18n_label('ui_6e2ace33de0f5969'));
            $input = $m[1];
        }
        if (!preg_match('/^@[\p{L}\p{N}_.\x{00b7}-]{1,100}$/uD', $input))
            throw new \InvalidArgumentException(\mvc_i18n_label('ui_317ab8fd0bff0549'));
        return $input;
    }

    public static function channelFromHtml(string $html): ?string
    {
        if (preg_match_all('~<meta\b[^>]*>~i', $html, $tags))
            foreach ($tags[0] as $tag)
                if (preg_match('~itemprop=[\x27"]channelId[\x27"]~i', $tag) && preg_match('~content=[\x27"](UC[A-Za-z0-9_-]{22})[\x27"]~', $tag, $m))
                    return $m[1];
        if (!preg_match('/"channelMetadataRenderer"\s*:\s*\{/', $html, $m, PREG_OFFSET_CAPTURE))
            return null;
        $start = $m[0][1] + strlen($m[0][0]) - 1;
        $depth = 0;
        $quoted = false;
        $escape = false;
        $end = min(strlen($html), $start + 131072);
        for ($i = $start; $i < $end; $i++) {
            $c = $html[$i];
            if ($quoted) {
                if ($escape)
                    $escape = false;
                elseif ($c === '\\')
                    $escape = true;
                elseif ($c === '"')
                    $quoted = false;
                continue;
            }
            if ($c === '"') {
                $quoted = true;
                continue;
            }
            if ($c === '{')
                $depth++;
            if ($c === '}' && --$depth === 0) {
                $data = json_decode(substr($html, $start, $i - $start + 1), true);
                $id = $data['externalId'] ?? '';
                return preg_match('/^UC[A-Za-z0-9_-]{22}$/D', (string) $id) ? $id : null;
            }
        }
        return null;
    }

    public static function channel(string $input): string
    {
        $account = self::account($input);
        if (str_starts_with($account, 'UC'))
            return $account;
        $dir = sys_get_temp_dir() . '/zonely-youtube-' . substr(hash('sha256', __ROOT__), 0, 20);
        if (!is_dir($dir) && !@mkdir($dir, 0700, true) && !is_dir($dir))
            throw new \RuntimeException(\mvc_i18n_label('ui_05ff9f0e5dfaefb6'));
        $file = $dir . '/' . hash('sha256', mb_strtolower($account)) . '.json';
        $cached = is_file($file) ? json_decode((string) file_get_contents($file), true) : null;
        if (is_array($cached) && ($cached['checked'] ?? 0) > time() - 86400 * 7 && preg_match('/^UC[A-Za-z0-9_-]{22}$/D', (string) ($cached['channel'] ?? '')))
            return $cached['channel'];
        $body = '';
        $ch = curl_init('https://www.youtube.com/@' . rawurlencode(substr($account, 1)));
        curl_setopt_array($ch, [CURLOPT_FOLLOWLOCATION => false, CURLOPT_CONNECTTIMEOUT => 3, CURLOPT_TIMEOUT => 8, CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2, CURLOPT_PROTOCOLS => CURLPROTO_HTTPS, CURLOPT_ENCODING => '', CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; Zonely Channel Widget)', CURLOPT_WRITEFUNCTION => static function ($ch, $part) use (&$body) {
            if (strlen($body) + strlen($part) > 4194304)
                return 0;
            $body .= $part;
            return strlen($part);
        }]);
        if (PHP_OS_FAMILY === 'Windows' && defined('CURLSSLOPT_NATIVE_CA'))
            curl_setopt($ch, CURLOPT_SSL_OPTIONS, CURLSSLOPT_NATIVE_CA);
        $ok = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
        if ($ok === false || $status !== 200 || !($id = self::channelFromHtml($body)))
            throw new \RuntimeException(\mvc_i18n_label('ui_9e04ae9cede980e6'));
        $tmp = tempnam($dir, 'channel-');
        if ($tmp !== false) {
            file_put_contents($tmp, json_encode(['channel' => $id, 'checked' => time()]), LOCK_EX);
            if (!@rename($tmp, $file))
                @unlink($tmp);
        }
        return $id;
    }
}
