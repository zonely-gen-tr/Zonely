<?php

$lastVersion = $db->prepare("SELECT * FROM updates WHERE productid = ? ORDER BY id DESC LIMIT 1");
$lastVersion->execute(array($getProducts["urunID"]));
$listLastVersion = $lastVersion->fetch();
