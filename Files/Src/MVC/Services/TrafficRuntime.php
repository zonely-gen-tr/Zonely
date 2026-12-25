<?php

declare(strict_types=1);

namespace Zonely\MVC\Services;

require_once __DIR__ . '/TrafficService.php';

final class TrafficRuntime
{
    public static function decorate(string $html, string $scope = 'site'): string
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET' || (!str_contains($html, '<title') && !str_contains($html, 'zonely-spa-partial') && !str_contains($html, 'id="zonely_content"')) || str_contains($html, 'data-zonely-source="TrafficMonitor"'))
            return $html;
        try {
            $path = TrafficService::path((string) ($_SERVER['REQUEST_URI'] ?? '/'));
            if (!$path)
                return $html;
            if (!function_exists('p2_load_ZonelyPrivacy'))
                return $html;
            \p2_load_ZonelyPrivacy();
            if (!\ZonelyPrivacy::allowTraffic($GLOBALS['db'] ?? null, $scope, (string) ($_SERVER['REQUEST_URI'] ?? '/')))
                return $html;
            $service = TrafficService::runtime();
            $ua = (string) ($_SERVER['HTTP_USER_AGENT'] ?? '');
            $account = $GLOBALS['getAccount'] ?? [];
            preg_match('~<title\b[^>]*>([^<]*)</title>~i', $html, $match);
            $title = TrafficService::text(html_entity_decode($match[1] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'), 255);
            if ($scope === 'site' && $title === '' && function_exists('mvc_fragment')) {
                $seo = \mvc_fragment('Navigations/titles/helpers/define_zseo_get', array_merge($GLOBALS, ['route' => $_GET['route'] ?? $GLOBALS['route'] ?? 'main.home']));
                $title = TrafficService::text($seo['seoTitle'] ?? '', 255);
                if ($title !== '' && stripos($html, '<head') !== false)
                    $html = preg_replace('~(<head\b[^>]*>)~i', '$1<title>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</title>', $html, 1);
            }
            $status = http_response_code() ?: 200;
            if ($scope === 'admin' && function_exists('zonely_admin_route_label'))
                $title = \zonely_admin_route_label(\zonely_admin_canonical_route((string) ($GLOBALS['zonelyAdminResolvedRoute'] ?? $_GET['route'] ?? 'graphics')));
            if (TrafficService::bot($ua))
                return $html;
            if (session_status() !== PHP_SESSION_ACTIVE && !(($scope === 'site' && function_exists('mvc_public_render_session_read_only') && \mvc_public_render_session_read_only()) || ($scope === 'admin' && function_exists('mvc_admin_render_session_read_only') && \mvc_admin_render_session_read_only())))
                return $html;
            $config = ['scope' => $scope, 'path' => $path, 'title' => $title, 'status' => $status, 'token' => $service->token($path, $scope, (int) ($account['id'] ?? 0), session_id(), $status), 'nonce' => bin2hex(random_bytes(12)), 'endpoint' => '/Files/Src/MVC/Http/Endpoints/traffic.php'];
            ob_start();
            require dirname(__DIR__) . '/Views/Traffic/client.php';
            $script = (string) ob_get_clean();
            if (preg_match('~<div\b[^>]*\bid=["\x27]zonely_content["\x27][^>]*>~i', $html, $content, PREG_OFFSET_CAPTURE))
                return substr_replace($html, $script, $content[0][1] + strlen($content[0][0]), 0);
            $pos = strripos($html, '</body>');
            return $pos === false ? $html . $script : substr_replace($html, $script, $pos, 0);
        } catch (\Throwable $e) {
            error_log('[Traffic] ' . $e->getMessage());
            return $html;
        }
    }
}
