<?php

$insertbroadcastscomments->execute([$getAccount["id"], filteredContent($_POST["message"]), $currentId, $status, date("Y-m-d H:i:s")]);
