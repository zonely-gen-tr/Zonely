<?php

$statisticMessage = $db->prepare("SELECT * FROM consultationsmessages WHERE userid = ?");
$statisticMessage->execute(array($getCheckCreator["id"]));
