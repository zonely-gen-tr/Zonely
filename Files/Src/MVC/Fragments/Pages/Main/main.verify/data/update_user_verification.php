<?php

$db
    ->prepare("UPDATE user_verifications SET verified = 1 WHERE token = ?")
    ->execute([$tokenParam]);
