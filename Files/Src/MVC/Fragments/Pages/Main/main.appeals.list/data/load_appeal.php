<?php

$stmt = $db->prepare("
    SELECT
        a.*,
        COALESCE(stats.application_count, 0) AS application_count
    FROM appeals a
    LEFT JOIN (
        SELECT
            appeal_id,
            COUNT(DISTINCT userid) AS application_count
        FROM appeal_answers
        GROUP BY appeal_id
    ) stats ON stats.appeal_id = a.id
    ORDER BY
        CASE WHEN a.row_order IS NULL THEN 1 ELSE 0 END,
        a.row_order ASC,
        a.id DESC
");
