<?php

$helpTopics = $db->query("SELECT name, color, description, slug, image_id, image_type FROM helptopics ORDER BY id DESC");
