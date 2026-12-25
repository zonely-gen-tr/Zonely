<?php

$roleCatalogStmt = $db->query('SELECT ' . $roleSelectColumns . ' FROM `zonely_perms_groups` ORDER BY `name` ASC');
