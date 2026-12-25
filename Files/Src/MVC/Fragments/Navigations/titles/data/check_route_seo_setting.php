<?php

$stmt = $db->prepare(
    'SELECT 1 FROM `seo_settings_v2` '
    . 'WHERE `route` = ? AND `is_active` = 1 LIMIT 1'
);
