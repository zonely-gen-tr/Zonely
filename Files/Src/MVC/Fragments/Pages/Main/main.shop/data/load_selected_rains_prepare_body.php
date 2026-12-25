<?php

$selectedRains = $db->prepare("SELECT * FROM licenses WHERE productid = ?");
$selectedRains->execute(array($getProducts["urunID"]));
