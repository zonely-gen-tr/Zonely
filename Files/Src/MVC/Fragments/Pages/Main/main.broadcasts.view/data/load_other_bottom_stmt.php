<?php

$otherBottomStmt = $db->prepare("
  SELECT id, slug, title, image_id, image_type, created_at
  FROM broadcasts
  WHERE id <> ?
  ORDER BY
    CASE WHEN row_order IS NULL THEN 1 ELSE 0 END,
    row_order ASC,
    id DESC
  LIMIT 9
");
