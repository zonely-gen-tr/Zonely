<?php

$queryies = $db->query("SELECT * FROM pages WHERE 1");
$getPagesListener = $queryies->fetch();
