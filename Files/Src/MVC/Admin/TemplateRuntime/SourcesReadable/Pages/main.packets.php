<?php

return [
    'run_admin_main_packets' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "packets");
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
    'run_admin_main_packets_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
renderCategoryTree($tree);
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
        $csrf = new CSRF('csrf-sessions', 'csrf-token');
        echo $csrf->input('insertPackets');
ZONELY_MVC_CODE,
    ],
];
