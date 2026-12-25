<?php

$checkIssueMessages = $db->prepare("SELECT 
  M.*, 
  A.*, 
  M.userid AS userid, 
  M.id AS mesajID,
  M.updates_at AS updated_at, 
  A.created_at AS katilimTarihi 
FROM suggessionsmessages M 
INNER JOIN userslist A ON A.id = M.userid 
WHERE M.suggestionsid = ? 
ORDER BY 
  CASE WHEN M.row_order IS NULL THEN 1 ELSE 0 END, 
  M.row_order ASC, 
  M.id ASC
");
$checkIssueMessages->execute(array(get("id")));
