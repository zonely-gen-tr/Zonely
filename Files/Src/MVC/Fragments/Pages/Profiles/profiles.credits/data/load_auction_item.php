<?php

$stmt = $db->prepare('SELECT custom_title, material FROM auction_items WHERE id = ? LIMIT 1');
