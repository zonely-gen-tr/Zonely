<?php

$tagStmt = $db->prepare('SELECT name FROM broadcaststags WHERE broadcastsID = ?');
