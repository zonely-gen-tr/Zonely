<?php

$stmt = $db->prepare("SELECT productid, COUNT(*) total FROM licenses WHERE productid IN ($in) GROUP BY productid");
