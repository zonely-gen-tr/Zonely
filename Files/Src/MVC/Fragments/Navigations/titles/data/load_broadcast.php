<?php

$stmt = $db->prepare('SELECT * FROM broadcasts WHERE id = ? LIMIT 1');
