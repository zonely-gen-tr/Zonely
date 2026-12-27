<?php
declare(strict_types=1);

namespace Zonely\MVC\Admin\BootstrapPanel;

use RuntimeException;

final class StreamTransport
{
    private const HOSTS = ['release-assets.githubusercontent.com', 'objects.githubusercontent.com', 'github-releases.githubusercontent.com'];

    /** Copy one bounded asset into a private stream. No cookies or license data leave the site. */
    public static function fetch(int $from, string $name, $out, int $limit): bool
    {
        if ($from < 1 || ($name !== "stream-$from.json" && !preg_match('/^part-[a-f0-9]{64}\.bin$/D', $name))) {
            throw new RuntimeException('asset');
        }
        $url = "https://github.com/zonely-gen-tr/Zonely/releases/download/upgrade-from-$from/$name";
        for ($hop = 0; $hop <= 1; $hop++) {
            $curl = curl_init($url);
            if (!$curl) throw new RuntimeException('transport');
            if (PHP_OS_FAMILY === 'Windows' && defined('CURLSSLOPT_NATIVE_CA') && !ini_get('curl.cainfo')) {
                curl_setopt($curl, CURLOPT_SSL_OPTIONS, CURLSSLOPT_NATIVE_CA);
            }
            $bytes = 0;
            if (!ftruncate($out, 0) || !rewind($out)) throw new RuntimeException('disk');
            curl_setopt_array($curl, [
                CURLOPT_PROTOCOLS => CURLPROTO_HTTPS, CURLOPT_SSL_VERIFYHOST => 2, CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_FOLLOWLOCATION => false, CURLOPT_CONNECTTIMEOUT => 4, CURLOPT_TIMEOUT => 20,
                CURLOPT_USERAGENT => 'Zonely-Release-Client/2', CURLOPT_HTTPHEADER => ['Accept: application/octet-stream'],
                CURLOPT_WRITEFUNCTION => static function ($ch, string $block) use ($limit, &$bytes, $out): int {
                    $bytes += strlen($block);
                    return $bytes > $limit ? 0 : (int) fwrite($out, $block);
                },
            ]);
            if (!curl_exec($curl)) throw new RuntimeException('transport');
            $status = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
            if ($status === 200 && $bytes && fflush($out) && rewind($out)) return true;
            if ($hop === 0 && $status === 404 && $name === "stream-$from.json") return false;
            if (!in_array($status, [301, 302, 303, 307, 308], true)) throw new RuntimeException('transport');
            $url = (string) curl_getinfo($curl, CURLINFO_REDIRECT_URL);
            $parts = parse_url($url);
            if (($parts['scheme'] ?? '') !== 'https' || !in_array($parts['host'] ?? '', self::HOSTS, true)
                || isset($parts['user']) || isset($parts['pass']) || isset($parts['fragment'])
                || ($parts['port'] ?? 443) !== 443 || preg_match('/[\x00-\x20\x7f\\\\]/', $url)) {
                throw new RuntimeException('redirect');
            }
        }
        throw new RuntimeException('transport');
    }
}
