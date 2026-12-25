<?php

$stmt = $db->prepare("
                            SELECT a.*,
                                   ans.status,
                                   ans.reason,
                                   ans.created_at
                            FROM appeals a
                            INNER JOIN appeal_answers ans
                                ON ans.appeal_id = a.id
                               AND ans.userid = ?
                               AND ans.id = (
                                   SELECT aa.id
                                   FROM appeal_answers aa
                                   WHERE aa.userid = ?
                                     AND aa.appeal_id = a.id
                                   ORDER BY aa.created_at DESC, aa.id DESC
                                   LIMIT 1
                               )
                            ORDER BY ans.created_at DESC, ans.id DESC
                        ");
