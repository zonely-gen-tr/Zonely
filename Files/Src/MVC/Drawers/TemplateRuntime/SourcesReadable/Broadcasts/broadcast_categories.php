<?php

return [
    'value_group_catalog' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo htmlspecialchars(json_encode($db->query('SELECT id, name FROM broadcastscategories ORDER BY CAST(row_order AS SIGNED), id')->fetchAll(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG), ENT_QUOTES, 'UTF-8');
ZONELY_DRAWER_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
getMergedPermissionsSelected($getAccount["id"], "broadcasts");
ZONELY_DRAWER_CODE,
    ],
    'csrf_insert_broadcasts_categories_input' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $csrf->input('insertBroadcastsCategories');
ZONELY_DRAWER_CODE,
    ],
];
