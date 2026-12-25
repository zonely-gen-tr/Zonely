<?php

$thisServer = $db->prepare("SELECT * FROM productcategories WHERE slug = ?");
$thisServer->execute(array(get("server")));
$getThisServer = $thisServer->fetch();
$childCategories = $db->prepare("SELECT * FROM productcategories WHERE parentID = ?");
$childCategories->execute([$getThisServer["id"]]);
$getThisServer2 = $childCategories->fetch();
