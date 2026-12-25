<?php

$insertNotifications = $db->prepare("INSERT INTO inbox (sendID, title, baglanti, created_at) VALUES (?, ?, ?, ?)");
