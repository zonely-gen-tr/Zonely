<?php

$stmt = $db->prepare("SELECT P.*, PC.slug AS categorySlug FROM products P INNER JOIN productcategories PC ON PC.id=P.categoryID WHERE P.id IN ($in)");
