<?php

$sidebarSectionsStmt = $db->prepare("SELECT * FROM consultationssections WHERE COALESCE(parentID, 0) <> 0 AND slug <> ? ORDER BY id DESC");
$sidebarSectionsStmt->execute([get('categories')]);
$sidebarSections = $sidebarSectionsStmt->fetchAll(PDO::FETCH_ASSOC);
