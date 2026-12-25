<?php

$profileId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$playerRow = null;
if ($profileId > 0) {
    $playerStmt = $db->prepare("SELECT * FROM userslist WHERE id = ? LIMIT 1");
    $playerStmt->execute([$profileId]);
    $playerRow = $playerStmt->fetch(PDO::FETCH_ASSOC);
}

$inventoryServersUrl = getControllers("Inventory", "InventoryServersController");
$inventoryFetchUrl = getControllers("Inventory", "InventoryFetchController");

$inventoryRows = [
    [9, 10, 11, 12, 13, 14, 15, 16, 17],
    [18, 19, 20, 21, 22, 23, 24, 25, 26],
    [27, 28, 29, 30, 31, 32, 33, 34, 35],
];

$hotbarSlots = range(0, 8);

$armorSlots = [
    'HELMET' => _('Kask'),
    'CHESTPLATE' => _('Göğüs'),
    'LEGGINGS' => _('Pantolon'),
    'BOOTS' => _('Çizme')
];

$playerName = $playerRow ? ($playerRow['nick'] ?? _('Bilinmiyor')) : '';

$skinUrl = '';
if ($playerName && $playerName !== _('Bilinmiyor')) {
    $skinUrl = getControllers("Skin", "FullSkin") . "&player=" . urlencode($playerName);
}
