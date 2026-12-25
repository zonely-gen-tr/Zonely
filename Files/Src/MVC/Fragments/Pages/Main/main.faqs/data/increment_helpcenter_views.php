<?php

$updateHelpViews = $db->prepare("UPDATE helpcenter SET views = views + 1 WHERE id = ?");
$updateHelpViews->execute([$getHelpArticle["id"]]);
setcookie("helpArticleID", $getHelpArticle["id"]);
