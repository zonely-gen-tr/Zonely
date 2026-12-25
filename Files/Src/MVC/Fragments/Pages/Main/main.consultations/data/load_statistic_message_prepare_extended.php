<?php

$statisticMessage = $db->prepare("SELECT * FROM consultationsmessages WHERE userid = ?");
$statisticMessage->execute(array($getCheckIssueMessages["userid"]));
