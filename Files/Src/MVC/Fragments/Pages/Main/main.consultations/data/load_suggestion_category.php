<?php

$suggestionCategory = $db->prepare("SELECT * FROM consultationssections WHERE slug = ?");
$suggestionCategory->execute(array(get("categories")));
$readdSuggestionCategory = $suggestionCategory->fetch();
