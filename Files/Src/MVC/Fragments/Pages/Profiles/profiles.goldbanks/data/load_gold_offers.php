<?php

$goldOffers = $db->query("SELECT * FROM golds ORDER BY CASE WHEN row_order IS NULL THEN 1 ELSE 0 END, row_order ASC, id DESC")->fetchAll(PDO::FETCH_ASSOC);

$productIds = [];
$nodeIds = [];
foreach ($goldOffers as $offer) {
    if ((int) $offer['hookType'] === 2) {
        $offerProducts = zonelyGoldDecode($offer['jsonProduct'] ?? '[]');
        foreach (['normal', 'plugin_data', 'skin_data', 'cosmetic_data'] as $section) {
            foreach (($offerProducts[$section] ?? []) as $entry) {
                if (is_array($entry) && isset($entry['product_id']))
                    $productIds[] = (int) $entry['product_id'];
            }
        }
    } elseif ((int) $offer['hookType'] !== 1 && !empty($offer['hostID'])) {
        $nodeIds[] = (int) $offer['hostID'];
    }
}
$productIds = array_values(array_unique(array_filter($productIds)));
$nodeIds = array_values(array_unique(array_filter($nodeIds)));

$productsById = [];
$statsById = [];
$versionsById = [];
if ($productIds) {
    $marks = implode(',', array_fill(0, count($productIds), '?'));
    $productStmt = $db->prepare("SELECT P.id AS idx, P.name AS namex, P.slug AS slugx, P.image_id AS image_idx, P.image_type AS image_typex, P.productType, P.paidFreeStatus, P.details, P.plugin_data, P.gametype, P.skin_data, P.cosmetic_data, PC.slug AS categorySlug FROM products P INNER JOIN productcategories PC ON PC.id=P.categoryID WHERE P.id IN ($marks)");
    $productStmt->execute($productIds);
    foreach ($productStmt->fetchAll(PDO::FETCH_ASSOC) as $productRow)
        $productsById[(int) $productRow['idx']] = $productRow;

    $salesStmt = $db->prepare("SELECT productid, COUNT(*) AS sold FROM licenses WHERE productid IN ($marks) GROUP BY productid");
    $salesStmt->execute($productIds);
    foreach ($salesStmt->fetchAll(PDO::FETCH_ASSOC) as $row)
        $statsById[(int) $row['productid']]['sold'] = (int) $row['sold'];

    $ratingStmt = $db->prepare("SELECT productid, SUM(CASE WHEN rating > 3 THEN 1 ELSE 0 END) AS positive, SUM(CASE WHEN rating < 3 THEN 1 ELSE 0 END) AS negative FROM reviews WHERE productid IN ($marks) GROUP BY productid");
    $ratingStmt->execute($productIds);
    foreach ($ratingStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $statsById[(int) $row['productid']]['positive'] = (int) $row['positive'];
        $statsById[(int) $row['productid']]['negative'] = (int) $row['negative'];
    }

    $versionStmt = $db->prepare("SELECT U.productid, U.version FROM updates U INNER JOIN (SELECT productid, MAX(id) AS max_id FROM updates WHERE productid IN ($marks) GROUP BY productid) X ON X.max_id=U.id");
    $versionStmt->execute($productIds);
    foreach ($versionStmt->fetchAll(PDO::FETCH_ASSOC) as $row)
        $versionsById[(int) $row['productid']] = (string) $row['version'];
}

$nodesById = [];
if ($nodeIds) {
    $marks = implode(',', array_fill(0, count($nodeIds), '?'));
    $nodeStmt = $db->prepare("SELECT * FROM hostingnodes WHERE id IN ($marks)");
    $nodeStmt->execute($nodeIds);
    foreach ($nodeStmt->fetchAll(PDO::FETCH_ASSOC) as $node)
        $nodesById[(int) $node['id']] = $node;
}
