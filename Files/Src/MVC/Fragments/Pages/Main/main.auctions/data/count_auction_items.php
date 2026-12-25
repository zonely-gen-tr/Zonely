<?php

$countStmt = $db->prepare("SELECT COUNT(*) FROM auction_items WHERE approved = 1 AND buyer_user_id IS NULL AND server_id = ?");
$countStmt->execute([$serverId]);
$totalItems = (int) $countStmt->fetchColumn();
$pages = max(1, (int) ceil($totalItems / $pageSize));
$page = min($page, $pages);
$offset = ($page - 1) * $pageSize;

$itemsStmt = $db->prepare("SELECT * FROM auction_items WHERE approved = 1 AND buyer_user_id IS NULL AND server_id = ? ORDER BY created_at DESC LIMIT ? OFFSET ?");
$itemsStmt->bindValue(1, $serverId, PDO::PARAM_INT);
$itemsStmt->bindValue(2, $pageSize, PDO::PARAM_INT);
$itemsStmt->bindValue(3, $offset, PDO::PARAM_INT);
$itemsStmt->execute();
$items = $itemsStmt->fetchAll(PDO::FETCH_ASSOC);
