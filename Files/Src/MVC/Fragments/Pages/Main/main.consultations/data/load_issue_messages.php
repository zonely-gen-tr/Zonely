<?php

$listIssueMessages = $db->prepare("SELECT * FROM consultationsmessages WHERE consultationsid = ?");
$listIssueMessages->execute(array(get("id")));
