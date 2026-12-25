<?php

$help = $db->query("SELECT * FROM helpcenter");
$depth2 = [];
if ($help->rowCount() > 0) {
    $containerResize = 0;
    foreach ($help as $getSelectStatus) {
        $containerResize++;
        $depth2[] = array(
            "value" => (int) $containerResize,
            "addtitle" => str_replace('...', '', emoji(limitText(strip_tags($getSelectStatus["title"]), 250))),
            "subtitle" => str_replace('...', '', emoji(limitText(strip_tags($getSelectStatus["content"]), 250)))
        );
    }
}
