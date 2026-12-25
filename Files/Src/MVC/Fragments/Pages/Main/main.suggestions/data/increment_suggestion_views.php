<?php

$updateBroadcasts = $db->prepare("UPDATE suggestions SET views = views + 1 WHERE id = ?");
$updateBroadcasts->execute(array(get("id")));
setcookie(('suggestionsIssue-' . get("id")), get("id"));
