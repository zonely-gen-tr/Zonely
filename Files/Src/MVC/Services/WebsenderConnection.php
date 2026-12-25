<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

final class WebsenderConnection
{
    public static function siteUrl(array $settings): string
    {
        $base = rtrim(trim((string) ($settings['siteURL'] ?? '')), '/');
        $parts = parse_url($base);
        if (!is_array($parts) ||
                empty($parts['host']) ||
                !in_array(strtolower((string) ($parts['scheme'] ?? '')), ['https', 'http'], true) ||
                isset($parts['user']) ||
                isset($parts['pass']) ||
                isset($parts['query']) ||
                isset($parts['fragment'])) {
            return '';
        }
        if (strtolower($parts['scheme']) !== 'https' &&
                !in_array(strtolower($parts['host']), ['localhost', '127.0.0.1', '[::1]'], true)) {
            return '';
        }
        return $base;
    }

    public static function relayUrl(array $settings): string
    {
        $base = self::siteUrl($settings);
        if ($base === '')
            return '';
        return $base . '/Files/Controllers/ControllersAll.php?'
            . http_build_query([
                'main' => 'Handlers',
                'container' => 'MainHandlers',
                'zonely_websender_relay' => '1',
            ], '', '&', PHP_QUERY_RFC3986);
    }
}
