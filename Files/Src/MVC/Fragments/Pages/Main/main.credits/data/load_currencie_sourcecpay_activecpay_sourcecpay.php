<?php

$stmt = $db->prepare("SELECT * FROM currencies WHERE code = ? LIMIT 1");
