<?php

$relatedStmt = $db->prepare(
    "SELECT P.id, P.name, P.slug, P.image_id, P.image_type, P.details, PC.slug AS categorySlug
                 FROM products P
                 INNER JOIN productcategories PC ON PC.id = P.categoryID
                 WHERE P.categoryID = ? AND P.id <> ? AND P.productType = 'software'
                 ORDER BY CASE WHEN P.row_order IS NULL THEN 1 ELSE 0 END, P.row_order ASC, P.id DESC
                 LIMIT 4"
);
