<?php

$needle = isset($value["addtitle"]) ? trim((string) $value["addtitle"]) : '';
$help = $db->prepare("SELECT id, slug, title FROM helpcenter WHERE title LIKE :search OR content LIKE :search ORDER BY id DESC");
$help->execute([":search" => "%" . $needle . "%"]);
