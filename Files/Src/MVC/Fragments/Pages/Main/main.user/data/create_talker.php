<?php

$insertIssueMessage = $db->prepare("INSERT INTO talkers (talkID, userid, messageContent, created_at) VALUES (?, ?, ?, ?)");
