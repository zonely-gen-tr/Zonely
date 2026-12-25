<?php

require_once (__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
$__mvcFragmentVars = mvc_fragment('Pages/Entries/entries.recover/data/load_check_token', get_defined_vars());
if (is_array($__mvcFragmentVars)) {
    extract($__mvcFragmentVars, EXTR_OVERWRITE);
}
unset($__mvcFragmentVars);

$checkToken->execute(array(get("id"), get("token"), getIP(), date("Y-m-d H:i:s")));
$getCheckToken = $checkToken->fetch();
