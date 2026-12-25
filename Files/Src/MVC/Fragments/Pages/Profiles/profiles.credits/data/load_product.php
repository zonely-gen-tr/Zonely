<?php

$stmt = $db->prepare('SELECT name, image_id, image_type, productType, gametype, plugin_data, skin_data, cosmetic_data FROM products WHERE id = ? LIMIT 1');
