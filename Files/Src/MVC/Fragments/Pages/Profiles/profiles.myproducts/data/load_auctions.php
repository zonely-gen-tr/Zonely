<?php

$auctions = $db->prepare("
    SELECT 
        A.*,
        A.id AS urunID,
        A.created_at AS licenseCreatedAt,
        A.row_order AS sort_order,
        CASE
          WHEN A.user_id = ? THEN 'auction_listed'
          WHEN A.buyer_user_id = ? THEN 'auction_purchased'
          ELSE 'auction_other'
        END AS item_type
    FROM auction_items A
    WHERE 
        A.user_id = ?
      OR A.buyer_user_id = ?
");
