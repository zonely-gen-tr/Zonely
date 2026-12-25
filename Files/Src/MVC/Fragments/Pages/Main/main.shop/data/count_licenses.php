<?php

$stmt = $db->prepare('SELECT COUNT(*) FROM licenses WHERE productid = ?');
