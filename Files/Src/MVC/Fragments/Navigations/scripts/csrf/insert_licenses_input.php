<?php

require_once (__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
echo $csrf->input('insertLicenses');
