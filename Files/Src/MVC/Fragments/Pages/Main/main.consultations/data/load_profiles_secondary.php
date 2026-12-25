<?php

$profiles = $db->prepare("SELECT * FROM profiles WHERE userid = ?");
$profiles->execute(array($getCheckIssueMessages["userid"]));
$getprofiles = $profiles->fetch();
