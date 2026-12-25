<?php

$freeoach = $db->prepare("SELECT * FROM image WHERE productid = ? ORDER BY id desc");
$freeoach->execute(array($getProducts["urunID"]));
