<?php

$broadcasts = $db->prepare("SELECT N.* FROM broadcasts N WHERE N.id = ?");
