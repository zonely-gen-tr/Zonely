<?php

$categoryContextStmt = $db->prepare("SELECT * FROM productcategories WHERE slug = ? LIMIT 1");
