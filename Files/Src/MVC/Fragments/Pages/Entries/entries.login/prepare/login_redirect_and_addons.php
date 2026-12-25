<?php

$page = isset($_GET['page']) ? trim((string) $_GET['page']) : '';
if ($page !== '') {
    echo load('/' . ltrim($page, '/'));
    return;
}

$next = isset($_GET['next']) ? trim((string) $_GET['next']) : '';
if ($next === '') {
    $requestUri = (string) ($_SERVER['REQUEST_URI'] ?? '');
    $requestQuery = parse_url($requestUri, PHP_URL_QUERY);
    if (is_string($requestQuery) && $requestQuery !== '') {
        $requestParams = array();
        parse_str($requestQuery, $requestParams);
        if (!empty($requestParams['next'])) {
            $next = trim((string) $requestParams['next']);
        }
    }
}

if ($next !== '') {
    $decodedNext = rawurldecode($next);
    if ($next[0] !== '/' ||
            $decodedNext === '' ||
            $decodedNext[0] !== '/' ||
            strpos($decodedNext, '//') === 0 ||
            strpos($decodedNext, '\\') !== false ||
            preg_match('/[\r\n]/', $decodedNext) ||
            preg_match('~^/(?:login|register)(?:/|\?|\#|$)~i', $decodedNext)) {
        $next = '';
    }
}

if (isset($_SESSION['login'])) {
    load($next !== '' ? $next : '/profile');
    return;
}

if (!isset($addons) || !is_array($addons)) {
    $addons = json_decode($getSettings['addons'] ?? '[]', true);
    if (!is_array($addons))
        $addons = array();
}

$ingame = (int) ($addons['ingame'] ?? 0);
$game = strtolower(trim((string) ($addons['game'] ?? '')));
if ($ingame === 1 && $game !== '' && $game !== 'minecraft' && $game !== 'hytale') {
    load('/404');
    return;
}

$host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
$brandTitle = (string) ($getSettings['team'] ?? '');
$headerBgName = (string) ($getSettings['headerBg'] ?? '');
$headerBgType = (string) ($getSettings['headerBgType'] ?? '');
$headerBgUrl = !empty($getSettings['headerBg'])
    ? '/Files/Assets/img/header/' . $getSettings['headerBg'] . '.' . $getSettings['headerBgType']
    : 'https://wallpapercg.com/media/ts_orig/33032.webp';
$authLogoUrl = mvc_settings_asset_url(is_array($getSettings ?? null) ? $getSettings : [], 'logo', 'logoType', 'logo');
