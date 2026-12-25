<?php

$listeners = $db->query("
    SELECT PC.*
    FROM productcategories PC
    WHERE PC.parentID = 0 OR PC.parentID IS NULL
    $categoryOrder
");
