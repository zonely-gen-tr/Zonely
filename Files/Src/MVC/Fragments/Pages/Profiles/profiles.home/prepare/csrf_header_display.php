<?php

require_once (__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
if (isset($getAccount["header_background"])) {
    $headerDisplay = ('/Files/Assets/img/profile-header/' . $getAccount["header_background"] . '.' . $getAccount["header_background_type"]);
} else {
    $headerDisplay = "";
}
if (!isset($getAccount["id"])) {
    load("/login");
}
