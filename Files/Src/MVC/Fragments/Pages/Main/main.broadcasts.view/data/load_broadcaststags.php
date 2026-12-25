<?php

$broadcaststags = $db->prepare("SELECT name, slug FROM broadcaststags WHERE broadcastsID = ?");
