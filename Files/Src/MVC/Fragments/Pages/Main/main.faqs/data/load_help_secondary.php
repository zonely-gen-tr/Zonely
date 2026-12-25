<?php

$help = $db->prepare("SELECT id FROM helpcenter WHERE title LIKE ? OR content LIKE ? LIMIT 1");
