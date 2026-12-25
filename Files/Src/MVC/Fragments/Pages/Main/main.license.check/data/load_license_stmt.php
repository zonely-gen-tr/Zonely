<?php

$licenseStmt = $db->prepare("
                    SELECT
                        L.suspendStatus,
                        P.name AS productName,
                        U.version AS latestVersion
                    FROM licenses L
                    INNER JOIN products P ON P.id = L.productid
                    LEFT JOIN updates U ON U.id = (
                        SELECT U2.id
                        FROM updates U2
                        WHERE U2.productid = L.productid
                        ORDER BY U2.id DESC
                        LIMIT 1
                    )
                    WHERE L.licenseIP = ?
                    ORDER BY L.id DESC
                ");
