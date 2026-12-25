<?php
declare(strict_types=1);

namespace Zonely\MVC\Workspace\Services;

final class ThemeShowcase
{
    private const THEMES = ['Auvra', 'Brivn', 'Classic', 'Dovra', 'Elvyn', 'Kestrel', 'Norix', 'Ovrix', 'Sarnel', 'Velux', 'Veyra', 'Default'];

    public static function url(string $theme, string $mode): ?string
    {
        if (!in_array($theme, self::THEMES, true) || !in_array($mode, ['light', 'dark'], true)) {
            return null;
        }
        return '/Files/Src/MVC/Http/Endpoints/theme-showcase.php?theme='.$theme.'&mode='.$mode;
    }

    public static function github(string $theme, string $mode): ?string
    {
        if (self::url($theme, $mode) === null) return null;
        return 'https://raw.githubusercontent.com/zonely-gen-tr/Zonely-Theme-'.$theme
            .'/main/showcase/'.$theme.'-'.$mode.'.webp';
    }

    public static function download(string $theme, string $mode): ?string
    {
        $url = self::github($theme, $mode);
        if (!$url || !function_exists('curl_init') || !function_exists('curl_exec')) return null;
        $request = curl_init($url);
        if (!$request) return null;
        if (PHP_OS_FAMILY === 'Windows' && defined('CURLSSLOPT_NATIVE_CA') && !ini_get('curl.cainfo')) {
            curl_setopt($request, CURLOPT_SSL_OPTIONS, CURLSSLOPT_NATIVE_CA);
        }
        $bytes = '';
        curl_setopt_array($request, [
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_CONNECTTIMEOUT_MS => 1500,
            CURLOPT_TIMEOUT_MS => 4500,
            CURLOPT_USERAGENT => 'Zonely/ThemeShowcase',
            CURLOPT_WRITEFUNCTION => static function ($handle, string $data) use (&$bytes): int {
                if (strlen($bytes) + strlen($data) > 2097152) return 0;
                $bytes .= $data;
                return strlen($data);
            },
        ]);
        if (!curl_exec($request) || curl_getinfo($request, CURLINFO_RESPONSE_CODE) !== 200) return null;
        return self::valid($bytes) ? $bytes : null;
    }

    public static function fallback(string $theme, string $mode): ?string
    {
        if (!self::url($theme, $mode) || !function_exists('sodium_crypto_sign_verify_detached')) return null;
        $config = __DIR__.'/../../Config/';
        $doc = json_decode((string)@file_get_contents($config.'official-themes.json'), true);
        $keys = json_decode((string)@file_get_contents($config.'official-themes-key.json'), true);
        if (!is_string($doc['payload'] ?? null) || !is_string($doc['signature'] ?? null)
            || !is_string($keys['publicKey'] ?? null)) return null;
        $key = base64_decode($keys['publicKey'], true);
        $sig = base64_decode($doc['signature'], true);
        if (strlen((string)$key) !== 32 || strlen((string)$sig) !== 64
            || !sodium_crypto_sign_verify_detached($sig, $doc['payload'], $key)) return null;
        foreach (json_decode($doc['payload'], true)['themes'] ?? [] as $row) {
            if (($row['id'] ?? null) !== $theme || !is_string($row[$mode] ?? null)) continue;
            $bytes = base64_decode($row[$mode], true);
            if (is_string($bytes) && self::valid($bytes)) return $bytes;
        }
        return null;
    }

    private static function valid(string $bytes): bool
    {
        if (substr($bytes, 0, 4) !== 'RIFF' || substr($bytes, 8, 4) !== 'WEBP'
            || unpack('V', substr($bytes, 4, 4))[1] + 8 !== strlen($bytes)) return false;
        $meta = @getimagesizefromstring($bytes);
        return ($meta['mime'] ?? '') === 'image/webp' && $meta[0] <= 8192 && $meta[1] <= 8192;
    }
}
