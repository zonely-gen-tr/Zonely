<?php

$footermenus = $db->query("
    SELECT * FROM footermenus
    ORDER BY CASE WHEN row_order IS NULL THEN 1 ELSE 0 END, row_order ASC, id DESC
")->fetchAll(PDO::FETCH_ASSOC);

$footermenus = array_map('zonely_community_menu_row', $footermenus);
