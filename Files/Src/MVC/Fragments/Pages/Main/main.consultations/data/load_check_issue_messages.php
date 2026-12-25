<?php

$checkIssueMessages = $db->prepare("SELECT 
  M.*, 
  A.*, 
  M.userid AS userid, 
  M.id AS mesajID, 
  A.created_at AS katilimTarihi 
FROM consultationsmessages M 
INNER JOIN userslist A ON A.id = M.userid 
WHERE M.consultationsid = ? 
ORDER BY 
  CASE WHEN M.row_order IS NULL THEN 1 ELSE 0 END, 
  M.row_order ASC, 
  M.id ASC
");
$checkIssueMessages->execute(array(get("id")));
