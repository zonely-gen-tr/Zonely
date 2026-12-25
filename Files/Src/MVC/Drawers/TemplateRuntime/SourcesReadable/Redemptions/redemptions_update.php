<?php

return [
    'if_get_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
if (get("id")) :
ZONELY_MVC_CODE,
    ],
    'prepare_redemptions' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$redemptions = $db->prepare("SELECT * FROM redemptions WHERE id = ?");
    $redemptions->execute(array(get("id")));
    $getRedemptions = $redemptions->fetch();
ZONELY_MVC_CODE,
    ],
    'request_id' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo get("id");
ZONELY_MVC_CODE,
    ],
    'value_get_redemptions' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getRedemptions['code']);
ZONELY_MVC_CODE,
    ],
    'value_get_redemptions_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getRedemptions['duration_status'] == 0 ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_redemptions_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getRedemptions['duration_status'] == 1 ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_redemptions_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getRedemptions['duration_status'] == 1 ? '' : 'd-none';
ZONELY_MVC_CODE,
    ],
    'value_get_redemptions_additional' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getRedemptions['duration']);
ZONELY_MVC_CODE,
    ],
    'prepare_stored_json' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
$storedJson = json_decode($getRedemptions['products'] ?? '{}', true);
                    if (!is_array($storedJson)) {
                        $storedJson = [];
                    }

                    $creditValue = '';
                    if (!empty($storedJson['credit_data']) && is_array($storedJson['credit_data'])) {
                        $creditEntry = reset($storedJson['credit_data']);
                        if (is_array($creditEntry)) {
                            $creditValue = $creditEntry['credit'] ?? $creditEntry['amount'] ?? $creditEntry['credits'] ?? '';
                        }
                    }
                    $isCreditReward = $creditValue !== '';

                    $selectedEntry = null;
                    foreach (['plugin_data', 'skin_data', 'cosmetic_data', 'normal'] as $group) {
                        if (!empty($storedJson[$group]) && is_array($storedJson[$group])) {
                            $selectedEntry = reset($storedJson[$group]);
                            break;
                        }
                    }

                    if ($selectedEntry !== null) {
                        $pid   = $selectedEntry['product_id'];
                        $order = $selectedEntry['order'] ?? null;
                        $selectedValue = $order !== null
                            ? "{$pid}:{$order}"
                            : (string)$pid;
                    } else {
                        $selectedValue = null;
                    }
ZONELY_MVC_CODE,
    ],
    'value_is_credit_reward' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo !$isCreditReward ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_is_credit_reward_primary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isCreditReward ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_is_credit_reward_secondary' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isCreditReward ? 'd-none' : '';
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

                            $visited = [];
ZONELY_MVC_CODE,
    ],
    'run_redemptions_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
renderTree($tree, $prodsByCat, 0, $visited, $selectedValue);
ZONELY_MVC_CODE,
    ],
    'value_is_credit_reward_alternate' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $isCreditReward ? '' : 'd-none';
ZONELY_MVC_CODE,
    ],
    'value_credit_value' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars((string)$creditValue);
ZONELY_MVC_CODE,
    ],
    'value_get_redemptions_extended' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getRedemptions['stock_type'] === 'unlimited' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_redemptions_fallback' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getRedemptions['stock_type'] === 'limited' ? 'selected' : '';
ZONELY_MVC_CODE,
    ],
    'value_get_redemptions_final' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo $getRedemptions['stock_type'] === 'limited' ? '' : 'd-none';
ZONELY_MVC_CODE,
    ],
    'value_get_redemptions_detail' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
echo htmlspecialchars($getRedemptions['stock']);
ZONELY_MVC_CODE,
    ],
    'request_id_primary' => [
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
                    echo $csrf->input('updateRedemptions');
ZONELY_MVC_CODE,
    ],
    'end_if_redemptions_update' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_MVC_CODE'
endif;
ZONELY_MVC_CODE,
    ],
];
