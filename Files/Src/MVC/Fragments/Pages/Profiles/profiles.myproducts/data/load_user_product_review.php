<?php

$yorumumUrunleri = $db->prepare("SELECT * FROM reviews WHERE userid = ? AND productid = ?");
$yorumumUrunleri->execute(array($getAccount["id"], $getYorumForUrun["urunProduct"]));
