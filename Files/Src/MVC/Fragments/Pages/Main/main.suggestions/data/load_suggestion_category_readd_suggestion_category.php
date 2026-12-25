<?php

$suggestionCategory = $db->prepare("SELECT * FROM suggestionscategories WHERE slug = ?");
$suggestionCategory->execute(array(get("categories")));
$readdSuggestionCategory = $suggestionCategory->fetch();
