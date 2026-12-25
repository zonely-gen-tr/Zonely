<?php

$insertbroadcastscomments = $db->prepare("INSERT INTO broadcastscomments (userid, message, broadcastsID, status, created_at) VALUES (?, ?, ?, ?, ?)");
