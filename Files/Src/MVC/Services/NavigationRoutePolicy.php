<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

final class NavigationRoutePolicy
{
    public static function path(string $path, bool $admin = false, bool $template = false): bool
    {
        if ($path === '' || strlen($path) > 500 || $path[0] !== '/' || str_contains($path, '//'))
            return false;
        for ($i = 0; $i < 3 && str_contains($path, '%'); $i++)
            $path = rawurldecode($path);
        $pattern = $template ? '~^/[A-Za-z0-9_/{}/.\-]*$~D' : '~^/[A-Za-z0-9_/.\-]*$~D';
        if (!preg_match($pattern, $path) || str_contains($path, '//'))
            return false;
        $parts = explode('/', trim(strtolower($path), '/'));
        foreach ($parts as $part) {
            if (str_starts_with($part, '.') || preg_match('/\.(?:php\d*|phtml|phar|env|sql|log|ini|conf|config|bak|backup|old|save|swp|json|ya?ml|toml|xml|htaccess|htpasswd)$/D', $part))
                return false;
        }
        if (in_array($parts[0], ['files', 'api', 'vendor', 'node_modules', 'config', 'storage', 'cache', 'backup', 'backups', 'install', 'installation', 'public', 'cgi-bin', 'cdn-cgi'], true))
            return false;
        if (($parts[0] === 'admin') !== $admin)
            return false;
        return true;
    }

    public static function destination(string $url, string $site = ''): ?string
    {
        if (strlen($url) > 2000 || !preg_match('~^https://~i', $url) || preg_match('/[\x00-\x20\x7f\\\\]/', $url))
            return null;
        $decoded = $url;
        for ($i = 0; $i < 3; $i++) {
            $decoded = rawurldecode($decoded);
            if (preg_match('/[\x00-\x1f\x7f\\\\]/', $decoded))
                return null;
        }
        $p = parse_url($url);
        if (!$p || strtolower($p['scheme'] ?? '') !== 'https' || empty($p['host']) || isset($p['user']) || isset($p['pass']) || (isset($p['port']) && $p['port'] !== 443))
            return null;
        $host = strtolower($p['host']);
        if (strlen($host) > 253 || !preg_match('/\.[a-z][a-z0-9-]{1,62}$/D', $host) || filter_var($host, FILTER_VALIDATE_IP) || !filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME))
            return null;
        foreach (['.localhost', '.local', '.internal', '.test', '.invalid', '.example', '.home.arpa'] as $suffix)
            if (str_ends_with($host, $suffix))
                return null;
        $siteHost = strtolower((string) parse_url($site, PHP_URL_HOST));
        if ($siteHost !== '' && preg_replace('/^www\./', '', $siteHost) === preg_replace('/^www\./', '', $host))
            return null;
        return $url;
    }
}
