<?php

$lastVersion = $db->prepare("SELECT version FROM updates WHERE productid = ? ORDER BY id DESC LIMIT 1");
