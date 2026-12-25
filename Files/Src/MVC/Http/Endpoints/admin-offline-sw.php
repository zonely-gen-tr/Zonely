<?php

header('Content-Type: application/javascript; charset=UTF-8');
header('Service-Worker-Allowed: /');
header('Cache-Control: no-cache');
readfile(dirname(__DIR__, 2) . '/Endpoints/AdminOffline/worker.js');
