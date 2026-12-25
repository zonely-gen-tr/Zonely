<?php

$getBuyerPermission = $db->prepare("SELECT * FROM licenses WHERE userid = ?");
$getBuyerPermission->execute(array($getAccount["id"]));
$profiles = $db->prepare("SELECT * FROM profiles WHERE userid = ?");
$profiles->execute(array($getAccount["id"]));
$getprofiles = $profiles->fetch();
