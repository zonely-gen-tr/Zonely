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
$veriablesNotFound = '<div class="alert alert-dismissible bg-light-info d-flex flex-column flex-sm-row p-5 mb-10"> <div class="d-flex flex-column text-light pe-0 pe-sm-10"> <h5 class="mb-1 text-white">' . _('Veri bulunamadı!') . '</h5> <span>' . _('Sistemimizde kayda değer bir veri bulunamadı!') . '</span> </div> </div>';
