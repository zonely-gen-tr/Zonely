<?php

$games = $db->query("SELECT * FROM games 
ORDER BY 
    CASE WHEN row_order IS NULL THEN 1 ELSE 0 END, 
    row_order ASC, 
    id DESC");
