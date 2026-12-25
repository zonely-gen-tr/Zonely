<?php

$stmt = $db->prepare("SELECT productid, SUM(CASE WHEN rating>3 THEN 1 ELSE 0 END) positive_count, SUM(CASE WHEN rating<3 THEN 1 ELSE 0 END) negative_count FROM reviews WHERE productid IN ($in) GROUP BY productid");
