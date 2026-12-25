<?php

$expiryRestorerChech = $db->prepare("SELECT * FROM expiries WHERE licenseID = ? AND expiry_at > ? LIMIT 1");
