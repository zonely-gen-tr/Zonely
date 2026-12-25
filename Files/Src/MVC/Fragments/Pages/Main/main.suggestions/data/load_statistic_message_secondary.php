<?php

$statisticMessage = $db->prepare("SELECT * FROM suggessionsmessages WHERE userid = ?");
$statisticMessage->execute(array($getCheckIssueMessages["userid"]));
