<?php

$updateBroadcasts = $db->prepare("UPDATE broadcasts SET views = views + 1 WHERE id = ?");
