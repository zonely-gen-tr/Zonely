<?php

return [
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_packet' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$packet = $db->prepare("SELECT * FROM productpackets WHERE id = ?");
    $packet->execute([get("id")]);
    $getNotifications = $packet->fetch(PDO::FETCH_ASSOC);
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'prepare_stmt' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$stmt = $db->query("SELECT * FROM productcategories ORDER BY parentID, name");
                                $flatCats = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                $catsById = [];
                                foreach ($flatCats as $cat) {
                                    $cat['children'] = [];
                                    $catsById[$cat['id']] = $cat;
                                }
                                $tree = [];
                                foreach ($catsById as $id => $cat) {
                                    if (!empty($cat['parentID']) && isset($catsById[$cat['parentID']])) {
                                        $catsById[$cat['parentID']]['children'][] = &$catsById[$id];
                                    } else {
                                        $tree[] = &$catsById[$id];
                                    }
                                }
ZONELY_MVC_CODE,
    ],
    'run_packets_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
renderCategoryTree($tree, 0, $getNotifications["category_id"] ?? null);
ZONELY_MVC_CODE,
    ],
    'value_get_notifications' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getNotifications['name']);
ZONELY_MVC_CODE,
    ],
    'request_id_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getNotifications['expiry_at'] != '1000-01-01 00:00:00') ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getNotifications['price'];
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getNotifications['expiry_at'] == '1000-01-01 00:00:00') ? '' : date('Y-m-d', strtotime($getNotifications['expiry_at']));
ZONELY_MVC_CODE,
    ],
    'request_id_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo ($getNotifications['products'] != '0') ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'request_id_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'prepare_cid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$cid = get("id");
                                $rawJson = ($getNotifications['products'] != 0)
                                    ? $getNotifications['products']
                                    : '';
ZONELY_MVC_CODE,
    ],
    'value_cid' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $cid;
ZONELY_MVC_CODE,
    ],
    'request_id_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_notifications_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getNotifications['products'] ?: '');
ZONELY_MVC_CODE,
    ],
    'value_cid_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $cid;
ZONELY_MVC_CODE,
    ],
    'request_id_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get('id');
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
                    $csrf = new CSRF('csrf-sessions', 'csrf-token');
                    echo $csrf->input('updatePackets');
ZONELY_MVC_CODE,
    ],
    'end_if_packets_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
