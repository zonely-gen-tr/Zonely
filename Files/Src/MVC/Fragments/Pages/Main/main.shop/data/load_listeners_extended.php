<?php

$listeners = $db->prepare("
    SELECT PC.*
    FROM productcategories PC
    WHERE PC.id = ? OR PC.parentID = ?
    $categoryOrder
");
