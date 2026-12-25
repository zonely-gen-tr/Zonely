<?php

if (get("category")) {
    $broadcasts = $db->prepare("
        SELECT N.* 
        FROM broadcasts N 
        INNER JOIN userslist A ON N.userid = A.id 
        WHERE N.slug = ? 
        ORDER BY 
            CASE WHEN N.row_order IS NULL THEN 1 ELSE 0 END, 
            N.row_order ASC, 
            N.id DESC
    ");
    $broadcasts->execute([get("category")]);
} else if (get("tag")) {
    $broadcasts = $db->prepare("
        SELECT N.* 
        FROM broadcasts N 
        INNER JOIN broadcaststags NT ON N.id = NT.broadcastsID 
        INNER JOIN userslist A ON N.userid = A.id 
        WHERE NT.slug = ? 
        ORDER BY 
            CASE WHEN N.row_order IS NULL THEN 1 ELSE 0 END, 
            N.row_order ASC, 
            N.id DESC
    ");
    $broadcasts->execute([get("tag")]);
} else {
    $broadcasts = $db->query("
        SELECT N.* 
        FROM broadcasts N 
        INNER JOIN userslist A ON N.userid = A.id 
        ORDER BY 
            CASE WHEN N.row_order IS NULL THEN 1 ELSE 0 END, 
            N.row_order ASC, 
            N.id DESC
    ");
}
