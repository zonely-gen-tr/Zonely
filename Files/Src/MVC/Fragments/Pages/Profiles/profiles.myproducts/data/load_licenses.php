<?php

$licenses = $db->prepare("

  SELECT 
    C.*, P.*, L.*,
    C.productid AS urunumunmagazaID,
    C.id        AS urunID,
    C.created_at AS licenseCreatedAt,
    L.id        AS lisansID,
    L.productlicenses_id,
    L.productid    AS licenseProductID,
    L.domainAdress,
    L.licenseIP,
    L.suspendStatus,
    L.created_at   AS licenseCreatedDate,
    L.row_order    AS sort_order,
    'license'      AS item_type
  FROM productlicenses C
  INNER JOIN licenses L ON L.productlicenses_id = C.id
  INNER JOIN products P ON P.id = C.productid
  WHERE C.userid = ?
    AND (P.gametype NOT IN (3,4) OR P.gametype IS NULL)
");
