<?php

$totalUsers = (int) $db->query("SELECT COUNT(*) FROM userslist")->fetchColumn();
