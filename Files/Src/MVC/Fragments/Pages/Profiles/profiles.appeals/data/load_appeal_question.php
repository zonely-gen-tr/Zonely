<?php

$stmt = $db->prepare("
                                SELECT *
                                FROM appeal_questions
                                WHERE appeal_id = ?
                                ORDER BY
                                  CASE WHEN row_order IS NULL THEN 1 ELSE 0 END,
                                  row_order ASC,
                                  id DESC
                            ");
