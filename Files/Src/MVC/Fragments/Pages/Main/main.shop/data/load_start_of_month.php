<?php

$startOfMonth = date('Y-m-01 00:00:00');
$endOfMonth = date('Y-m-01 00:00:00', strtotime('first day of next month'));
$product = $db->prepare("SELECT P.id                    AS urunID, P.id                    AS idx, NULL                    AS packetsID, NULL                    AS urunler, P.name                  AS namex, P.slug                  AS slugx, P.image_id              AS image_idx, P.image_type            AS image_typex, P.row_order, P.productType, P.price, P.discountedPrice, P.discountexpiry_at, P.paidFreeStatus, P.stock, P.details, P.plugin_data, P.gametype, P.skin_data, P.cosmetic_data, PC.slug                 AS categorySlug, 'product'               AS source, sales.monthlySales AS totalSales FROM products P INNER JOIN productcategories PC ON PC.id = P.categoryID INNER JOIN ( SELECT C.productid, COUNT(*) AS monthlySales FROM productlicenses C WHERE C.created_at >= :start AND C.created_at < :end GROUP BY C.productid ) AS sales ON sales.productid = P.id ORDER BY totalSales DESC, CASE WHEN row_order IS NULL THEN 1 ELSE 0 END, row_order ASC, urunID DESC LIMIT 8");
$product->execute([
    ':start' => $startOfMonth,
    ':end' => $endOfMonth
]);
