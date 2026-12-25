<?php

$help = $db->prepare("SELECT HA.*, HT.name as topicName, HT.color as topicColor, HT.slug as topicSlug, HA.userid as userID, HA.created_at as updated_at
                                FROM helpcenter HA
                                INNER JOIN helptopics HT ON HA.issue = HT.id
                                WHERE HA.id = ?");
$help->execute([get("id")]);
$getHelpArticle = $help->fetch();
