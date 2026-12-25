<?php

require_once dirname(__DIR__, 2) . '/Http/runtime.php';
if (function_exists('zonelyIncludeOverrideForRoute') && zonelyIncludeOverrideForRoute(basename(__FILE__)))
    return;
require_once __DIR__ . '/feed.php';
zonely_notification_respond('notification');
