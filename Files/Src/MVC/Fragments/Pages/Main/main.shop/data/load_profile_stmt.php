<?php

$profileStmt = $db->prepare('SELECT * FROM profiles WHERE userid = ? LIMIT 1');
