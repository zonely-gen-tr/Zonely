<?php

$insertTalkMessage->execute(array($getAccount["id"], $_GET["id"], post("titleMessage"), filteredContent($_POST["contentMessage"]), 0, date("Y-m-d H:i:s")));
