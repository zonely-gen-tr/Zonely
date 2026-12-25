<?php

$__mvcFragmentVars = mvc_fragment('Pages/Main/main.consultations/data/load_check_issue', get_defined_vars());
if (is_array($__mvcFragmentVars)) {
    extract($__mvcFragmentVars, EXTR_OVERWRITE);
}
unset($__mvcFragmentVars);

$checkIssue->execute(array(get("slug"), get("id")));
$getCheckIssue = $checkIssue->fetch();
require_once (__ROOT__ . "/Files/Middlewares/csrf/csrf.php");
$csrf = new CSRF('csrf-sessions', 'csrf-token');
