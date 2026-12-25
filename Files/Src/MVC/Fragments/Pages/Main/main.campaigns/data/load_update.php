<?php

$stmt = $db->prepare("SELECT U.productid,U.version FROM updates U INNER JOIN (SELECT productid,MAX(id) max_id FROM updates WHERE productid IN ($in) GROUP BY productid) X ON X.max_id=U.id");
