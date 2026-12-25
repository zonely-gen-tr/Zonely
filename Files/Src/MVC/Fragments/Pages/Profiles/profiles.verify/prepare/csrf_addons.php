<?php

require_once (__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
$addons = json_decode($getSettings['addons'], true);

if (!empty($getAccount['email'])) {
    load('/404');
    return;
}

if (!isset($getAccount['id'])) {
    load('/login');
    return;
}
