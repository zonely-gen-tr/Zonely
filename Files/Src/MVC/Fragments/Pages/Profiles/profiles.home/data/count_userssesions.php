<?php

$getSessionuserslist = $db->prepare("SELECT * FROM userssesions WHERE userid = ? AND expiry_at > ?");
$getSessionuserslist->execute(array($getAccount["id"], date("Y-m-d H:i:s")));
$loadSessionuserslist = $getSessionuserslist->fetch();

$sessionRemaining = '';
$sessionProgress = 0;
if ($loadSessionuserslist) {
    $seconds = strtotime($loadSessionuserslist["expiry_at"]) - time();
    $days = floor($seconds / 86400);
    $seconds %= 86400;
    $hours = floor($seconds / 3600);
    $seconds %= 3600;
    $minutes = floor($seconds / 60);
    $seconds %= 60;
    $sessionRemaining = $days . _(' gün ') . $hours . _(' saat ') . $minutes . _(' dk');

    $start = DateTime::createFromFormat('Y-m-d H:i:s', $loadSessionuserslist["created_at"]);
    $end = DateTime::createFromFormat('Y-m-d H:i:s', $loadSessionuserslist["expiry_at"]);
    $current = DateTime::createFromFormat('Y-m-d H:i:s', date("Y-m-d H:i:s"));
    if ($start && $end && $current) {
        $sessionProgress = min(100, max(0, (($current->getTimestamp() - $start->getTimestamp()) / ($end->getTimestamp() - $start->getTimestamp())) * 100));
    }
}

$broadcastLoad = $db->query("SELECT * FROM broadcasts ORDER BY id DESC LIMIT 1");
$latestBroadcast = $broadcastLoad->fetch();
$totalBroadcasts = $db->query("SELECT COUNT(*) FROM broadcasts")->fetchColumn();
