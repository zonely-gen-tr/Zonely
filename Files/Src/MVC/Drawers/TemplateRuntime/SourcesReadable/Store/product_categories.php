<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
getMergedPermissionsSelected($getAccount["id"], "products");
ZONELY_DRAWER_CODE,
    ],
    'prepare_stmt' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$stmt = $db->query("SELECT id, name, parentID FROM productcategories ORDER BY parentID, name");
                                    $all = $stmt->fetchAll(PDO::FETCH_ASSOC);

                                    $tree = [];
                                    foreach ($all as $r) {
                                        $key = ($r['parentID'] === null ? 0 : (int)$r['parentID']);
                                        $tree[$key][] = $r;
                                    }

                                    function renderOptions($parentId, $level, &$tree)
                                    {
                                        if (! isset($tree[$parentId])) return;
                                        foreach ($tree[$parentId] as $cat) {
                                            $indent = str_repeat('&nbsp;', $level * 4);
                                            printf(
                                                '<option value="%d">%s%s</option>',
                                                $cat['id'],
                                                $indent,
                                                htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8')
                                            );
                                            renderOptions($cat['id'], $level + 1, $tree);
                                        }
                                    }
ZONELY_DRAWER_CODE,
    ],
    'run_product_categories' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
renderOptions(0, 0, $tree);
ZONELY_DRAWER_CODE,
    ],
    'csrf_insert_product_categories_input' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $csrf->input('insertProductCategories');
ZONELY_DRAWER_CODE,
    ],
];
