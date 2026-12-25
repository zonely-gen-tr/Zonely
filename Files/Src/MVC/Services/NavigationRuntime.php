<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

require_once __DIR__ . '/NavigationService.php';

final class NavigationRuntime
{
    private static ?array $filters = null;
    private static ?array $state = null;
    private static ?NavigationService $service = null;

    private static function service(): NavigationService
    {
        return self::$service ??= NavigationService::runtime();
    }

    private static function state(): array
    {
        return self::$state ??= self::service()->state();
    }

    private static function filters(): array
    {
        return self::$filters ??= self::service()->filters(self::state());
    }

    public static function prepare(?string $path = null): ?string
    {
        $path ??= explode('?', $_SERVER['REQUEST_URI'] ?? '/', 2)[0];
        $isDrawerPage = preg_match('~^(/admin(?:/[A-Za-z0-9_-]+)*)/forms/[A-Za-z0-9_-]{1,100}(?:/[1-9][0-9]{0,17})?/?$~D', $path, $drawerRoute) === 1;
        if ($isDrawerPage) {
            $path = $drawerRoute[1];
        }
        if (self::isDisabled($path))
            return 'disabled';
        if (!NavigationRoutePolicy::path($path, str_starts_with(strtolower($path), '/admin/')))
            return null;
        $redirect = self::service()->redirectTarget($path, self::filters());
        if ($redirect !== null) {
            if (!in_array($_SERVER['REQUEST_METHOD'] ?? 'GET', ['GET', 'HEAD'], true)) {
                http_response_code(405);
                header('Allow: GET, HEAD');
                exit;
            }
            header('Cache-Control: no-store, private');
            header('Location: ' . $redirect, true, 302);
            exit;
        }
        $catalog = self::service()->catalog;
        $resolved = $catalog->resolve($path, self::filters());
        if ($isDrawerPage)
            $resolved ??= $catalog->nativeAdmin($path);
        if (!$resolved || ($isDrawerPage && $resolved['scope'] !== 'admin'))
            return null;
        foreach ($resolved['query'] as $k => $v) {
            $_GET[$k] = $v;
            $_REQUEST[$k] = $v;
        }
        if (!headers_sent())
            http_response_code(200);
        return $resolved['scope'];
    }

    private static function isDisabled(string $path): bool
    {
        $disabled = self::state()['disabledRoutes'] ?? [];
        return $disabled && self::service()->catalog->isDisabled($path, self::filters(), $disabled);
    }

    public static function html(string $html): string
    {
        $filters = self::filters();
        if (!$filters && empty(self::state()['disabledRoutes']))
            return $html;
        $output = '';
        $offset = 0;
        while (preg_match('~<(script|style)\b~i', $html, $match, PREG_OFFSET_CAPTURE, $offset)) {
            $start = $match[0][1];
            $tag = $match[1][0];
            $output .= self::rewriteLinks(substr($html, $offset, $start - $offset), $filters);
            $openEnd = strpos($html, '>', $start);
            $close = $openEnd === false ? false : stripos($html, '</' . $tag, $openEnd + 1);
            while ($close !== false) {
                $next = $html[$close + strlen($tag) + 2] ?? '';
                if ($next === '>' || ctype_space($next))
                    break;
                $close = stripos($html, '</' . $tag, $close + 2);
            }
            $end = $close === false ? false : strpos($html, '>', $close);
            if ($end === false)
                return $output . substr($html, $start);
            $output .= substr($html, $start, $end - $start + 1);
            $offset = $end + 1;
        }
        return $output . self::rewriteLinks(substr($html, $offset), $filters);
    }

    private static function rewriteLinks(string $html, array $filters): string
    {
        $result = preg_replace_callback('~(\bhref\s*=\s*)(?:"([^"]*)"|\x27([^\x27]*)\x27)~i', function ($m) use ($filters) {
            $single = array_key_exists(3, $m);
            $quote = $single ? "'" : '"';
            $url = html_entity_decode($single ? $m[3] : $m[2], ENT_QUOTES, 'UTF-8');
            $site = (string) ($GLOBALS['getSettings']['siteURL'] ?? '');
            if ($site !== '' && str_starts_with($url, rtrim($site, '/') . '/'))
                $url = substr($url, strlen(rtrim($site, '/')));
            $native = false;
            if (str_starts_with($url, '/') && !str_starts_with($url, '//')) {
                $path = (string) parse_url($url, PHP_URL_PATH);
                $native = rtrim($path, '/') === '/logout' || self::isDisabled($path) || self::service()->redirectTarget($path, $filters) !== null;
            }
            $new = self::service()->catalog->link($url, $filters);
            $attribute = $new === $url ? $m[0] : $m[1] . $quote . htmlspecialchars($new, ENT_QUOTES, 'UTF-8') . $quote;
            return $native ? 'data-no-spa ' . $attribute : $attribute;
        }, $html);
        return $result ?? $html;
    }
}
