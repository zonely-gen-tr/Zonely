<?php

declare(strict_types=1);

if (!defined('ZONELY_LOTTERY_REVIEW')) {
    http_response_code(404);
    exit;
}

$GLOBALS['getAccount'] = $getAccount;
$GLOBALS['getSettings'] = $getSettings;
$GLOBALS['getAccount']['username'] ??= $getAccount['nick'] ?? 'Player';
$GLOBALS['demoData'] = [];
foreach ([
    'servers' => 'SELECT id,name FROM plugin_servers ORDER BY row_order,id',
    'products' => 'SELECT id,name,categoryID,plugin_data FROM products ORDER BY row_order,id',
    'productcategories' => 'SELECT id,name FROM productcategories ORDER BY id',
] as $type => $sql) {
    try {
        $GLOBALS['demoData'][$type] = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $error) {
        $GLOBALS['demoData'][$type] = [];
    }
}

$e = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
