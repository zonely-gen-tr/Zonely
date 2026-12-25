<?php

require_once (__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
echo $csrf->input('registeruserslist');
if (!function_exists("p2_load_ZonelyPrivacy")) {
    $__p2Unit = "@boot";
    require dirname(__DIR__, 7) . "/Controllers/ControllersAll.php";
}
\p2_load_ZonelyPrivacy();
echo \ZonelyPrivacy::form($db, $getSettings);
