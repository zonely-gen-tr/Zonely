<?php

$stmt = $db->query(" SELECT id, parentID, name FROM productcategories ORDER BY parentID, row_order, name");
$catsRaw = $stmt->fetchAll(PDO::FETCH_ASSOC);
$byId = [];
foreach ($catsRaw as $c) {
    $c['children'] = [];
    $byId[$c['id']] = $c;
}
$tree = [];
foreach ($byId as $id => &$c) {
    if ((int) $c['parentID'] === 0) {
        $tree[$id] = &$c;
    } elseif (isset($byId[$c['parentID']])) {
        $byId[$c['parentID']]['children'][$id] = &$c;
    }
}
unset($c);

$stmt = $db->query("SELECT id, name AS productName, categoryID, plugin_data, skin_data, cosmetic_data FROM products");
$allProds = $stmt->fetchAll(PDO::FETCH_ASSOC);
$prodsByCat = [];
foreach ($allProds as $p) {
    $prodsByCat[(int) $p['categoryID']][] = $p;
}
renderTree($tree, $prodsByCat);
