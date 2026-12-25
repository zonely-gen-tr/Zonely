<?php

$developerStmt = $db->prepare('SELECT * FROM userslist WHERE id = ? LIMIT 1');
