<?php

$insertTalkMessage = $db->prepare("INSERT INTO talk (senderID, goatID, title, content, checkType, created_at) VALUES (?, ?, ?, ?, ?, ?)");
