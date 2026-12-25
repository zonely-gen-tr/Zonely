<?php

$insert = $db->prepare(
    "INSERT INTO giveawayusers (userid, hookID, luck, created_at)
                         VALUES (?, ?, ?, ?)"
);
