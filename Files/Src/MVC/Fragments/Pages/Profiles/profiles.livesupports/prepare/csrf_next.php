<?php

require_once (__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
if (!isset($getAccount['id'])) {
    $next = $_SERVER['REQUEST_URI'] ?? '/';
    $next = preg_replace('#^https?://[^/]+#', '', $next);
    $__mvcFragmentVars = mvc_fragment('Pages/Profiles/profiles.livesupports/headers/send_location', get_defined_vars());
    if (is_array($__mvcFragmentVars)) {
        extract($__mvcFragmentVars, EXTR_OVERWRITE);
    }
    unset($__mvcFragmentVars);

    exit;
}
