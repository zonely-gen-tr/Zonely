<?php

$listIssueMessages = $db->prepare("SELECT * FROM suggessionsmessages WHERE suggestionsid = ?");
$listIssueMessages->execute(array(get("id")));
