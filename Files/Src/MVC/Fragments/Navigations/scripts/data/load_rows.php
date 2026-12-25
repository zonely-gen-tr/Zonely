<?php

$rows = $db->query("
    SELECT id, name, content, image, image_type
    FROM popup
    ORDER BY 
      CASE WHEN row_order IS NULL THEN 1 ELSE 0 END,
      row_order ASC,
      id DESC
")->fetchAll(PDO::FETCH_ASSOC);
