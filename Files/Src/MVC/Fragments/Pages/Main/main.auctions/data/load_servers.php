<?php

$servers = $db
    ->query("SELECT id, name, image_id, image_type FROM auctionservers")
    ->fetchAll(PDO::FETCH_ASSOC);
