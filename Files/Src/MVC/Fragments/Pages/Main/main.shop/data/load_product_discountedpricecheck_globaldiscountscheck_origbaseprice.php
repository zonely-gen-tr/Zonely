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
                                    PC.slug AS categorySlug,
                                    'product' AS source
                                FROM products P
                                INNER JOIN productcategories PC ON PC.id = P.categoryID
                                WHERE P.categoryID = :catid
                                ORDER BY 
                                    CASE WHEN P.row_order IS NULL THEN 1 ELSE 0 END, 
                                    P.row_order ASC, 
                                    P.id DESC
                            ");
