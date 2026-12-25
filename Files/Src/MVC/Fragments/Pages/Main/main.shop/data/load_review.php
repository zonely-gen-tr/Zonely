<?php

$stmt = $db->prepare("\n            SELECT\n                COALESCE(SUM(CASE WHEN rating > 3 THEN 1 ELSE 0 END), 0) AS positive_count,\n                COALESCE(SUM(CASE WHEN rating < 3 THEN 1 ELSE 0 END), 0) AS negative_count\n            FROM reviews\n            WHERE productid = ?\n        ");
