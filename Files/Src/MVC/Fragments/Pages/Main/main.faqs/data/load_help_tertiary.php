<?php

$help = $db->prepare("SELECT * FROM helpcenter WHERE issue = ? ORDER BY id DESC");
$help->execute([$getHelpTopic["id"]]);
