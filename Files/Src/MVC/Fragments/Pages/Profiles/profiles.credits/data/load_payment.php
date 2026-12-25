<?php

$stmt = $db->query("
                                                        SELECT
                                                            P.id,
                                                            P.title,
                                                            P.apiID,
                                                            PS.variables,
                                                            COALESCE(PS.emailRequiredNotice, 0) AS emailRequiredNotice
                                                        FROM payment P
                                                        INNER JOIN paymentsettings PS ON PS.id = COALESCE(P.settings_id, (SELECT MIN(PS0.id) FROM paymentsettings PS0 WHERE PS0.slug = P.apiID))
                                                        WHERE PS.status = '1'
                                                        ORDER BY P.id DESC
                                                    ");

$stmt = $stmt->fetchAll(PDO::FETCH_ASSOC);
