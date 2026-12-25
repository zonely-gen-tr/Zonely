<?php

$reviewStatsStmt = $db->prepare('SELECT COUNT(*) AS review_count, COALESCE(AVG(rating), 0) AS rating_avg FROM reviews WHERE productid = ?');
