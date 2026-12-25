<?php

$checkIssueMessages = $db->prepare("SELECT M.*, A.*, M.id as mesajID, A.created_at as katilimTarihi FROM talkers M INNER JOIN userslist A ON A.id = M.userid WHERE M.talkID = ? ORDER BY M.id ASC");
$checkIssueMessages->execute(array($_GET["messageID"]));
