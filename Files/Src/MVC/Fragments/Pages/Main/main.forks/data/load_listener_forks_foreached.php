<?php

$listenerForksForeached = $db->query("SELECT F.*, F.id as forkID FROM forks F ORDER BY F.id DESC");
