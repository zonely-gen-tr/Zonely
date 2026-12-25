<?php

$profiles = $db->prepare("SELECT * FROM profiles WHERE userid = ?");
$profiles->execute(array($_GET["id"]));
$getprofiles = $profiles->fetch();
$profileMessagesListUrl = getControllers("User", "UserProfileMessagesListController");
$profileMessagesCreateUrl = getControllers("User", "UserProfileMessageCreateController");
$profileMessagesLikeUrl = getControllers("User", "UserProfileMessageLikeToggleController");
$profileMessagesDeleteUrl = getControllers("User", "UserProfileMessageDeleteController");
$profilePageUserId = (int) $_GET["id"];
$canPostProfileMessage = isset($getAccount["id"]) && (int) $getAccount["id"] > 0;
$profileMessageViewerId = $canPostProfileMessage ? (int) $getAccount["id"] : 0;
$profileMessagePermissions = [];
if ($profileMessageViewerId > 0 && function_exists("getMergedPermissions")) {
    $rawProfileMessagePermissions = json_decode((string) getMergedPermissions($profileMessageViewerId), true);
    if (is_array($rawProfileMessagePermissions)) {
        $profileMessagePermissions = $rawProfileMessagePermissions;
    }
}
$canManageProfileMessages = $profileMessageViewerId > 0 &&
    (
        $profileMessageViewerId === $profilePageUserId ||
        in_array("reports", $profileMessagePermissions, true)
    );
$profileMessageAvatarUserId = $canPostProfileMessage ? (int) $getAccount["id"] : $profilePageUserId;
$profileMessageAvatar = getUserAvatar($profileMessageAvatarUserId);

$profileLastSeenStmt = $db->prepare("SELECT created_at, expiry_at FROM onlineuserslist WHERE userid = ? ORDER BY COALESCE(expiry_at, created_at) DESC LIMIT 1");
$profileLastSeenStmt->execute([$profilePageUserId]);
$profileLastSeenRow = $profileLastSeenStmt->fetch(PDO::FETCH_ASSOC) ?: [];

require_once __ROOT__ . '/Files/Src/MVC/Support/UserActivityDates.php';
$profileUser = is_array($getSeelectTableForuserslist ?? null) ? $getSeelectTableForuserslist : [];
$profileLastSeenTimestamp = UserActivityDates::lastSeen($profileUser, $profileLastSeenRow);
$profileIsOnline = !empty($profileLastSeenRow['expiry_at']) &&
    strtotime((string) $profileLastSeenRow['expiry_at']) > time();
$profileLastSeenDate = $profileLastSeenTimestamp === null ? null : date('Y-m-d H:i:s', $profileLastSeenTimestamp);
$profileLastSeenText = $profileIsOnline
    ? _('Şu anda çevrimiçi')
    : ($profileLastSeenDate === null ? _('Bilinmiyor') : convertTime($profileLastSeenDate, 2, true));
$profileLastSeenRelative = $profileLastSeenDate === null ? '' : convertTime($profileLastSeenDate);

$registeredTimestamp = UserActivityDates::registered($profileUser);
$profileRegisteredText = $registeredTimestamp === null
    ? _('Bilinmiyor')
    : convertTime(date('Y-m-d H:i:s', $registeredTimestamp), 2, true);
