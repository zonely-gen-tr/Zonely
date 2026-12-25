<?php

$updatesStmt = $db->prepare('SELECT * FROM updates WHERE productid = ? ORDER BY id DESC LIMIT 20');
