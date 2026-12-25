<?php

$insertIssueMessage->execute(array($_GET["messageID"], $getAccount["id"], filteredContent($_POST["contentMessage"]), date("Y-m-d H:i:s")));
