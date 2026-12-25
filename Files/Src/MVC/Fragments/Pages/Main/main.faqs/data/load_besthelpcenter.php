<?php

$besthelpcenter = $db->query("SELECT id, slug, title FROM helpcenter ORDER BY id DESC LIMIT 10");
