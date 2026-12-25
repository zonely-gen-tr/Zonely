<?php

$stmt = $db->prepare("SELECT userid, verified FROM user_verifications WHERE token = ? AND created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR) LIMIT 1");
