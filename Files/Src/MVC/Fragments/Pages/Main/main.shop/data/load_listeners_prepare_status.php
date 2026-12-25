<?php

$listeners = $db->query("SELECT 
    PC.* 
FROM 
    productcategories PC WHERE PC.parentID = 0 OR PC.parentID IS NULL
ORDER BY 
    CASE WHEN PC.row_order IS NULL THEN 1 ELSE 0 END, 
    PC.row_order ASC, 
    PC.id DESC
");
