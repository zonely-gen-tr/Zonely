<?php

$stmt = $db->prepare('SELECT * FROM consultationssections WHERE slug = ? LIMIT 1');
