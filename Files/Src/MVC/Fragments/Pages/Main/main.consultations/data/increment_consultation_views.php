<?php

$updateBroadcasts = $db->prepare("UPDATE consultations SET views = views + 1 WHERE id = ?");
$updateBroadcasts->execute(array(get("id")));
setcookie(('consultationsIssue-' . get("id")), get("id"));
