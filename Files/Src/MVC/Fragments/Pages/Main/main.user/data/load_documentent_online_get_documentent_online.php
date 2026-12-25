<?php

$documententOnline = $db->prepare("SELECT * FROM onlineuserslist WHERE userid = ? AND expiry_at > ?");
$documententOnline->execute([$uid, date("Y-m-d H:i:s")]);
$getDocumententOnline = $documententOnline->fetch();
