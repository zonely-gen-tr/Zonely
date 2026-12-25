<?php

require_once __ROOT__ . '/Files/Src/MVC/Services/StaffDirectory.php';
$listTeamUsers = \Zonely\MVC\Services\StaffDirectory::members($db);
