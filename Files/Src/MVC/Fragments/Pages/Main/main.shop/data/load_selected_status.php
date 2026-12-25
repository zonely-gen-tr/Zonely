<?php

$selectedStatus = get('server') ?? get('category');
$stmt = $db->prepare("SELECT * FROM productcategories WHERE slug = ?");
$stmt->execute([$selectedStatus]);
$current = $stmt->fetch(PDO::FETCH_ASSOC);

$orderBy = "
    ORDER BY
        CASE WHEN row_order IS NULL THEN 1 ELSE 0 END,
        row_order ASC,
        id DESC
";

$sidebarParent = null;
$sidebarShowsChildren = false;

if ($current) {
    if ((int) ($current['parentID'] ?? 0) > 0) {
        $parentStmt = $db->prepare("SELECT * FROM productcategories WHERE id = ? LIMIT 1");
        $parentStmt->execute([(int) $current['parentID']]);
        $sidebarParent = $parentStmt->fetch(PDO::FETCH_ASSOC) ?: null;

        $q = $db->prepare("
        SELECT *
        FROM productcategories
        WHERE parentID = ?
        $orderBy
    ");
        $q->execute([(int) $current['parentID']]);
        $sidebarShowsChildren = true;
    } else {
        $sidebarParent = $current;

        $q = $db->prepare("
        SELECT *
        FROM productcategories
        WHERE parentID = ?
        $orderBy
    ");
        $q->execute([(int) $current['id']]);

        if ($q->rowCount() > 0) {
            $sidebarShowsChildren = true;
        } else {
            $q = $db->prepare("
        SELECT *
        FROM productcategories
        WHERE parentID = 0 OR parentID IS NULL
        $orderBy
    ");
            $q->execute();
            $sidebarParent = null;
        }
    }
} else {
    $q = $db->prepare("
        SELECT *
        FROM productcategories
        WHERE parentID = 0 OR parentID IS NULL
        $orderBy
    ");
    $q->execute();
}

$cats = $q->fetchAll(PDO::FETCH_ASSOC);
$useNavFill = count($cats) > 1;
