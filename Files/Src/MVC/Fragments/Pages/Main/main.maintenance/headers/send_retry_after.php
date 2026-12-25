<?php

http_response_code(503);
header('Retry-After: 3600');

$settingsStmt = $db->query("SELECT * FROM settings ORDER BY id DESC LIMIT 1");
$getSettings = $settingsStmt->fetch(PDO::FETCH_ASSOC) ?: [];

$defaultMaintenanceMessage = _('Sitemiz şu anda bakım modundadır. Canlı desteğimizi kullanarak yardım alabilirsiniz.');
$maintenanceMessage = trim((string) ($getSettings["maintenance_message"] ?? ''));
$maintenanceMessage = $maintenanceMessage !== '' ? $maintenanceMessage : $defaultMaintenanceMessage;

$addons = json_decode((string) ($getSettings["addons"] ?? ''), true);

if (is_string($addons)) {
    $addons = json_decode($addons, true);
}

if (!is_array($addons)) {
    $addons = [];
}

$ingame = (int) ($addons['ingame'] ?? 0);
$gameKey = strtolower(trim((string) ($addons['game'] ?? '')));

$loginRoutes = [
    'minecraft' => '/login',
    'fivem' => '/cfx-router',
    'gtavi' => '/cfx-router',
    'roblox' => '/roblox-router',
    'rust' => '/steam-router',
    'unturned' => '/steam-router',
    'arksurvival' => '/steam-router',
    'garrysmod' => '/steam-router',
    'csgo' => '/steam-router'
];

if ($ingame !== 1) {
    $loginUrl = '/login';
} else {
    $loginUrl = $loginRoutes[$gameKey] ?? '/login';
}

$spaAllowed = $loginUrl === '/login';

$logoFile = '';
$logo = trim((string) ($getSettings["logo"] ?? ''));
$logoType = trim((string) ($getSettings["logoType"] ?? ''));

if ($logo !== '' && $logoType !== '') {
    $logoFile = '/Files/Assets/img/logo/'
        . rawurlencode($logo)
        . '.'
        . rawurlencode($logoType);
}
