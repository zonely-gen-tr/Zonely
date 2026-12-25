<?php

$freeoach = $db->prepare("SELECT * FROM image WHERE productid = ? ORDER BY id asc");
$freeoach->execute(array($getProducts["urunID"]));
