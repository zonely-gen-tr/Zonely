<?php

$agount = $db->prepare("SELECT * FROM userslist WHERE id = ?");
$agount->execute(array($getProducts["developerID"]));
$getCheckIssue = $agount->fetch();
$avatarDisplay = getUserAvatar($getCheckIssue["id"]);
