<?php

$product2 = $db->prepare("SELECT P.*, PC.*, PC.slug as categorySlug, P.name as namex, P.slug as slugx, P.id as idx, P.image_id as image_idx, P.image_type as image_typex, P.id as urunID FROM products P INNER JOIN productcategories PC ON PC.id = P.categoryID WHERE P.id != ?");
$product2->execute(array($getProducts["urunID"]));
