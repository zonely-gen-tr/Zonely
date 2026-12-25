<?php

$queryPages = $db->query("SELECT * FROM pages WHERE 1");
$getPages = $queryPages->fetch();
$jsonData = $getPages["videos"];
$data = json_decode($jsonData, true);

$videoUrls = $data['video_url'] ?? [];
$videoImageUrls = $data['video_image'] ?? [];
