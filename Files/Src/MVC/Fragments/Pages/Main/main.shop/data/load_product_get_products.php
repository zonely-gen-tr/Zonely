<?php

$product = $db->prepare("SELECT P.*, P.image_id as urunResim, P.image_type as urunType, PC.*, P.id as urunID, P.name as urunIsim, P.contents as icerik, P.details as baslik, P.created_at as ossta FROM products P INNER JOIN productcategories PC ON PC.id = P.categoryID WHERE PC.slug = ? AND P.id = ?");
$product->execute(array(get("category"), get("productid")));
$getProducts = $product->fetch();
$discountProducts = zonelyShopDiscountProductIds($getSettings);
