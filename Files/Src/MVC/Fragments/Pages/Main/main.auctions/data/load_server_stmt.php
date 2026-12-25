<?php

$serverStmt = $db->prepare("SELECT id, name FROM auctionservers WHERE id = ? LIMIT 1");
$serverStmt->execute([$serverId]);
$server = $serverStmt->fetch(PDO::FETCH_ASSOC);
