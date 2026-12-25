<?php

$stmtWebhook = $db->prepare("SELECT * FROM webhooks WHERE type = ? ORDER BY id DESC LIMIT 1");
