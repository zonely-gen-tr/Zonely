<?php

$zgDetailParticipants[] = [
    'entry_id' => (int) $db->lastInsertId(),
    'user_id' => $zgCurrentUserId,
    'joined_at' => date('Y-m-d H:i:s'),
    'statusWinner' => 0,
    'productDelivery' => 0
];
