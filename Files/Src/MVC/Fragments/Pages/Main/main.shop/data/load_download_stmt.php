<?php

$downloadStmt = $db->prepare('SELECT COALESCE(SUM(downloads), 0) FROM updates WHERE productid = ?');
