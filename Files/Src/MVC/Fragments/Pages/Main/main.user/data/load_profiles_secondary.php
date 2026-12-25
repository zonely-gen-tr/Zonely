<?php

$profiles = $db->prepare("SELECT * FROM profiles WHERE userid = ?");
$profiles->execute(array($getCheckCreator["id"]));
$getprofiles = $profiles->fetch();
