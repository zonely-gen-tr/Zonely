<?php

return [
    'run_admin_main_redemptions' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
getMergedPermissionsSelected($getAccount["id"], "redemptions");
ZONELY_MVC_CODE,
    ],
    'prepare_parts' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
function generateGiftCode()
        {
          $parts = [];
          for ($i = 0; $i < 3; $i++) {
            $part = strtoupper(substr(str_shuffle("ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, 5));
            $parts[] = $part;
          }
          return implode("-", $parts);
        }
ZONELY_MVC_CODE,
    ],
    'value_admin_main_redemptions' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo generateGiftCode();
ZONELY_MVC_CODE,
    ],
    'prepare_stmt' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$stmt = $db->query("
    SELECT id, parentID, name
    FROM productcategories
    ORDER BY parentID, row_order, name
  ");
              $catsRaw = $stmt->fetchAll(PDO::FETCH_ASSOC);
              $byId = [];
              foreach ($catsRaw as $c) {
                $c['children'] = [];
                $byId[$c['id']] = $c;
              }
              $tree = [];
              foreach ($byId as $id => &$c) {
                if ((int)$c['parentID'] === 0) {
                  $tree[$id] = &$c;
                } elseif (isset($byId[$c['parentID']])) {
                  $byId[$c['parentID']]['children'][$id] = &$c;
                }
              }
              unset($c);

              $stmt = $db->query("
    SELECT id, name AS productName, categoryID, plugin_data, skin_data, cosmetic_data
    FROM products
  ");
              $allProds = $stmt->fetchAll(PDO::FETCH_ASSOC);
              $prodsByCat = [];
              foreach ($allProds as $p) {
                $prodsByCat[(int)$p['categoryID']][] = $p;
              }

              renderTree($tree, $prodsByCat);
ZONELY_MVC_CODE,
    ],
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
        $csrf = new CSRF('csrf-sessions', 'csrf-token');
        echo $csrf->input('insertRedemptions');
ZONELY_MVC_CODE,
    ],
];
