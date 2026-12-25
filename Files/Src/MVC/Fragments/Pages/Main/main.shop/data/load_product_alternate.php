<?php

$product = $db->prepare("
    SELECT 
        P.id AS urunID,
        P.id AS idx,
        NULL AS packetsID,
        NULL AS urunler,
        P.name AS namex,
        P.slug AS slugx,
        P.image_id AS image_idx,
        P.image_type AS image_typex,
        P.row_order,
        P.productType,
        P.price,
        P.discountedPrice,
        P.discountexpiry_at,
        P.paidFreeStatus,
        P.stock,
        P.details,
        P.plugin_data,
        P.gametype,
        P.skin_data,
        P.cosmetic_data,
        PC.slug AS categorySlug,
        'product' AS source
    FROM products P
    INNER JOIN productcategories PC ON PC.id = P.categoryID
    WHERE P.categoryID = :catid_products

    UNION

    SELECT 
        PP.id AS urunID,
        PP.id AS idx,
        PP.id AS packetsID,
        PP.products AS urunler,
        PP.name AS namex,
        NULL AS slugx,
        NULL AS image_idx,
        NULL AS image_typex,
        PP.row_order,
        'software' AS productType,
        PP.price,
        0 AS discountedPrice,
        '1000-01-01 00:00:00' AS discountexpiry_at,
        0 AS paidFreeStatus,
        -1 AS stock,
        NULL AS details,
        NULL AS plugin_data,
        NULL AS gametype,
        NULL AS skin_data,
        NULL AS cosmetic_data,
        PC.slug AS categorySlug,
        'packet' AS source
    FROM productpackets PP
    INNER JOIN productcategories PC ON PC.id = PP.category_id
    WHERE PP.category_id = :catid_packets

    ORDER BY 
        CASE WHEN row_order IS NULL THEN 1 ELSE 0 END, 
        row_order ASC, 
        urunID DESC
");

$product->execute([
    ':catid_products' => $getThisServer["id"],
    ':catid_packets' => $getThisServer["id"],
]);
