<?php

$zonelyOnlineUserId = (is_array($getAccount ?? null) && isset($getAccount['id'])) ? (int) $getAccount['id'] : 0;
$documentOnlineUsers = $db->prepare("SELECT * FROM onlineuserslist WHERE userid = ?");
$documentOnlineUsers->execute(array($zonelyOnlineUserId));

if ($documentOnlineUsers->rowCount() > 0) {
    $updateDocumentOnlineUsers = $db->prepare("UPDATE onlineuserslist SET expiry_at = ?, created_at = ? WHERE userid = ?");
    $updateDocumentOnlineUsers->execute(array(createTime(14), date("Y-m-d H:i:s"), $zonelyOnlineUserId));
} else {
    if ($zonelyOnlineUserId) {
        $insertDocumentOnlineUsers = $db->prepare("INSERT INTO onlineuserslist (userid, expiry_at, created_at) VALUES (?, ?, ?)");
        $insertDocumentOnlineUsers->execute(array($zonelyOnlineUserId, createTime(14), date("Y-m-d H:i:s")));
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
        $ua = $_SERVER['HTTP_USER_AGENT'];
        $now = date('Y-m-d H:i:s');
        $oneHourAgo = date('Y-m-d H:i:s', strtotime('-1 hour'));
        $db->prepare("DELETE FROM visitors WHERE visit_time < ?")->execute([$oneHourAgo]);

        $check = $db->prepare("SELECT COUNT(*) FROM visitors WHERE ip_address = ? AND visit_time >= ?");
        $check->execute([$ip, $oneHourAgo]);
        $exists = $check->fetchColumn();
        if ($exists == 0) {
            $insertVisitor = $db->prepare("INSERT INTO visitors (ip_address, user_agent) VALUES (?, ?)");
            $insertVisitor->execute([$ip, $ua]);
        }
    }
}
