<?php

$page = $db->prepare("SELECT * FROM specialpages WHERE id = ?");
$page->execute(array(get("id")));
$readPage = $page->fetch();
$pageBrowserTitle = isset($readPage["name"]) ? trim((string) $readPage["name"]) : '';
