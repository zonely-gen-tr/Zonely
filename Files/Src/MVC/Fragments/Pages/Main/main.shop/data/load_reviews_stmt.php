<?php

$reviewsStmt = $db->prepare('SELECT R.*, A.id AS author_id FROM reviews R INNER JOIN userslist A ON A.id = R.userid WHERE R.productid = ? ORDER BY R.created_at DESC LIMIT 12');
