<?php

$stmt = $db->prepare("SELECT verified FROM user_verifications WHERE userid = ? LIMIT 1");
