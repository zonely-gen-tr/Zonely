<?php

$stmt = $db->prepare('SELECT title, description, image FROM seo_settings WHERE route = ? LIMIT 1');
