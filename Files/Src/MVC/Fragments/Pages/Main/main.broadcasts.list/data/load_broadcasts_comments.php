<?php

$broadcastsComments = $db->prepare("SELECT * FROM broadcastscomments WHERE broadcastsID = ? AND status = ? ORDER BY id DESC");
