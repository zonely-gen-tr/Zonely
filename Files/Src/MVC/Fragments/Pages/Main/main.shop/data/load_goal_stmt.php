<?php

$goalStmt = $db->prepare(
    "SELECT * 
     FROM goals 
     WHERE active = 1 
     ORDER BY row_order ASC, id DESC"
);
$goalStmt->execute();
$goalList = $goalStmt->fetchAll(PDO::FETCH_ASSOC);

$sumStmt = $db->prepare(
    "SELECT IFNULL(SUM(price), 0) 
     FROM lastcredits 
     WHERE created_at >= ?"
);
