<?php

$yorumForUrun = $db->prepare("SELECT L.*, L.id as lisansID, L.productid as urunProduct, P.* FROM licenses L INNER JOIN products P ON P.id = L.productid WHERE L.userid = ? AND L.suspendStatus = 0");
$yorumForUrun->execute(array($getAccount["id"]));
