<?php

$checkToken = $db->prepare("SELECT * FROM recovers WHERE userid = ? AND token = ? AND created_ip = ? AND expiry_at > ?");
