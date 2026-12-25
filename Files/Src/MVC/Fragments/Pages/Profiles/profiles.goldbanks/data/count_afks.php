<?php

$afkStmt = $db->prepare('SELECT COUNT(*) AS row_count, COALESCE(SUM(coin), 0) AS coin_total FROM afk WHERE userid = ?');
