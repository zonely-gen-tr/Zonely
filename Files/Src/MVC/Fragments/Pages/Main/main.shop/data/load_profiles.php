<?php

$profiles = $db->prepare("SELECT * FROM profiles WHERE userid = ?");
$profiles->execute(array($getProducts["developerID"]));
$getprofiles = $profiles->fetch();
