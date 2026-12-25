<?php

$salesStmt = $db->prepare('SELECT COUNT(*) FROM productlicenses WHERE productid = ?');
