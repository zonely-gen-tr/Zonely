<?php

$commentsCountStmt = $db->prepare("SELECT COUNT(*) as c FROM broadcastscomments WHERE broadcastsID = ? AND status = ?");
