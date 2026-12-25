<?php

$licenses = $db->prepare(
    "SELECT C.*, P.*, L.*,
      C.productid AS urunumunmagazaID,
      C.id        AS urunID,
      L.id        AS lisansID,
      L.productid AS licenseProductID,
      L.created_at AS licenseCreatedAt,
      L.row_order AS sort_order,
      'license'   AS item_type
   FROM productlicenses C
   INNER JOIN licenses L ON L.productlicenses_id = C.id
   INNER JOIN products P ON P.id = C.productid
   WHERE C.userid = ? AND P.gametype = 4"
);
