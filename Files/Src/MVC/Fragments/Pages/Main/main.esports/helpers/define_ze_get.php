<?php

if (!function_exists('ze_get')) {
    function ze_get(string $key, $default = null)
    {
        if (function_exists('get')) {
            $value = get($key);
            if ($value !== null && (!(is_string($value)) || trim($value) !== '')) {
                return $value;
            }
        }
        if (isset($_GET[$key])) {
            return $_GET[$key];
        }
        return $default;
    }
}

$zeTarget = (string) ze_get('target', 'esports');
$zeAction = ze_get('action', 'getAll');
$zeTournament = trim((string) ze_get('tournament', ze_get('id', '')));
$zeRequestPath = (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH);
if ($zeTournament === '' && $zeRequestPath !== '') {
    if (preg_match('~^/esports/([0-9A-Za-z_-]+)/?$~', $zeRequestPath, $matches) === 1) {
        $zeTournament = trim(rawurldecode((string) $matches[1]));
    }
}
$zeIsDetailPage = $zeTournament !== '';
