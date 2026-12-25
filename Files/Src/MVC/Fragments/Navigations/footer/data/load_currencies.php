<?php

$currencies = $db->query("SELECT code, label FROM currencies WHERE is_active = 1");
