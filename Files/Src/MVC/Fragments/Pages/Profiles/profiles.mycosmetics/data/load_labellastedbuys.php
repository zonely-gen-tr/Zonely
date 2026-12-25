<?php

$labellastedbuys = $db->prepare("SELECT C.*, P.*, C.productid as urunumunmagazaID, C.id as urunID, C.created_at FROM productlicenses C INNER JOIN products P ON P.id = C.productid WHERE C.userid = ? ORDER BY C.id ASC");
$labellastedbuys->execute(array($getAccount["id"]));
