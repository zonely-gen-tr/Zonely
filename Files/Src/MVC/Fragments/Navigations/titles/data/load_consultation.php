<?php

$stmt = $db->prepare('SELECT C.*, S.name AS section_name, S.content AS section_content, S.image_id AS section_image_id, S.image_type AS section_image_type FROM consultations C LEFT JOIN consultationssections S ON S.id = C.categoryid WHERE C.id = ? AND C.slug = ? LIMIT 1');
