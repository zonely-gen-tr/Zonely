<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
$host = $_SERVER['HTTP_HOST'];
$domain = preg_replace('/^www\./i', '', $host);

$currentUserId = $getAccount['id'] ?? null;
$currentUsername = null;
if ($currentUserId) {
    if (function_exists('getUserPermDisplayNameOppositeThree')) {
        $currentUsername = getUserPermDisplayNameOppositeThree($currentUserId);
    } elseif (function_exists('getUsername')) {
        $currentUsername = getUsername($currentUserId);
    }
}
$currentUsername = $currentUsername ?? ($getAccount['username'] ?? ($getAccount['name'] ?? null));

$currentAvatar = null;
if ($currentUserId) {
    if (function_exists('getAvatar')) $currentAvatar = getAvatar($currentUserId);
    elseif (function_exists('getUserAvatar')) $currentAvatar = getUserAvatar($currentUserId);
}
$currentAvatar = $currentAvatar ?: "https://via.placeholder.com/256";

if (function_exists('meetingResolveSiteKey')) {
    $siteKey = meetingResolveSiteKey($_SERVER['HTTP_HOST'] ?? null);
} else {
    $siteKey = strtolower(trim($_SERVER['HTTP_HOST'] ?? 'default'));
    $siteKey = preg_replace('/[^a-z0-9._-]+/', '-', $siteKey);
    $siteKey = trim($siteKey, '-.');
    if ($siteKey === '') $siteKey = 'default';
    $siteKey = substr($siteKey, 0, 120);
}

if (!function_exists('meetingEndpointUrl')) {
    function meetingEndpointUrl(string $container, string $siteKey): string
    {
        $base = function_exists('getControllers')
            ? getControllers("Meeting", $container)
            : "/Files/Controllers/ControllersAll.php?main=Meeting&container={$container}";
        $separator = strpos($base, '?') === false ? '?' : '&';
        return $base . $separator . 'site=' . urlencode($siteKey);
    }
}

$meetingEndpoints = [
    'list'         => meetingEndpointUrl("MeetingListController", $siteKey),
    'participants' => meetingEndpointUrl("MeetingParticipantsController", $siteKey),
    'create'       => meetingEndpointUrl("MeetingCreateController", $siteKey),
    'join'         => meetingEndpointUrl("MeetingJoinController", $siteKey),
    'leave'        => meetingEndpointUrl("MeetingLeaveController", $siteKey),
    'state'        => meetingEndpointUrl("MeetingStateController", $siteKey),
];

$meetingCsrfToken = $csrf->string('meetingActions');
$currentUserIdJs  = (int)($currentUserId ?? 0);
$currentUserDnJs  = (string)($currentUsername ?? 'Kullanıcı');
$currentAvatarJs  = (string)($currentAvatar ?? "https://via.placeholder.com/256");
ZONELY_MVC_CODE,
    ],
];
