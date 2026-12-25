<?php

$settings = $db->query("SELECT * FROM settings ORDER BY id DESC LIMIT 1");
$getSettings = $settings->fetch();
$addons = json_decode($getSettings["addons"], true);
