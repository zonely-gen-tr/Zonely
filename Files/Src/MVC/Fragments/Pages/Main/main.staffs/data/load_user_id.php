<?php

$kullaniciID = (int) $u['kullaniciID'];
$uid = $kullaniciID;
$avatarDisplay = getUserAvatar($uid);
$avatarFrameUrl = getUserAvatarFrameUrl($uid) ?? '';

$supportmsgs = $db->prepare('SELECT 1 FROM supportmsgs WHERE userid = ?');
$supportmsgs->execute([$kullaniciID]);

$documentedOnlineUsers = $db->prepare('SELECT created_at FROM onlineuserslist WHERE userid = ? AND expiry_at > ?');
$documentedOnlineUsers->execute([$kullaniciID, date('Y-m-d H:i:s')]);
$getDocumentedOnlineUsers = $documentedOnlineUsers->fetch(PDO::FETCH_ASSOC);
