<?php

$profiles = $db->prepare("SELECT * FROM profiles WHERE userid = ?");
$profiles->execute(array($getCheckIssue["userid"]));
$getprofiles = $profiles->fetch();
