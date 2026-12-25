<?php

$langs = $db->query("
            SELECT id, name, flag,
                   COALESCE(is_active,1) AS is_active,
                   COALESCE(is_default,0) AS is_default
            FROM languages
            ORDER BY CASE WHEN row_order IS NULL THEN 1 ELSE 0 END, row_order ASC, id DESC
        ")->fetchAll(PDO::FETCH_ASSOC);
