<?php




$_SESSION['zonely_campaign_guest_identity'] = hash('sha256', microtime(true) . '|' . mt_rand() . '|' . ($_SERVER['REMOTE_ADDR'] ?? '') . '|' . ($_SERVER['HTTP_USER_AGENT'] ?? ''));
