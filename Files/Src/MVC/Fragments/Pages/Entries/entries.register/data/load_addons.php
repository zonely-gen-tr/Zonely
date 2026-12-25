<?php

if (isset($_SESSION["login"])) {
    load("/profile");
}

if (!isset($addons) || !is_array($addons)) {
    $addons = json_decode($getSettings['addons'] ?? '[]', true);
}

$ingame = (int) ($addons['ingame'] ?? 0);
$game = strtolower(trim($addons['game'] ?? ''));

if ($ingame === 1 && $game !== '' && $game !== 'minecraft' && $game !== 'hytale') {
    load('/404');
    exit;
}

$brandTitle = $getSettings["team"];

$headerBgName = $getSettings["headerBg"] ?? '';
$headerBgType = $getSettings["headerBgType"] ?? '';

$headerBgUrl = $getSettings["headerBg"] ? '/Files/Assets/img/header/' . $getSettings["headerBg"] . '.' . $getSettings["headerBgType"] : 'https://wallpapercg.com/media/ts_orig/33032.webp';
$authLogoUrl = mvc_settings_asset_url(is_array($getSettings ?? null) ? $getSettings : [], 'logo', 'logoType', 'logo');

$areaFields = $db->prepare("SELECT * FROM areas ORDER BY
  CASE WHEN row_order IS NULL THEN 1 ELSE 0 END,
  row_order ASC, id DESC");
$areaFields->execute();
$areas = $areaFields->fetchAll(PDO::FETCH_ASSOC);
