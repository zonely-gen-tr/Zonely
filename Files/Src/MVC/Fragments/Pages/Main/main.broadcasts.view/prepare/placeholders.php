<?php

$placeholders = [
    "{username}" => getUserName($getAccount["id"]),
    "{title}" => $title,
    "{content}" => filteredContent($_POST["message"]),
    "{image}" => 'https://' . $domain . '/Files/Assets/img/logo/' . $getBroadcasts["image_id"] . '.' . $getBroadcasts["image_type"],
    "{broadcast_url}" => 'https://' . $domain . '/broadcast/' . $getBroadcasts["id"] . '/' . convertURL($title),
    "{url}" => 'https://' . $domain . '/admin/broadcasts/' . $getBroadcasts["id"],
    "{date}" => date("Y-m-d H:i:s"),
];
