<?php

$checkIssue = $db->prepare("SELECT F.*, A.*, A.created_at as katilimTarihi FROM suggestions F INNER JOIN userslist A ON A.id = F.userid WHERE F.slug = ? AND F.id = ?");
