<?php

require_once __ROOT__ . '/Files/Src/MVC/Support/UserActivityDates.php';
$recentUsers = UserActivityDates::recent($db);
