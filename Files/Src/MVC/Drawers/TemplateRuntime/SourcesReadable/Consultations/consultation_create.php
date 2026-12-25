<?php

return [
    'prepare_csrf' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
require_once(__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
if (!isset($getAccount["id"])) {
    load("/404");
}
ZONELY_DRAWER_CODE,
    ],
    'prepare_product_category' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$productCategory = $db->prepare("SELECT * FROM consultationssections WHERE id = ?");
$productCategory->execute(array(get("id")));
$getProductCategory = $productCategory->fetch();
ZONELY_DRAWER_CODE,
    ],
    'prepare_stmt' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
$stmt = $db->query("SELECT id, name, parentID FROM consultationssections ORDER BY parentID, name");
                            $all = $stmt->fetchAll(PDO::FETCH_ASSOC);

                            $tree = [];
                            foreach ($all as $r) {
                                $key = ($r['parentID'] === null ? 0 : (int)$r['parentID']);
                                $tree[$key][] = $r;
                            }

                            function renderOptions($parentId, $level, &$tree, $isParent = true)
                            {
                                if (!isset($tree[$parentId])) return;

                                foreach ($tree[$parentId] as $cat) {
                                    $indent = str_repeat('&nbsp;', $level * 4);
                                    $isDisabled = ($level === 0) ? 'disabled' : '';
                                    printf(
                                        '<option value="%d" %s>%s%s</option>',
                                        $cat['id'],
                                        $isDisabled,
                                        $indent,
                                        htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8')
                                    );
                                    renderOptions($cat['id'], $level + 1, $tree, false);
                                }
                            }
ZONELY_DRAWER_CODE,
    ],
    'run_consultation_create' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
renderOptions(0, 0, $tree);
ZONELY_DRAWER_CODE,
    ],
    'csrf_create_consultations_input' => [
        'kind' => 'php',
        'code' => <<<'ZONELY_DRAWER_CODE'
echo $csrf->input('createConsultations');
ZONELY_DRAWER_CODE,
    ],
];
