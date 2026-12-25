<?php

$helpTopic = $db->prepare("SELECT * FROM helptopics WHERE slug = ?");
$helpTopic->execute([get("category")]);
$getHelpTopic = $helpTopic->fetch();
