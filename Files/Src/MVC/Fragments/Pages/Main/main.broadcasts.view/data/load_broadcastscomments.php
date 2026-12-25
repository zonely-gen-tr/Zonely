<?php

$broadcastscomments = $db->prepare("
  SELECT NC.*
  FROM broadcastscomments NC
  WHERE NC.broadcastsID = ?
    AND NC.status = ?
  ORDER BY
    CASE WHEN NC.row_order IS NULL THEN 1 ELSE 0 END,
    NC.row_order ASC,
    NC.id DESC
");
