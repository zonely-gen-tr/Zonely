<?php

$stmt = $db->prepare('SELECT name, image_id, image_type FROM productpackets WHERE id = ? LIMIT 1');
