<?php

$labelLoopLicenseHistory = $db->prepare("SELECT * FROM licenses WHERE userid = ?");
$labelLoopLicenseHistory->execute(array($getAccount["id"]));
