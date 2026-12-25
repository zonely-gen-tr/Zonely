<?php

$widgetRows = $db->query("SELECT widget_type, is_passive FROM widgets ORDER BY CASE WHEN row_order IS NULL THEN 1 ELSE 0 END, row_order ASC, id DESC");
