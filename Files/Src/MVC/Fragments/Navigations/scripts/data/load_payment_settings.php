<?php

$paymentSettings = $db->prepare("SELECT name, slug FROM paymentsettings WHERE status = ? ORDER BY slug ASC");
$paymentSettings->execute(array(1));
