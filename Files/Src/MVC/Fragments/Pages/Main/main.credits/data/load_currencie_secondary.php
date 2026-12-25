<?php

$stmt = $db->prepare("SELECT * FROM currencies WHERE code = ? AND is_active = 1 LIMIT 1");
